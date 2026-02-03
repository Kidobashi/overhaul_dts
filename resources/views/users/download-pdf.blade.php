<!DOCTYPE html>
<html>
    <head>
        <title>{{ config('app.name', 'Laravel') }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap & jQuery file -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Link to your Javascript file -->

        <script src="https://kit.fontawesome.com/7e4de09da3.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.0/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.0/dist/sweetalert2.min.js"></script>
        <style>
            .container {
                width: 100%;
                height: 100%;
                overflow: hidden;
            }
            .left {
                width: 60%;
                float: left;
            }
            .right {
                width: 40%;
                float: right;
            }
            .left p {
                margin: 0 0 10px;
            }
            .right img {
                width: 100%;
            }
            .details{
                text-decoration: underline;
                font-weight: bold;
                font-size:16px;
            }
            body {
                font-family: "Helvetica", sans-serif;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="left">
                <p>Reference Number:</p>
                <p class="details">{{ $data->referenceNo }}</p>

                <p>Title/Description</p>
                <p class="details">{{ $data->title }}</p>

                <p>Recipient Office:</p>
                <p class="details">{{ $data->receiverOffice->officeName }}</p>

                <p>Office of Origin:</p>
                <p class="details">{{ $data->senderOffice->officeName }}</p>

                <p>Document Type:</p>
                <p class="details">{{ $data->documentType->docType }}</p>

                <p>Document Classification</p>
                <p class="details">{{ $data->documentClass->name }}</p>
            </div>
            <div class="right">
                <img src="{{ public_path('storage/qrcodes/qr'.$data->referenceNo.'.png')}}" alt="">
            </div>
        </div>
    </body>
</html>
