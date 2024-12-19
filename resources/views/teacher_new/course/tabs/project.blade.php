<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">Projects</h5>
      <div class="create-button">
        <a href="{{route('teacher.course.projects.create',$row->id)}}" class="btn btn-primary waves-effect waves-light">
          <i class="ti ti-plus me-1"></i>Create
        </a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 3 days</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project II</h6>
        <a href="{{route('teacher.course.projects.student_group_list', $row->id)}}" class="text-primary fw-semibold">2 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
        </div>
      </div>
      
    </div>
  </div>

  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 2 weeks</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project I</h6>
        <a href="{{route('teacher.course.projects.student_group_list', $row->id)}}" class="text-primary fw-semibold">4 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
<<<<<<< HEAD
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
=======
          <a href="{{route('teacher.course.project_submissions')}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
>>>>>>> 5dd9b80b5f27d0340dd866c2cca90e0beb7b43ce
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-danger mb-2">Expiring in 1 month</span>
          <div class="d-flex justify-content-end gap-2">
            <a href="#" class="text-muted"><i class="ti ti-pencil"></i></a>
            <a href="#" class="text-muted"><i class="ti ti-trash"></i></a>
          </div>
        </div>
        <h6 class="card-title">Group Project V</h6>
        <a href="{{route('teacher.course.projects.student_group_list', $row->id)}}" class="text-primary fw-semibold">4 Sections <i class="ti ti-chevron-right me-1"></i></a>
        <div class="mt-3">
<<<<<<< HEAD
          <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
=======
          <a href="{{route('teacher.course.project_submissions')}}" class="btn btn-primary btn-sm w-100">View Submissions <i class="ti ti-chevron-right me-1"></i></a>
>>>>>>> 5dd9b80b5f27d0340dd866c2cca90e0beb7b43ce
        </div>
      </div>
    </div>
  </div>
</div>
