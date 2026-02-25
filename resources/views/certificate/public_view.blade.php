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
        }

        .certificate-wrapper {
            position: relative;
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
        }

        .certificate-box {
            padding-bottom: 70%;
            position: relative;
        }

        .certificate-bg {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: center;
        }

        .certificate-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
        }

        .certificate-overlay .draggable {
            cursor: default !important;
            pointer-events: none;
            font-size: 1.5vw !important;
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
        <div class="certificate-box">

            <!-- Background -->
            <div class="certificate-bg"
                 style="background-image: url('{{ $certificate_image_url }}');">
            </div>

            <!-- Variables Overlay -->
            <div class="certificate-overlay">
                {!! $html !!}
            </div>

        </div>
    </div>

</body>
</html>