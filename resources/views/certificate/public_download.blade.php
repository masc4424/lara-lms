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
            width: 1122px;
            height: 794px;
            overflow: hidden;
        }

        .certificate-box {
            width: 1122px;
            height: 794px;
            position: relative;
            overflow: hidden;
        }

        .certificate-box img.bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 1122px;
            height: 794px;
        }

        /* Convert % positions to px — 1122px wide, 794px tall */
        .draggable {
            position: absolute;
            z-index: 10;
            font-size: 16px !important;
            color: rgb(0,0,0) !important;
        }

        .draggable-content {
            text-align: center;
            color: rgb(0,0,0);
        }

        #variable6 img {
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

        {!! $html !!}

    </div>

</body>
</html>