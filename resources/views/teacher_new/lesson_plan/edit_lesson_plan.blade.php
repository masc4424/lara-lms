@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ $course->course_name }}</a>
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
        <a href="{{ route('teacher.lesson_plan.lesson_plan_index', $tlpc_id) }}" class="text-black">
            <i class="ti ti-arrow-left"></i>
        </a>
        Edit Lesson Plan
    </h4>
</div>
<p class="mt-xl-n3 mx-4">{{ $course->course_name }}</p>
<form method="POST" id="validation-form" action="{{ route('teacher.lesson_plan.edit_lesson_plan', [$tlpc_id, $id]) }}">
    @csrf
    <input type="hidden" id="mst_courses_id" value="{{ $mst_courses_id }}">
    <input type="hidden" id="lesson_plan_id" value="{{ $id }}">
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6 mb-3">
                    <label for="module_title" class="form-label">Module Title <span class="text-danger">*</span></label>
                    <input type="text" name="module_title" id="module_title" class="form-control" placeholder="Enter module title" value="{{ $lesson_plan->module_title }}">
                </div>
                <div class="form-group col-md-6">
                    <label class="form-label">COs 
                        <a href="javascript:void(0);" data-action="{{route('ajax.getCoDesc')}}" class="form-open-co-desc" data-title="Course Outcomes"><i class="ti ti-help text-muted"></i></a>
                    </label>
                    <select class="form-select select2" name="co_id[]" data-placeholder="No Data Selected" multiple>
                        @foreach($lesson_plan_cos as $co)
                            <option value="{{ $co->co_id }}" {{ $co->lesson_plan_cos_id ? 'selected' : '' }}>{{ $co->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="learning_outcome" class="form-label">Learning Outcome <span class="text-danger">*</span></label>
                    <textarea rows="1" name="learning_outcome" id="learning_outcome" class="form-control" placeholder="Enter learning outcome">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( old('learning_outcome', $lesson_plan->learning_outcome)) !!}</textarea>
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="blooms_taxonomy_level_id" class="form-label">Module Blooms Taxonomy  @if($is_blooms_required === 'y') <span class="text-danger">*</span> @endif</label>
                    <select name="blooms_taxonomy_level_id[]" id="blooms_taxonomy_level_id" class="form-select select2" multiple data-placeholder="No Data Selected"  @if($is_blooms_required === 'y') required @endif>
                        @foreach($blooms_taxonomy_levels as $bloom)
                            <option value="{{ $bloom->blooms_taxonomy_level_id }}" 
                                {{ in_array($bloom->blooms_taxonomy_level_id, $lesson_plan_blooms_taxonomy->where('lesson_plan_units_id', null)->pluck('blooms_taxonomy_level_id')->toArray()) ? 'selected' : '' }}>
                                {{ $bloom->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="unit-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="form-label">Units</label>
                    <button type="button" class="btn btn-primary btn-sm" id="add-unit"><i class="ti ti-plus"></i> Unit</button>
                </div>
                <div id="unit-section">
                    @forelse($lesson_plan_units as $index => $unit)
                    <div class="unit-item border p-3 rounded mb-3">
                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-label-secondary btn-sm rounded-circle remove-unit d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>
                            <div class="form-group col-md-12 mb-3">
                                <label for="unit_title_{{ $index }}" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="unit_title[]" class="form-control" placeholder="Enter unit title" value="{{ $unit->unit_title }}">
                            </div>
                            <div class="form-group col-md-8 mb-3">
                                <label for="learning_outcome_{{ $index }}" class="form-label">Learning Outcome <span class="text-danger">*</span></label>
                                <textarea rows="1" name="unit_learning_outcome[]" class="form-control" placeholder="Enter learning outcome">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade('learning_outcome', $unit->learning_outcome) !!}</textarea>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">Unit Blooms Taxonomy  @if($is_blooms_required === 'y') <span class="text-danger">*</span> @endif</label>
                                <select name="unit_blooms_taxonomy_level_id[{{ $index }}][]" class="form-select select2 unit-bloom-taxonomy" multiple data-placeholder="No Data Selected"  @if($is_blooms_required === 'y') required @endif>
                                    @foreach($blooms_taxonomy_levels as $bloom)
                                        <option value="{{ $bloom->blooms_taxonomy_level_id }}" 
                                            {{ in_array($bloom->blooms_taxonomy_level_id, $lesson_plan_blooms_taxonomy->where('lesson_plan_units_id', $unit->lesson_plan_units_id)->pluck('blooms_taxonomy_level_id')->toArray()) ? 'selected' : '' }}>
                                            {{ $bloom->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                          
                            <div class="form-group mb-3">
                                <label for="description_{{ $index }}" class="form-label">Description</label>
                                <textarea 
                                    name="description[]" 
                                    class="form-control unit-description" 
                                    id="description_{{ $index }}" 
                                    rows="4"
                                    placeholder="Enter unit description">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( old('description', $unit->description)) !!}}</textarea>
                            </div>

                             
                        </div>
                    </div>
                    @empty
                    <div class="unit-item border p-3 rounded mb-3">
                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-label-secondary btn-sm rounded-circle remove-unit d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>
                            <div class="form-group col-md-12 mb-3">
                                <label for="unit_title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="unit_title[]" class="form-control" placeholder="Enter unit title">
                            </div>
                            <div class="form-group col-md-8 mb-3">
                                <label for="learning_outcome" class="form-label">Learning Outcome <span class="text-danger">*</span></label>
                                <input type="text" name="unit_learning_outcome[]" class="form-control" placeholder="Enter learning outcome">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">Unit Blooms Taxonomy</label>
                                <select name="unit_blooms_taxonomy_level_id[0][]" class="form-select select2 unit-bloom-taxonomy" multiple data-placeholder="No Data Selected">
                                    @foreach($blooms_taxonomy_levels as $bloom)
                                        <option value="{{ $bloom->blooms_taxonomy_level_id }}">{{ $bloom->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description">Unit Description</label>
                                <textarea  name="description[]" 
                                    class="form-control unit-description" 
                                    id="description_0" 
                                    rows="4">
                                </textarea>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
     
    <div class="card">
        <div class="form-group card-body">
            <label for="resource" class="form-label">Resource</label>
            <textarea id="resource" rows="4" class="form-control" name="resource" placeholder="Enter resource details...">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $lesson_plan->resource) !!}</textarea>
        </div>
    </div>
    
    <div class="d-flex justify-content-end mt-4">
        <button type="submit" name="action_type" value="interactive" class="btn bg-label-primary me-2">
            <i class="ti ti-plus"></i> Interactive Activity
        </button>
        <button type="submit" name="action_type" value="save" class="btn btn-primary">
            Save
        </button>
    </div>
</form>
@endsection
@section('scripts')
    <script>
        var routeUnitBox = "{{route('teacher.lesson_plan.get_unit_box')}}"
    </script>
    <script src='{{asset(theme."assets/page/teacher/lesson_plan.js")}}'></script>
@endsection