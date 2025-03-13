@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course A</a>
</li>
@endsection
@section('title', __('adminstaticword.Edit'))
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
<div class="d-flex align-items-center">
    <h4>
        <a href="{{ route('teacher.lesson_plan.lesson_plan_index', 1) }}" class="text-dark">
            <i class="fas fa-arrow-left"></i>
        </a>
        Edit Lesson Plan
    </h4>
</div>
<p class="mt-xl-n3 mx-4">Course A</p>

<form method="POST" action="">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Module Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter module title">
                </div>
                <div class="col-md-6">
                    <label class="form-label">COs <i class="ti ti-help text-muted"></i></label>
                    <select class="form-select select2" multiple data-placeholder="No Data Selected">
                        <option value="CO1">CO1</option>
                        <option value="CO3">CO3</option>
                        <option value="CO4">CO4</option>
                        <option value="CO6">CO6</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="learning_outcome" class="form-label">Learning Outcome <span class="text-danger">*</span></label>
                    <input type="text" name="learning_outcome" id="learning_outcome" class="form-control" placeholder="Enter learning outcome">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="taxonomy" class="form-label">Module Blooms Taxonomy</label>
                    <select name="taxonomy[]" id="taxonomy" class="form-select select2" multiple data-placeholder="No Data Selected">
                        <option value="Analyzing BL4">Analyzing - BL4</option>
                        <option value="Understanding BL2">Understanding - BL2</option>
                    </select>
                </div>
            </div>
            <div class="unit-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="form-label">Units</label>
                    <button type="button" class="btn btn-primary btn-sm" id="add-unit"><i class="ti ti-plus"></i> Unit</button>
                </div>
                <div id="unit-section">
                    <div class="unit-item border p-3 rounded mb-3">
                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-label-secondary btn-sm rounded-circle remove-unit d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter unit title">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Learning Outcome <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter learning outcome">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Unit Blooms Taxonomy</label>
                                <select class="form-select select2" multiple>
                                    <option value="Analyzing BL4">Analyzing - BL4</option>
                                    <option value="Understanding BL2">Understanding - BL2</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     
    <div class="card">
        <div class="card-body">
            <label for="resource" class="form-label">Resource</label>
            <textarea id="resource" rows="4" class="form-control" name="resource" placeholder="Enter resource details..."></textarea>
        </div>
    </div>
    
    <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('teacher.lesson_plan.interactive_activity') }}" class="btn bg-label-primary me-2"> <i class="ti ti-plus"></i> Interactive Activity</a>
        <a href="{{ route('teacher.lesson_plan.lesson_plan_index', 1) }}" class="btn btn-primary">Save</a>
    </div>
</form>
@endsection
@section('scripts')
    <script>
        var routeUnitBox = "{{route('teacher.lesson_plan.get_unit_box')}}"
    </script>
    <script src='{{asset(theme."assets/page/teacher/lesson_plan.js")}}'></script>
@endsection
