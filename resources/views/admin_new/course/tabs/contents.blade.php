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
  <div class="left-button-groups">
    @if(permissionCheck(['course_student_view','All Permission']))
      <a href="javascript:void(0)" class="btn btn-label-primary waves-effect waves-light student_view">
        <i class="ti ti-eyeglass me-1"></i>Student View
      </a>
    @endif
    @if(permissionCheck(['course_copy_content','All Permission']))
      <button type="button" class="btn btn-label-primary waves-effect waves-light copy_move_multiple_content" data-action="{{route('course.copy_content')}}"><i class="ti ti-copy me-1"></i>Copy</button>
    @endif
    <!-- <button type="button" class="btn btn-label-primary waves-effect waves-light copy_move_multiple_content" data-action="{{route('course.copy_content')}}"><i class="ti ti-copy me-1"></i>Copy</button>
    <button type="button" class="btn btn-label-primary waves-effect waves-light copy_move_multiple_content" data-action="{{route('course.move_content')}}"><i class="ti ti-arrow-right me-1"></i>Move</button> -->
  </div>
  <div class="d-flex right-button-groups">

    


    @if($row->contain_seperation == 'n' && count($sections_list))
    <div class="me-2 w-px-250">
      <select id="section_id" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="false" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Section')}}">
       
        @foreach($sections_list as $key=>$value)
         <option value="{{$value->section_id}}">{{$value->name}}</option>
        @endforeach 
      </select>
    </div>
    @endif

    @if(permissionCheck(['bulkimport_Question','All Permission']))
    <button type="button" class="btn btn-label-primary waves-effect waves-light me-2 form-open" data-action="{{route('bulkimport.bulkImportQuestionFromCourse', $row->id)}}" data-title="Bulk Import - Question"><i class="ti ti-upload ti-sm"></i>Bulk Upload Question</button>
    @endif


    @foreach($templates as $key => $template)
    @if($template->parent_course_template_id == 0)
      @if(permissionCheck(['add_course_content','All Permission']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.content_structure',$row->id)}}" data-template-id="{{$template->course_template_id}}" data-template-name="{{$template->name}}" data-parent-structure="0" data-parent-template-id="0" data-course-structure="" data-title="{{ __('adminstaticword.New') }} {{ $template->name }}">
          <i class="ti ti-plus me-1"></i>{{ $template->name }}
        </a>
      @endif
    @endif
    @endforeach
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <div class="search-container w-100">
        <!-- <i class="ti ti-search ti-md me-2"></i> -->
        <input type="search" id="html5-search-input" class="form-control search-content" placeholder="Search by content" aria-label="Search..." aria-describedby="basic-addon-search31">
      </div>
    </div>
  </div>
</div>

@foreach($templates as $key => $template)
@if($template->parent_course_template_id == 0)
<!-- <div class="accordion" id="courseStructure0" data-course-id="{{$row->id}}" data-template-id="0" data-struct-id="0">
</div> -->
@endif
@endforeach

<input type="hidden" id="courseId" value="{{$row->id}}">
<div id="structure_hierarchy">
{!! $structure_hierarchy !!}
</div>

@section('scripts')

@endsection