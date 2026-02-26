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


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      @foreach($templates as $key => $template)
      @if($template->parent_course_template_id == 0)
      <div class="search-container w-100">
        <!-- <i class="ti ti-search ti-md me-2"></i> -->
        <input type="search" id="html5-search-input" class="form-control search-content" placeholder="Search by content" aria-label="Search..." aria-describedby="basic-addon-search31">
      </div>
      <!-- <div class="input-group input-group-merge">
        <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
        <input type="text" class="form-control" placeholder="Search by {{strtolower($template_names)}} or content" aria-label="Search..." aria-describedby="basic-addon-search31">
      </div> -->
      @endif
      @endforeach
    </div>
  </div>
</div>

@foreach($templates as $key => $template)
@if($template->parent_course_template_id == 0)
<!-- <div class="accordion mt-3" id="courseStructure0" data-course-id="{{$row->id}}" data-template-id="0" data-struct-id="0">
</div> -->
@endif
@endforeach

<input type="hidden" id="courseId" value="{{$row->id}}">
<div id="structure_hierarchy">
{!! $structure_hierarchy !!}
</div>