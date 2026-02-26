<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .certificate-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: auto;
        }

        .certificate-box {
            padding-bottom: 70.7%;
            position: relative;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        }

        .certificate-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ $certificate_image_url }}');
            background-size: 100% 100%;
            background-repeat: no-repeat;
        }

        .certificate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .certificate-overlay .draggable {
            cursor: default !important;
            pointer-events: none;
            font-size: 1.5vw !important;
        }

        .certificate-overlay .draggable-content {
            text-align: center;
            color: rgb(0, 0, 0);
        }

        .certificate-overlay #variable6 img {
            max-height: 5vw;
            max-width: 12vw;
            display: block;
            margin: 0 auto;
            margin-top: -1.5vw;
        }
    </style>
</head>
<body>

    <div class="certificate-wrapper">

        <!-- Certificate Preview -->
        <div class="certificate-box">
            <div class="certificate-bg"></div>
            <div class="certificate-overlay">
                {!! $html !!}
            </div>
        </div>

        <!-- Download Button -->
        <div class="text-center mt-4">
            <a href="{{ $cert->download_url }}" class="btn btn-success btn-lg px-5">
                <i class="fa fa-download me-2"></i> Download Certificate
            </a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>