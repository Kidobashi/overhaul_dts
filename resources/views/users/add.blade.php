@extends('templates.user')
@section('content')
    <style>
        .instruction {
            min-width: 350px;
            ;
        }

        select {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background: transparent;
            border: 1px solid #ccc;
            padding: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        select option {
            padding: 10px;
            font-size: 16px;
        }

        @media print {
            /* Hide everything except the specified div */

            body * {
                visibility: hidden;
            }

            #printable-modal #mdl-con,
            #printable-modal #mdl-con * {
                visibility: visible;
            }

            #printable-modal #mdl-con {
                page-break-after: always;
                width: 100vw;
                height: 100vh;
                margin: 0 auto;
            }

            #mdl-con .first-row {
                border-bottom: 1px solid black;
            }

            @page {
                size: A4;
                position: fixed;
                width: 100%;
                height: 100vh;
                top: 100px;
                margin: 0px;
                scale: 2;
            }

            @page {
                size: Letter;
                position: fixed;
                width: 100%;
                height: 100vh;
                top: 100px;
                margin: 0px;
                scale: 2;
            }

            @page {
                size: Legal;
                position: fixed;
                width: 100%;
                height: 100vh;
                top: 100px;
                margin: 0 auto;
            }

            @page {
                size: Folio;
                position: fixed;
                width: 100%;
                height: 100vh;
                top: 100px;
                margin: 0 auto;
            }
        }

        #qrdata {
            display: none;
        }

        .details {
            display: flex;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
        }

        .modal-btn-container {
            display: flex;
            justify-content: space-between;
        }

        .button-container button {
            margin-right: 10px;
        }

        @media screen and (max-width: 700px) {
            .details {
                display: block;
            }

            .alternative {
                display: none;
            }
        }
    </style>
    <div class="container-fluid mb-3">
        <div class="row">
            <div class="col-md-12">
                <div class="mt-3 mb-1">
                    <div class="row justify-content-between">
                        @isset($totalDocByUser)
                            <div class="col-md-1 m-auto p-3 levitating-div bg-white rounded">
                                <h2 class="font-weight-bolder mb-0">
                                    {{ $totalDocByUser }}
                                </h2>
                                <p class="text-sm mb-0 text-capitalize text-wrap">Documents Created</p>
                            </div>
                        @endisset
                        @foreach ($eachDocTypeCount as $eachDoc)
                            <div class="col-md-2 m-auto p-3 levitating-div bg-white rounded">
                                <h2 class="font-weight-bolder mb-0">
                                    {{ $eachDoc->total }}
                                </h2>
                                <p class="text-sm mb-0 text-capitalize text-wrap">{{ $eachDoc->docType }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container justify-content-center text-center p-3 rounded bg-white">
        <span class="display-4"><strong>Generate QR Code</strong></span>
        @if (isset(Auth::user()->office->officeName))
            <form id="post-form" method="POST" action="/add-documents" enctype="multipart/form-data">
                @csrf
                <div class="row gx-1 p-2 d-flex justify-content-between">
                    <div class="col-md-6">
                        <div id="invis-input" class="mb-3" style="display: none;">
                            <input type="text" class="form-control" name="user_id" id="name" aria-label="Name"
                                aria-describedby="name" value="{{ Auth::user()->id }}" readonly>
                            {{-- <input type="text" class="form-control" name="referenceNo" id="name" aria-label="Name" aria-describedby="name" value="{{ $refNo }}" readonly> --}}
                            <input type="text" class="form-control" name="senderOffice_id" aria-label="Name"
                                aria-describedby="name" value="{{ Auth::user()->assignedOffice }}" readonly>
                        </div>
                        <div class="input-group p-3">
                            <span class="input-group-text" id="basic-addon1">Recipient Office<span
                                    class="text-danger">*</span></span>
                            <select class="form-control" id="assignedOffice" name="receiverOffice_id" required>
                                <option class="p-1 m-1" value="" selected disabled>Select Office
                                    @foreach ($offices as $row)
                                <option style="margin: 3px;" value="{{ $row->id }}"
                                    {{ old('receiverOffice_id', session('recv')) == $row->id ? 'selected' : '' }}>
                                    {{ $row->officeName }}</option>
                                </option>
        @endforeach
        </select>
    </div>
    <div class="input-group p-3">
        <span class="input-group-text" id="basic-addon1">Document Type<span class="text-danger">*</span></span>
        <select class="form-control" id="" name="docType" required>
            <option value="" selected disabled>Select Document Type
                @foreach ($docType as $row)
            <option class="p-1" value="{{ $row->id }}"
                {{ old('docType', session('dctyp')) == $row->id ? 'selected' : '' }}>{{ $row->docType }}</option>
            </option>
            @endforeach
        </select>
    </div>
    <div class="input-group p-3">
        <span class="input-group-text" id="basic-addon1">Classification<span class="text-danger">*</span></span>
        <select class="form-control" id="" name="doc_classification_id" required>
            <option value="" selected disabled>Select Classification
                @foreach ($docClass as $row)
            <option class="p-1" value="{{ $row->id }}"
                {{ old('docClass', session('docClass')) == $row->id ? 'selected' : '' }}>{{ $row->name }}</option>
            </option>
            @endforeach
        </select>
    </div>
    </div>

    <div class="container col-md-6">
        <div class="input-group p-3">
            <span class="input-group-text" id="basic-addon1">Title<span class="text-danger">*</span></span>
            <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
        </div>
        <div class="form-outline px-3">
            <textarea class="form-control" name="description" placeholder="Description" id="textAreaExample6" rows="2"></textarea>
            <label class="form-label" for="textAreaExample6"></label>
        </div>
        <div class="px-3 mb-3">
            <input class="form-control" name="pdfFile" type="file" id="formFile" accept=".pdf">
            @if ($errors->has('pdfFile'))
                <div class="alert alert-danger">{{ $errors->first('pdfFile') }}</div>
            @endif
        </div>
    </div>
    </div>
    <div class="btn-toolbar button-container px-4 d-flex justify-content-between">
        <button type="button" style="display:none;" id="printable-mdl-btn" class="btn btn-primary btn-lg "
            data-bs-toggle="modal" data-bs-target="#printable-modal">
            Show Options
        </button>
        <button class="btn btn-success btn-lg shadow mr-1" id="submit-doc-btn"
            type="submit"><strong>Generate</strong></button>
        <button id="help-btn" type="button" class="btn btn-primary btn-lg " data-bs-toggle="modal"
            data-bs-target="#helpModal">
            <strong>Need help?</strong>
        </button>
        <button type="submit" class="btn btn-success btn-lg float-end" style="display:none;" id="create-btn"
            style="display: none;">Create New +</button>
    </div>
    </form>
@else
    <span class="text-wrap">You are currently <em><strong>unassigned</strong></em> to any office in Central Mindanao
        University. Please contact the system administrator for assistance.</span>
    @endif
    </div>
    {{-- <div class="container-fluid col-lg-6 col-md-10 levitating-div">
    <div class="row bg-light p-3 rounded">
        @if (isset(Auth::user()->office->officeName)) --}}
    {{-- <span class="text-wrap">Assigned Office: <strong>{{ Auth::user()->office->officeName }}</strong></span> --}}
    {{-- <span><h1 class="display-6 text-center"><strong>Generate&nbsp;QR Code</strong></h1></span>
            <div class="card-body">
                <div class="details col-md-12 justify-content-center">
                    <div class="col-md-10">
                    <form id="post-form" method="POST" action="/add-documents" enctype="multipart/form-data">
                    @csrf

                    <div id="invis-input" class="mb-3" style="display: none;">
                        <input type="text" class="form-control" name="user_id" id="name" aria-label="Name" aria-describedby="name" value="{{ Auth::user()->id }}" readonly>
                        <input type="text" class="form-control" name="referenceNo" id="name" aria-label="Name" aria-describedby="name" value="{{ $refNo }}" readonly>
                        <input type="text" class="form-control" name="senderOffice_id" aria-label="Name" aria-describedby="name" value="{{ Auth::user()->assignedOffice }}" readonly>
                    </div>

                    <div class="input-group my-3 ml-1 col-md-12">
                        <span class="input-group-text" id="basic-addon1">Recipient Office<span class="text-danger">*</span></span>
                            <select class="form-control" id="assignedOffice" name="receiverOffice_id" required>
                            <option class="p-1 m-1" value="" selected disabled>Select Office
                                @foreach ($offices as $row)
                                    <option style="margin: 3px;" value="{{ $row->id }}" {{ old('receiverOffice_id', session('recv') ) == $row->id ? 'selected' : '' }}>{{ $row->officeName }}</option>
                                    </option>
                                @endforeach
                            </select>
                    </div>

                    <div class="input-group my-3 ml-1 col-md-12">
                        <span class="input-group-text" id="basic-addon1">Document Type<span class="text-danger">*</span></span>
                            <select class="form-control" id="" name="docType" required>
                            <option value="" selected disabled>Select Document Type
                                @foreach ($docType as $row)
                                    <option class="p-1" value="{{ $row->id }}" {{ old('docType', session('dctyp') ) == $row->id ? 'selected' : '' }}>{{ $row->docType }}</option>
                                    </option>
                                @endforeach
                            </select>
                    </div>

                    <div class="input-group my-3 ml-1 col-md-12">
                        <span class="input-group-text" id="basic-addon1">Document Classification<span class="text-danger">*</span></span>
                            <select class="form-control" id="" name="doc_classification_id" required>
                                <option value="" selected disabled>Select Classification
                                    @foreach ($docClass as $row)
                                        <option class="p-1" value="{{ $row->id }}" {{ old('docClass', session('docClass') ) == $row->id ? 'selected' : '' }}>{{ $row->name }}</option>
                                        </option>
                                    @endforeach
                            </select>
                    </div>

                    <div class="input-group my-3 ml-1 col-md-12">
                        <span class="input-group-text" id="basic-addon1">Document Title/Description<span class="text-danger">*</span></span>
                        <input type="text" name="title" class="form-control" placeholder="Enter Document Title/Description" required>
                    </div>

                    <div class="input-group mb-3">
                        <div class="custom-file input-group">
                            <span class="input-group-text" id="basic-addon1">Attach PDF File (Optional)</span>
                          <input type="file" class="custom-file-input" id="pdfFile" name="pdfFile" accept=".pdf">
                            @if ($errors->has('pdfFile'))
                                <div class="alert alert-danger">{{ $errors->first('pdfFile') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="btn-toolbar button-container">
                        <button type="button" style="display:none;" id="printable-mdl-btn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#printable-modal">
                            Show Options
                        </button>
                        <button class="btn btn-success shadow mr-1" id="submit-doc-btn" type="submit"><strong>Generate</strong></button>
                        <button id="help-btn" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#helpModal">
                            <strong>Need help?</strong>
                        </button>
                        <button type="submit" class="btn btn-success float-end" style="display:none;" id="create-btn" style="display: none;" >Create New +</button>
                    </div>
                    </form>
                </div>
            @else
                <span class="text-wrap">You are currently <em><strong>unassigned</strong></em> to any office in Central Mindanao University. Please contact the system administrator for assistance.</span>
            @endif
            </div>
        </div>
    </div>
</div> --}}
    <!-- Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Help</h4>
                </div>
                <div class="modal-body">
                    <p>To generate the QR Code, follow these steps:</p>
                    <p>1. Select the <strong><em>Recipient Office</em></strong> by choosing among the the list of offices.
                    </p>
                    <p>2. Select the <strong><em>Document Type</em></strong> by choosing among the the list of document
                        types.</p>
                    <p>3. Select the <strong><em>Document Classification</em></strong>by choosing among the the list of
                        document types.</p>
                    <p>4. Enter the <strong><em>Title/Description</em></strong>of the document.</p>
                    <p>5. <strong><em>Attaching a PDF file</em></strong> is <em>optional.</em></p>
                    <p>6. <strong><em>Click Generate</em></strong></p>
                    <p>*After Clicking Generate</p>
                    <p>7. <strong><em>Click Show Options</strong></em></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="alternative" style="height: 59%;">

</div> --}}

    <div class="modal fade m-0 p-0" id="printable-modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                <div class="container">
                    @if (session('sndr'))
                        <div class="container mdl-container m-0" id="mdl-con">
                            <div class="row d-xs-block first-row p-3">
                                <div class="p-3 text-center"> <!-- 1/2 column width, centered -->
                                    <p>Reference Number:</p>
                                    <h2><strong>{{ session('flashRefNo') }}</strong></h2>
                                </div>
                                <div class="p-3 text-center"> <!-- 1/2 column width, centered -->
                                    <p>Document Title/Description:</p>
                                    <h2><strong>{{ session('flashTitle') }}</strong></h2>
                                </div>
                            </div>
                            <div class="row d-xs-block d-md-flex d-lg-flex d-sm-flex .d-print-flex second-row p-3">
                                <div class="text-center"> <!-- 1/3 column width, centered -->
                                    <p>Office of Origin:</p>
                                    <h5>{{ session('sndr') }}</h5>
                                </div>
                                <div class="text-center"> <!-- 1/3 column width, centered -->
                                    <p>Recipient Office:</p>
                                    <h5>{{ session('recv') }}</h5>
                                </div>
                                <div class="text-center"> <!-- 1/3 column width, centered -->
                                    <p>Document Type:</p>
                                    <h5>{{ session('dctyp') }}</h5>
                                </div>
                                <div class="text-center">
                                    <p>Document Type:</p>
                                    <h5>{{ session('flashDocClass') }}</h5>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="modal-footer modal-btn-container m-0 p-0">
                        <div
                            class="d-lg-flex d-md-flex d-sm-block d-xs-block justify-content-between justify-content-sm-center justify-content-xs-center text-xs-center">
                            <form action="{{ route('download-qr-pdf', ['referenceNo' => session('flashRefNo')]) }}"
                                method="get">
                                <button class="btn btn-primary my-1" id="download-btns" type="submit"
                                    style="margin-right: 10px;">Download PDF</button>
                            </form>
                            <form action="{{ route('download-qr-code') }}" method="get">
                                <input type="text" value="{{ session('flashRefNo') }}" name="referenceNo"
                                    style="display:none;">
                                <button type="submit" class="btn btn-outline-success my-1" style="margin-right: 10px;"
                                    title="Download QR Code">Download QR Code</button>
                            </form>
                            <button class="btn btn-dark my-1" id="download-btns"
                                onclick="window.open('{{ route('documents.pdf', ['referenceNo' => session('flashRefNo')]) }}', '_blank')"
                                type="submit" style="margin-right: 10px;">Open PDF</button>
                            <button type="button" class="btn btn-warning" onclick="()" data-bs-toggle="modal"
                                data-bs-target="#myModal">Need help?</button>
                        </div>
                        <div class="">
                            <button type="button" class="btn btn-secondary my-1" id="close-btn"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Button to trigger modal -->

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Guide</h4>
                </div>
                <div class="modal-body">
                    <p>Clicking on the <em>"Download QR Code"</em> button will save an image file of the QR code that can be
                        attached to your documents. And if you want to save all the details along with the QR code, just
                        click the <em>"Download PDF"</em> button.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $('#post-form').submit(function() {
            $('#submit-doc-btn').prop('disabled', true);
        });
    </script>
    <script>
        $(document).ready(function() {
            const message = '{{ session('message') }}';
            const submitBtn = $('#submit-doc-btn');
            const helpBtn = $('#help-btn');
            const printableBtn = $('#printable-mdl-btn');
            const createBtn = $('#create-btn');

            if (message) {
                submitBtn.hide();
                helpBtn.hide();
                printableBtn.toggle();
                createBtn.toggle();
            }
        });

        function guideAlert(message) {
            alert(message);
        }

        function printDiv() {
            // Get the print CSS file and append it to the head
            const printCss = document.createElement('link');
            printCss.rel = 'stylesheet';
            printCss.type = 'text/css';
            printCss.href = '{{ asset('css/app.css') }}';
            document.head.appendChild(printCss);

            // Trigger the print dialog
            window.print();

            // Remove the print CSS file from the head
            document.head.removeChild(printCss);
        }

        const myModal = new bootstrap.Modal(document.getElementById('myModal'), {
            keyboard: false,
            backdrop: 'static',
            show: false,
        });
    </script>
@endsection
