<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
</style>

<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column mt-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-right justify-content-md-between justify-content-start flex-md-row flex-column float-end">
            <a href="{{route('teacher_student_view.course.content',$row->id)}}" class="btn btn-primary waves-effect waves-light">
        <i class="ti ti-eye me-1"></i>Student View
      </a>
    </div>
</div>


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      @foreach($templates as $key => $template)
      @if($template->parent_course_template_id == 0)
      <div class="search-container" style="width: 85%;">
        <!-- <i class="ti ti-search ti-md me-2"></i> -->
        <input type="search" id="html5-search-input" class="form-control search-content" placeholder="Search by content" aria-label="Search..." aria-describedby="basic-addon-search31">
      </div>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.content_structure',$row->id)}}" data-template-id="{{$template->course_template_id}}" data-template-name="{{$template->name}}" data-parent-structure="0" data-parent-template-id="0" data-course-structure="" data-title="{{ __('adminstaticword.New') }} {{ $template->name }}">
        <i class="ti ti-plus me-1"></i>{{ $template->name }}
      </a>
      @endif
      @endforeach
    </div>
  </div>
</div>

@foreach($templates as $key => $template)
@if($template->parent_course_template_id == 0)
<div class="accordion" id="courseStructure0" data-course-id="{{$row->id}}" data-template-id="0" data-struct-id="0">
</div>
@endif
@endforeach