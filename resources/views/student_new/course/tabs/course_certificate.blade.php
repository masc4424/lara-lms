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
            <div class="border rounded p-2 mb-3" style="background:#f5f5f5;">
                <div id="certificate-wrapper" style="position: relative; width: 100%; overflow: hidden;">

                    <!-- Actual certificate rendered at full size, then scaled down -->
                    <div id="certificate-container" style="
                        position: relative;
                        width: 1000px;
                        height: 700px;
                        transform-origin: top left;
                    ">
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
            <div class="text-center mt-3">

                @if($view_url)
                    <a href="{{ $view_url }}"
                       target="_blank"
                       class="btn btn-primary me-2">
                       <i class="fa fa-eye me-1"></i> View Certificate
                    </a>
                @endif

                @if($download_url)
                    <a href="{{ $download_url }}"
                       class="btn btn-success">
                       <i class="fa fa-download me-1"></i> Download Certificate
                    </a>
                @endif

            </div>

        @else

            <div class="alert alert-warning">
                Certificate not generated yet.
            </div>

        @endif

    </div>
</div>

<style>
    /* Base certificate dimensions — must match JS constants below */
    #certificate-container {
        width: 1000px;
        height: 700px;
        transform-origin: top left;
        /* No font-size overrides needed — scaling handles everything */
    }

    /* Disable drag/interaction since this is view-only */
    #certificate-container .draggable {
        cursor: default !important;
        pointer-events: none;
    }

    /* Signature image */
    #certificate-container #variable6 img {
        display: block;
        margin: 0 auto;
    }
</style>

<script>
    (function () {
        // Must match the CSS width/height above
        var BASE_WIDTH  = 1000;
        var BASE_HEIGHT = 700;

        function scaleCertificate() {
            var wrapper   = document.getElementById('certificate-wrapper');
            var container = document.getElementById('certificate-container');

            if (!wrapper || !container) return;

            // Available width inside the wrapper (padding-aware)
            var availableWidth = wrapper.clientWidth;
            var scale = availableWidth / BASE_WIDTH;

            // Scale the container
            container.style.transform = 'scale(' + scale + ')';
            container.style.width     = BASE_WIDTH  + 'px';
            container.style.height    = BASE_HEIGHT + 'px';

            // Shrink the wrapper height so it doesn't leave dead space below
            wrapper.style.height = (BASE_HEIGHT * scale) + 'px';
        }

        // Run on load and on every resize
        document.addEventListener('DOMContentLoaded', scaleCertificate);
        window.addEventListener('resize', scaleCertificate);

        // Also run immediately in case DOM is already ready
        if (document.readyState !== 'loading') {
            scaleCertificate();
        }
    })();
</script>