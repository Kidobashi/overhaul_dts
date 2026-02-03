<?php

namespace App\Http\Controllers;

use App\Models\Documents;
use Illuminate\Http\Request;
use App\Models\Offices;
use App\Models\TrackingLogs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SearchController extends Controller
{
    /**
     * Get all documents (not optimized for large datasets - consider pagination)
     */
    public function index()
    {
        // Optimized: Only select needed columns and use eager loading
        return Documents::with(['senderOffice', 'receiverOffice', 'documentType'])
            ->select('id', 'referenceNo', 'title', 'senderOffice_id', 'receiverOffice_id', 'docType', 'status', 'created_at')
            ->get();
    }

    /**
     * Search for a document by reference number
     */
    public function search(Request $request)
    {
        $search = $request->input('search');

        // Optimized: Use firstOrFail instead of exists() + first() pattern
        // This eliminates one extra query
        try {
            $data = Documents::where('referenceNo', $search)
                ->with(['senderOffice', 'receiverOffice', 'documentType'])
                ->firstOrFail();

            return redirect('qrinfo/' . $data->referenceNo);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect('/')->with('success', 'No results found');
        }
    }
}
