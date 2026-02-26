<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .certificate-wrapper {
            width: 100%;
            max-width: 1000px;
            margin: auto;
        }

        .certificate-box {
            padding-bottom: 70%;
            position: relative;
            width: 100%;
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

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 15px;
            margin: 0 5px;
            color: #fff;
        }

        .btn-primary { background: #0d6efd; }
        .btn-success { background: #198754; }
    </style>
</head>
<body>

    <div>
        <div class="certificate-wrapper">
            <div class="certificate-box">

                <!-- Background -->
                <div class="certificate-bg"></div>

                <!-- Variables Overlay -->
                <div class="certificate-overlay">
                    {!! $html !!}
                </div>

            </div>
        </div>

        <!-- Buttons -->
        <div class="buttons">
            <a href="{{ $cert->view_url }}" target="_blank" class="btn btn-primary">
                View Certificate
            </a>
            <a href="{{ $cert->download_url }}" class="btn btn-success">
                Download Certificate
            </a>
        </div>
    </div>

</body>
</html>