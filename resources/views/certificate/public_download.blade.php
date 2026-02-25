<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 1122px;
            height: 794px;
            overflow: hidden;
        }

        .certificate-box {
            position: relative;
            width: 1122px;
            height: 794px;
            overflow: hidden;
        }

        .certificate-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 1122px;
            height: 794px;
        }

        .certificate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 1122px;
            height: 794px;
        }

        .certificate-overlay .draggable {
            cursor: default !important;
            pointer-events: none;
            font-size: 16px !important;
        }

        .certificate-overlay #variable6 img {
            max-height: 50px;
            max-width: 130px;
            display: block;
            margin: 0 auto;
            margin-top: -15px;
        }
    </style>
</head>
<body>

    <div class="certificate-box">

        <!-- Background as img tag instead of CSS background-image -->
        <img class="certificate-bg"
             src="{{ $certificate_image_url }}"
             alt="Certificate Background" />

        <!-- Variables Overlay -->
        <div class="certificate-overlay">
            {!! $html !!}
        </div>

    </div>

</body>
</html>