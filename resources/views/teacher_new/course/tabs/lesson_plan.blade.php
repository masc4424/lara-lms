<div class="card text-center mt-3">
    <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
        <h5>No lesson plans found.</h5>
        <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
        <p class="mt-2 mb-4">Lesson plans are created for</p>
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
            <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_1271773.svg') }}" alt="Q&A" class="me-1">
                <small>Structuring Learning</small>
            </span>
            <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/question-2 1.svg') }}" alt="Q&A" class="me-1">
                Meeting Learning Objectives
            </span>
            <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_8916410.svg') }}" alt="Q&A" class="me-1">
                Enhanced Student Understanding
            </span>
            
        </div>
        
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                Efficient Time Management
            </span>
            <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                Measurable Learning Progress
            </span>
            
        </div>
    
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="text-muted"><i class="ti ti-pencil"></i></a>
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <a href="#" class="text-muted mb-1"><i class="ti ti-clock mb-1"></i> 2 Pop Quizzes</a>
                <div class="mt-3">
                    <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">0 COs & 0 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="text-muted"><i class="ti ti-pencil"></i></a>
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <a href="#" class="text-muted mb-1"><i class="ti ti-clock mb-1"></i> 2 Pop Quizzes</a>
                <div class="mt-3">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd"  data-action="{{route('teacher.course.showModal')}}"class="btn bg-label-primary side_modal_open btn-sm w-100">View Details</a>

                </div>
            </div>
        </div>
    </div>
   
</div>
<!-- <script src='{{asset(theme."assets/page/teacher/view_details_modal.js?v=".time())}}'></script> -->
