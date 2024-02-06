@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
@section('body')

<style>
  .dashboard-hide
  {
    display: none;
  }
  .progress {
    --bs-progress-height: 0.25rem;
  }
</style>

<div class="line">
  <a href=""><i class="ti ti-chevron-left"></i> Back</a>
</div>
<div class="row invoice-preview mt-3">
  <div class="col-8 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2 gap-1">
          <div class="me-1">
            <h5 class="mb-1">Are you enjoying the course ?</h5>
            <!-- <p class="mb-1">Prof. <span class="fw-medium"> Devonne Wallbridge </span></p> -->
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-label-success">View Votes</span>
            <!-- <i class="ti ti-share ti-sm mx-4"></i>
            <i class="ti ti-bookmarks ti-sm"></i> -->
          </div>
        </div>

          <div class="w-100">
            

            <div class="plan-statistics  mt-4">
              <div class="d-flex justify-content-between">
                <h6 class="mb-2">Yes</h6>
                <h6 class="mb-2">0</h6>
              </div>
              <div class="progress">
                <div class="progress-bar w-0" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>              
            </div>

            <div class="plan-statistics mt-4">
              <div class="d-flex justify-content-between">
                <h6 class="mb-2">No</h6>
                <h6 class="mb-2">
                  
                        <div class="d-flex align-items-center">
                          <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Andrew Tye" data-bs-original-title="Andrew Tye">
                              <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar">
                            </li>
                          </ul>
                        </div>


                </h6>
              </div>
              <div class="progress">
                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
              </div>              
            </div>


            <div class="plan-statistics mt-4">
              <div class="d-flex justify-content-between">
                <h6 class="mb-2">Maybe</h6>
                <h6 class="mb-2">
                  
                        <div class="d-flex align-items-center">
                          <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Andrew Tye" data-bs-original-title="Andrew Tye">
                              <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar">
                            </li>
                          </ul>
                        </div>


                </h6>
              </div>
              <div class="progress">
                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
              </div>              
            </div>


          </div>
          
      </div>
    </div>

    <div class="col-12 d-flex justify-content-between mt-4">
      <button class="btn btn-outline-primary badge bg-label-primary mt-3 btn_add_option waves-effect" disabled="">
        <i class="ti ti-chevron-left me-sm-1 me-0"></i>
        <span class="align-middle d-sm-inline-block d-none">Previous Item</span>
      </button>
      <button class="btn btn-outline-primary badge bg-label-primary mt-3 btn_add_option waves-effect">
        <span class="align-middle d-sm-inline-block d-none me-sm-1">Next Item</span>
        <i class="ti ti-chevron-right"></i>
      </button>
    </div>

  </div>
  <div class="col-4">
    <div class="card mb-4">
      <h5 class="card-header">Course Content</h5>
      <div class="card-body">
        <div id="jstree-basic">
          structure_hierarchy
        </div>
      </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')
<script>

</script>

@endsection
