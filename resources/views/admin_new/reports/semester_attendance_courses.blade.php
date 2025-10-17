<div class="offcanvas-header">
  <h6 class="offcanvas-title" id="">Course List</h6>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<hr>

<div class="offcanvas-body px-5">
  <div class="card mb-2">
    <div class="card-body">
      <div class="d-flex align-items-center gap-2">
        <div class="avatar-wrapper">
            <div class="avatar me-2">
                @if(!empty($image_path))
                    {!! $image_path !!}
                @else
                    <span class="avatar-initial rounded-circle">{{ $shortname }}</span>
                @endif
            </div>
        </div>
        <div class="d-flex flex-column">
            <div class="fw-semibold text-decoration-none">Kabir Sahani</div>
            <small class="text-muted">KHD7S6</small>
            <div class="align-items-center d-flex gap-2 justify-content-between">
              <span class="btn btn-sm btn-label-primary waves-effect">
                <i class="fs-5 mx-xl-n5 ti ti-stack-2"></i>
              </span>
              <div class="gap-0 d-flex flex-column user-profile-details">
                <small>Program Name Here</small>
                <small>Semester II</small>
              </div>
            </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card mb-2">
    <div class="card-header">
      Course
    </div>
    <hr class="mt-0">
    <div class="card-body">
      <table>
        <tbody>
          @foreach($courses as $course)
          <tr>
            <td style="width: 50%;">
              <div class="mb-2">
                <h6 class="mb-0">{{ $course }}</h6>
                <small class="text-muted">Course Code -  ABC121V</small>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>