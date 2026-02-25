<div class="offcanvas-header">
  <h4 class="mb-2">What is a certificate template ?
    <p class="fs-6 text-muted">Description</p>
  </h4> 
  <button type="button" class="btn-close text-reset mt-xl-n5" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body mt-xxl-n5">
  <p class="fw-semibold mb-0">It’s a static background image on which student’s certificate details will be mentioned.</p>
  <a class="nav-link dropdown-toggle hide-arrow mt-2 text-center position-relative certificate-preview-container">
    <div class="blank-certificate">
      <img src="{{ asset('images/certificates/1.png') }}" alt="certificate" class="img-fluid w-100" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
    </div>
    <div class="preview-certificate position-absolute top-0 start-0 w-100 h-100">
      <img src="{{ asset('images/certificates/hover_certificate.png') }}" alt="certificate" class="img-fluid w-100" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
    </div>
  </a>
  <p class="mt-3 text-danger mx-2">*Your certificates will not be generated as the above shown template. This is just for explaination.</p>
</div>