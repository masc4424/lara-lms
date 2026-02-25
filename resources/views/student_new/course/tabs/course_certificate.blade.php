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
                    background: url('{{ $certificate_image_url }}') no-repeat center center;
                    background-size: contain;
                    min-height: 600px;
                ">
                    {!! $html !!}
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="text-center">
                <a href="{{ $certificate_image_url }}"
                   download
                   class="btn btn-success me-2">
                   Download Certificate
                </a>
            </div>

        @else

            <div class="alert alert-warning">
                Certificate not generated yet.
            </div>

        @endif

    </div>
</div>