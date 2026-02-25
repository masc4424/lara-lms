<div class="card">

    <div class="card-header">
        <h5 class="mb-0">Course Certificate</h5>
    </div>

    <div class="card-body">

        @if($course_certificate && $header)

            <div class="alert alert-success mb-3">
                Your certificate is ready 🎉
            </div>

            <!-- CERTIFICATE PREVIEW -->
            <div class="border rounded p-2 mb-3" style="background:#f5f5f5">
                <div style="
                    position: relative;
                    width: 100%;
                    max-width: 1000px;
                    margin: auto;
                ">
                    <!-- Aspect ratio box: adjust 70% to match your certificate image (height/width * 100) -->
                    <div id="certificate-container" style="padding-bottom: 70%; position: relative;">

                        <!-- Background image layer -->
                        <div style="
                            position: absolute;
                            top: 0; left: 0;
                            width: 100%; height: 100%;
                            background: url('{{ $certificate_image_url }}') no-repeat center center;
                            background-size: 100% 100%;
                        "></div>

                        <!-- HTML overlay with absolute-positioned variables -->
                        <div style="
                            position: absolute;
                            top: 0; left: 0;
                            width: 100%; height: 100%;
                        ">
                            {!! $html !!}
                        </div>

                    </div>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="text-center">
                <a href="{{ $certificate_image_url }}"
                   target="_blank"
                   class="btn btn-success me-2">
                   View Certificate
                </a>
            </div>

        @else

            <div class="alert alert-warning">
                Certificate not generated yet.
            </div>

        @endif

    </div>
</div>

<style>
    /* Remove drag cursor and interaction since this is view-only */
    #certificate-container .draggable {
        cursor: default !important;
        pointer-events: none;
    }

    /* Scale font size responsively based on container width */
    #certificate-container .draggable {
        font-size: 1.5vw !important;
    }

    /* Signature image inside the certificate */
    #certificate-container .draggable img {
        max-height: 5vw;
        max-width: 12vw;
        display: block;
        margin: 0 auto;
    }
</style>