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
    @if(permissionCheck(['teacher_course_contents_studentsview_button','All Permission']))
      {{--<a href="{{route('teacher_student_view.course.content',$row->id)}}" class="btn btn-label-primary waves-effect waves-light">
        <i class="ti ti-eyeglass me-1"></i>Student View
      </a>!--}}
      <a href="javascript:void(0)" class="btn btn-label-primary waves-effect waves-light student_view">
        <i class="ti ti-eyeglass me-1"></i>Student View
      </a>
    @endif
    @if(permissionCheck(['course_copy_content','All Permission']))
    <button type="button" class="btn btn-label-primary waves-effect waves-light copy_move_multiple_content" data-action="{{route('teacher.course.copy_content')}}"><i class="ti ti-copy me-1"></i>Copy</button>
    @endif
    <!-- <button type="button" class="btn btn-label-primary waves-effect waves-light copy_move_multiple_content" data-action="{{route('teacher.course.move_content')}}"><i class="ti ti-arrow-right me-1"></i>Move</button> -->
  </div>
  <div class="d-flex right-button-groups">
    @if($row->contain_seperation == 'n' && count($sections_list))
    <div class="me-2 w-px-250">
      <select id="section_id" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="false">
        @foreach($sections_list as $key=>$value)
         <option value="{{$value->section_id}}">{{$value->name}}</option>
        @endforeach 
      </select>
    </div>
    @endif

     @if(permissionCheck(['bulkimport_Question','All Permission']))
    <button type="button" class="btn btn-label-primary waves-effect waves-light me-2 form-open" data-action="{{route('teacher.bulkimport.bulkImportQuestionFromCourse', $row->id)}}" data-title="Bulk Import - Question"><i class="ti ti-upload ti-sm"></i>Bulk Upload Question</button>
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
      @foreach($templates as $key => $template)
      @if($template->parent_course_template_id == 0)
      <div class="search-container" style="width: 100%;">
        <input type="search" id="html5-search-input" class="form-control search-content" placeholder="Search by content" aria-label="Search..." aria-describedby="basic-addon-search31">
      </div>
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

<!-- <div class="accordion mt-3 accordion-bordered">
        <div class="card accordion-item active">
          <h2 class="accordion-header d-flex align-items-center ">
            <button
              type="button"
              class="accordion-button"
              data-bs-toggle="collapse"
              data-bs-target="#accordionWithIcon-1"
              aria-expanded="true">
              <i class="ti ti-grip-vertical ti-sm me-1"></i>
              Header Option 1
            </button>
            <button
              type="button"
              class="btn btn-label-primary btn-sm me-1">
              <i class="ti ti-plus me-1"></i>
              Subject
            </button>
            <button
              type="button"
              class="btn btn-label-danger waves-effect btn-sm me-1">
              <i class="ti ti-ban"></i>
            </button>
            <div class="d-inline-block me-3">
              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
              <div class="dropdown-menu dropdown-menu-end m-0">
                  <form class="form-delete" method="post">
                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                  </form>
              </div>
            </div>
            
          </h2>

          <div id="accordionWithIcon-1" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="accordion mt-3">
                <div class="accordion-item card">
                  <h2 class="accordion-header d-flex align-items-center">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionWithIcon-2"
                      aria-expanded="false">
                      <i class="ti ti-grip-vertical ti-sm me-2"></i>
                      Header Option 2
                    </button>
                  </h2>
                  <div id="accordionWithIcon-2" class="accordion-collapse collapse">
                    <div class="accordion-body">
                      <div class="accordion mt-3">
                        <div class="accordion-item card">
                          <h2 class="accordion-header d-flex align-items-center">
                            <button
                              type="button"
                              class="accordion-button collapsed"
                              data-bs-toggle="collapse"
                              data-bs-target="#accordionWithIcon-3"
                              aria-expanded="false">
                              <i class="ti ti-grip-vertical ti-sm me-2"></i>
                              Header Option 3
                            </button>
                          </h2>
                          <div id="accordionWithIcon-3" class="accordion-collapse collapse">
                            <div class="accordion-body">
                              Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
                              gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
                              dragée caramels. Ice cream wafer danish cookie caramels muffin.
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div> -->