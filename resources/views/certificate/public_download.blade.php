<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 841pt;
            height: 595pt;
            overflow: hidden;
        }

        .certificate-box {
            width: 841pt;
            height: 595pt;
            position: relative;
            overflow: hidden;
        }

        .certificate-box img.bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 841pt;
            height: 595pt;
            z-index: 1;
        }

        .certificate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 841pt;
            height: 595pt;
            z-index: 2;
            overflow: hidden;
        }

        .certificate-overlay .draggable {
            position: absolute !important;
            font-size: 16px !important;
        }

        .certificate-overlay .draggable-content {
            text-align: center;
            color: rgb(0, 0, 0);
        }

        .certificate-overlay #variable6 img {
            max-height: 50px;
            max-width: 130px;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>

    <div class="certificate-box">

        <img class="bg"
             src="{{ $certificate_image_url }}"
             alt="Certificate" />

        <div class="certificate-overlay">
            {!! $sanitized_html !!}
        </div>

    </div>

</body>
</html>