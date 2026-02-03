<?php

namespace App\Http\Controllers;

use App\Models\Documents;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use App\Models\Offices;
use App\Models\TrackingHistory;
use App\Models\DocumentClassification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\PDF;

class DocumentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Optimized: Use pagination instead of loading all documents at once
        // Add eager loading for relationships to prevent N+1 queries
        $docs = Documents::with(['senderOffice', 'receiverOffice', 'documentType', 'documentClass'])
            ->latest('created_at')
            ->paginate(15);

        $offices = Offices::where('status', 1)->select('id', 'officeName')->get();

        return view('users.index', compact('docs', 'offices'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showOffices()
    {
        $currentUserId = Auth::user()->id;
        $assignedOffice = Auth::user()->assignedOffice;

        // Optimized: Use withCount() instead of leftJoin for document type counts
        $eachDocTypeCount = DocumentType::withCount(['documents as total' => function ($query) use ($currentUserId) {
            $query->where('user_id', $currentUserId);
        }])
        ->where('status', 1)
        ->select('id', 'docType')
        ->get();

        // Optimized: Use where() with count() instead of separate query
        $totalDocByUser = Documents::where('user_id', $currentUserId)->count();

        // Optimized: Get the next document ID more efficiently
        $lastId = Documents::latest('id')->value('id') ?? 0;
        $identity = $lastId + 1;

        // Build reference number
        $number = sprintf('%04d', $identity);
        $prefix = date('Ymd');
        $extraZero = $assignedOffice < 10 ? '0' : '';
        $refNo = "{$prefix}{$extraZero}{$assignedOffice}{$number}";

        // Optimized: Load only necessary fields and use single select for offices
        $docClass = DocumentClassification::where('status', 1)->select('id', 'name')->get();
        $offices = Offices::where('status', 1)->select('id', 'officeName')->get();
        $docType = DocumentType::where('status', 1)->select('id', 'docType')->get();
        $users = User::select('id', 'name', 'email')->get();

        return view('users.add', [
            'docClass' => $docClass,
            'docType' => $docType,
            'offices' => $offices,
            'refNo' => $refNo,
            'users' => $users,
            'document' => new Documents(),
            'eachDocTypeCount' => $eachDocTypeCount,
            'totalDocByUser' => $totalDocByUser,
        ]);
    }

    public function showStats()
    {
        // Optimized: Use withCount() instead of leftJoin
        $eachDocTypeCount = DocumentType::withCount('documents')
            ->where('status', 1)
            ->select('id', 'docType')
            ->get();

        return view('users.add', ['eachDocTypeCount' => $eachDocTypeCount]);
    }

    /**
     * Store a newly created document in storage.
     * This handles validation, transaction, file upload, and QR generation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $senderOffice = Auth::user()->assignedOffice;

        $validatedData = $request->validate([
            'senderOffice_id' => 'required|integer',
            'receiverOffice_id' => 'required|integer',
            'docType' => 'required|integer',
            'user_id' => 'required|integer',
            'doc_classification_id' => 'required|integer',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'pdfFile' => 'nullable|mimes:pdf',
        ], [
            'pdfFile.mimes' => 'The file must be a PDF.',
            'title.required' => 'Title field is required.',
        ]);

        // Prevent sending document to same office
        if ($senderOffice == $validatedData['receiverOffice_id']) {
            return redirect()->back()->with('error', "You can't send a document to yourself");
        }

        // LOCK-BASED TRANSACTION (Pessimistic)
        try {
            $result = DB::transaction(function () use ($validatedData, $request, $senderOffice) {

                // LOCK the last document row - nobody else can read/write it
                $last = Documents::lockForUpdate()->latest('id')->first();

                // Now we can safely calculate next ID
                $nextId = ($last?->id ?? 0) + 1;
                $number = sprintf('%04d', $nextId);
                $prefix = date('Ymd');
                $extraZero = $validatedData['senderOffice_id'] < 10 ? '0' : '';
                $referenceNo = "{$prefix}{$extraZero}{$validatedData['senderOffice_id']}{$number}";

                // Create document
                $document = Documents::create([
                    'user_id' => $validatedData['user_id'],
                    'senderOffice_id' => $validatedData['senderOffice_id'],
                    'receiverOffice_id' => $validatedData['receiverOffice_id'],
                    'docType' => $validatedData['docType'],
                    'doc_classification_id' => $validatedData['doc_classification_id'],
                    'title' => $validatedData['title'],
                    'description' => $validatedData['description'],
                    'referenceNo' => $referenceNo,
                    'status' => 1,
                ]);

                // Create tracking history
                TrackingHistory::create([
                    'senderOffice' => $validatedData['senderOffice_id'],
                    'receiverOffice' => $validatedData['receiverOffice_id'],
                    'referenceNo' => $referenceNo,
                    'status' => 1,
                    'action' => 1,
                    'user_id' => $validatedData['user_id'],
                ]);

                // Return the reference number from transaction
                return $referenceNo;

            }, attempts: 3); // Retry 3 times if deadlock

        } catch (\Exception $e) {
            // Handle database lock timeout or deadlock
            return redirect()->back()->with('error', 'Request timeout. Please try again.');
        }

        // Reference number is returned from transaction
        $referenceNo = $result;

        // Perform IO operations after successful transaction
        $this->handleFileUpload($request, $referenceNo);
        $this->generateQrCode($referenceNo);

        // Fetch data after transaction completes
        $officeIds = [$validatedData['senderOffice_id'], $validatedData['receiverOffice_id']];
        $offices = Offices::whereIn('id', $officeIds)->pluck('officeName', 'id');

        $docType = DocumentType::find($validatedData['docType'])->docType ?? '';
        $docClass = DocumentClassification::find($validatedData['doc_classification_id'])->name ?? '';

        return redirect()->back()->with([
            'message' => 'Document added successfully!',
            'dctyp' => $docType,
            'recv' => $offices[$validatedData['receiverOffice_id']] ?? '',
            'sndr' => $offices[$validatedData['senderOffice_id']] ?? '',
            'flashRefNo' => $referenceNo,
            'flashDocClass' => $docClass,
            'flashTitle' => $validatedData['title'],
        ]);
    }

    public function userDocs(Request $request)
    {
        // Define the user ID and fetch necessary models
        $userId = Auth::user()->id;
        $offices = Offices::where('status', 1)->get(['id', 'officeName']);
        $allDocTypes = DocumentType::where('status', 1)->get(['id', 'docType']);

        // Build the documents query with optional search parameter
        $documents = Documents::where('user_id', $userId);
        if ($query = $request->input('search')) {
            $documents->where('referenceNo', 'LIKE', "%$query%")
                    ->orWhere('title', 'LIKE', "%$query%");
        }

        $month = $request->input('month');
        $year = $request->input('year');

        if ($month && $year) {
            $documents->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year);
        }

        // Apply sorting and pagination, returning error if no results
        $all = $documents->orderBy('created_at', $request->get('sort', 'desc'))
                        ->paginate(20);

        if ($all->isEmpty() && ($query || $month || $year)) {
            return back()->with('error', 'No results found');
        }

        // Fetch totals using a single query with subqueries for each status
        $totals = Documents::selectRaw("
                COUNT(*) AS total_doc,
                SUM(status IN (9,10)) AS total_approved,
                SUM(status IN (1,2,3,4,5,6,7,8)) AS total_processing,
                SUM(status = 11) AS total_rejected
            ")
            ->where('user_id', $userId)
            ->first();
        // dd($totals);
        // Return the view with all necessary data
        return view('users.documents', compact('all', 'offices', 'allDocTypes', 'totals'));
    }

    public function downloadQrCode(Request $request)
    {
        $referenceNo = $request->input('referenceNo');
        $filepath = public_path('storage/qrcodes/qr'.$referenceNo.'.png');
        
        if (!file_exists($filepath)) {
            return back()->with('error', 'QR Code not found.');
        }

        return Response::download($filepath);
    }

    public function downloadQrCodePdf($referenceNo)
    {
        $pdf = $this->generatePdf($referenceNo);
        return $pdf->download('pdf-'.$referenceNo.'.pdf');
    }

    public function showPdf($referenceNo)
    {
        $pdf = $this->generatePdf($referenceNo);
        
        return response($pdf->output())
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="pdf-'.$referenceNo.'.pdf"');
    }

    public function retrievePdfFromQrInfo($referenceNo)
    {
        // Optimized file search: check for standard naming first or use more specific glob
        // Pattern: referenceNo_originalName.pdf
        
        $directory = storage_path('app/pdfs');
        if (!is_dir($directory)) {
             return redirect()->back()->with('error', 'No files attached');
        }

        // Try to find file starting with referenceNo_
        $files = glob($directory . '/' . $referenceNo . '_*.pdf');

        if (!empty($files)) {
            // Return the first matching file
            return response()->file($files[0]);
        }

        return redirect()->back()->with('error', 'No files attached');
    }

    /**
     * Helper to generate PDF object.
     */
    private function generatePdf($referenceNo)
    {
        $data = Documents::where('referenceNo', $referenceNo)
            ->select('referenceNo', 'senderOffice_id', 'docType', 'receiverOffice_id', 'title', 'doc_classification_id')
            ->first();

        // Check if data exists? existing code didn't check but it's good practice.
        // Assuming view handles null data or data is guaranteed.

        $pdf = app(PDF::class);
        $pdf->loadView('users.download-pdf', ['data' => $data]);
        
        return $pdf;
    }

    public function googleDocu(Request $request)
    {
        $validatedData = $request->validate([
            'referenceNo' => 'required',
            'senderOffice_id' => 'required',
            'receiverOffice_id' => 'required',
            'docType' => 'required',
            'user_id' => 'required',
        ]);
    }

    /**
    * Handle the file upload for the document.
    */
    private function handleFileUpload(Request $request, $referenceNo)
    {
        if ($request->hasFile('pdfFile')) {
            $file = $request->file('pdfFile');
            if ($file->isValid()) {
                $filename = $referenceNo . '_' . $file->getClientOriginalName();
                $file->storeAs('pdfs', $filename);
            }
        }
    }

    /**
     * Generate and save the QR code for the document.
     */
    private function generateQrCode($referenceNo)
    {
        $qrs = QrCode::format('png')->size('200')->errorCorrection('H')->generate(url('qrinfo/' . $referenceNo));
        $qrFilename = 'qr' . $referenceNo . '.png';
        $qrPath = public_path('storage/qrcodes/') . $qrFilename;
        
        if (!file_exists(dirname($qrPath))) {
            mkdir(dirname($qrPath), 0755, true);
        }
        
        file_put_contents($qrPath, $qrs);
    }
}
