@extends(view_teacher.'/layouts.master')

@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="d-flex align-items-center mb-2">
  <a href="{{ route('teacher.lession_plan.lession_plan_index') }}" class="text-dark me-2">
      <i class="fas fa-arrow-left"></i>
  </a>
  <small class="mb-0">New Lesson Plan</small>
</div>
<form method="POST" action="">
  @csrf
  <div class="card">
   
    <div class="card-body">
   
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Enter lesson title">
            </div>

            <div class="col-md-6 mb-3">
                <label for="topics" class="form-label">Topics</label>
                <select name="topics" id="topics" class="form-select">
                    <option value="Lorem">Lorem</option>
                    <option value="Ipsum">Ipsum</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="cos" class="form-label">COs</label>
                <select name="cos" id="cos" class="form-select select2">
                    <option value="CD1">CO1</option>
                    <option value="CD2">CO2</option>
                    <option value="CD3">CO3</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="taxonomy" class="form-label">Bloom's Taxonomy</label>
                <select name="taxonomy[]" id="taxonomy" class="form-select select2">
                    <option value="Analyzing BL4">Analyzing BL4</option>
                    <option value="Understanding BL2">Understanding BL2</option>
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label for="goal" class="form-label">Goal</label>
                <textarea name="goal" id="goal" class="form-control" rows="3" placeholder="Describe the goal of this lesson"></textarea>
            </div>
        </div>

        <ul class="nav nav-tabs" id="lessonTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pop-quiz-tab" data-bs-toggle="tab" data-bs-target="#pop-quiz" type="button" role="tab">Pop Quiz</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="assignment-tab" data-bs-toggle="tab" data-bs-target="#assignment" type="button" role="tab">Assignment</button>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <div class="tab-pane fade show active" id="pop-quiz" role="tabpanel">
            <div class="text-center">
                <div class="d-flex flex-column align-items-center justify-content-center mb-4">
                    <h5>Create a pop quiz for an immersive learning experience for students</h5>
                    <img src="{{ asset('images/default/Group.svg') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
                    <p class="mt-2 mb-4">You can create pop quizzes to</p>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                      <span class="badge rounded-pill bg-label-secondary text-body">
                            <img src="{{ asset('images/default/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                            Identify Knowledge Gaps
                        </span>
                        <span class="badge rounded-pill bg-label-secondary text-body">
                            <img src="{{ asset('images/default/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                            Boost Student Focus
                        </span>
                        
                    </div>
                
                    <a href="{{route('teacher.lession_plan.course_selection')}}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create
                    </a>
                </div>
            </div>

            </div>

            <div class="tab-pane fade" id="assignment" role="tabpanel">
              <div class="text-center">
                  <div class="d-flex flex-column align-items-center justify-content-center mb-4">
                      <h5>Create an assignment for an immersive learning experience for students</h5>
                      <img src="{{ asset('images/default/Group.svg') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
                      <p class="mt-2 mb-4">You can create assignments to</p>
                      
                      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                        <span class="badge rounded-pill bg-label-secondary text-body">
                              <img src="{{ asset('images/default/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                              Identify Knowledge Gaps
                          </span>
                          <span class="badge rounded-pill bg-label-secondary text-body">
                              <img src="{{ asset('images/default/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                              Boost Student Focus
                          </span>
                          
                      </div>
                  
                      <a href="{{route('teacher.lession_plan.course_selection')}}" class="btn btn-primary">
                          <i class="fas fa-plus"></i> Create
                      </a>
                  </div>
              </div>
            </div>
        </div>

    </div>
  </div>
  <div class="d-flex justify-content-end mt-4">
        <button type="button" class="btn bg-label-danger me-2">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>


@endsection

@section('scripts')

<script src='{{asset(theme."assets/page/teacher/lession_plan.js")}}'></script>
@endsection
