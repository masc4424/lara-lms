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
            margin: 0;
            padding: 0;
            width: 1122px;
            height: 794px;
            overflow: hidden;
        }

        .certificate-box {
            margin: 0;
            padding: 0;
            width: 1122px;
            height: 794px;
            position: relative;
        }

        .certificate-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 1122px;
            height: 794px;
            z-index: 1;
        }

        .certificate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 1122px;
            height: 794px;
            z-index: 2;
        }

        .draggable {
            position: absolute;
            font-size: 16px !important;
        }

        #variable6 img {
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

        <img class="certificate-bg"
             src="{{ $certificate_image_url }}"
             alt="Certificate Background" />

        <div class="certificate-overlay">
            {!! $html !!}
        </div>

    </div>

</body>
</html>