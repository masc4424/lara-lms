<div class="offcanvas-header">
  <h6 class="offcanvas-title">Course List</h6>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<hr>

<div class="offcanvas-body px-5">
  <!-- Student Card -->
  <div class="card mb-2">
    <div class="card-body">
      <div class="d-flex align-items-center gap-2">
        <div class="avatar-wrapper">
          <div class="avatar me-2">
            {!! $image_path !!}
          </div>
        </div>
        <div class="d-flex flex-column">
          <div class="fw-semibold text-decoration-none">{{ $user->full_name }}</div>
          <small class="text-muted">{{ $user->identification_number }}</small>
          <div class="align-items-center d-flex gap-2 justify-content-between mt-2">
            <span class="btn btn-sm btn-label-primary waves-effect">
              <i class="fs-5 mx-xl-n5 ti ti-stack-2"></i>
            </span>
            <div class="gap-0 d-flex flex-column user-profile-details">
              @if(!empty($courses))
                <small>{{ $courses[0]->university_program_name }}</small>
                <small>{{ $courses[0]->semester_name }}</small>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Course List -->
  <div class="card mb-2">
    <div class="card-header">
      Courses
    </div>
    <hr class="mt-0">
    <div class="card-body">
      <table class="table mb-0">
        <tbody>
          @foreach($courses as $course)
          <tr>
            <td>
              <div class="mb-2">
                <h6 class="mb-0">{{ $course->course_name }}</h6>
                <small class="text-muted">Course Code - {{ $course->course_code }}</small>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>