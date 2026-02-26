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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .certificate-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: auto;
        }

        .certificate-box {
            padding-bottom: 70.7%; /* A4 landscape ratio */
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
            margin-top: 24px;
            width: 100%;
        }

        .btn-download {
            display: inline-block;
            padding: 12px 32px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            color: #fff;
            background: #198754;
        }

        .btn-download:hover {
            background: #146c43;
        }
    </style>
</head>
<body>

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

    <!-- Download Button -->
    <div class="buttons">
        <a href="{{ $cert->download_url }}" class="btn-download">
            ⬇ Download Certificate
        </a>
    </div>

</body>
</html>