@if(count($course_sections)>0)
  <div class="col-xl-4 mt-3">
  </div>
  @if(!empty($active_section->section_id))
  <form id="validation-form1" method="post" action="{{route('course.remove_students_by_section',[$row->id, $active_section->section_id])}}">
  {{ csrf_field() }}
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
      @if(permissionCheck(['course_teacher_view','All Permission'])) 
        <a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{$active_section->teachers}}" data-bs-original-title="Teachers" aria-describedby="popover841226">
          <i class="ti ti-chalkboard me-1"></i>
        </a>
      @endif
      @if(permissionCheck(['course_section_view','All Permission']))
      <select id="course_section" class="form-select select2" data-allow-clear="false" data-placeholder="">
        @foreach($course_sections as $key => $course_user)
        @php
        if (
              ($active_section->university_program_id !== null &&
                  $active_section->section_id == $course_user->section_id &&
                  $active_section->university_program_id == $course_user->university_program_id)
              ||
              ($active_section->university_program_id === null &&
                  $active_section->section_id == $course_user->section_id)
          ) {
              $activeSectionTotalStudent = (int) $course_user->total_student;
          }
        @endphp
        <option 
        value="{{route('course.section_student',[$row->id, $course_user->section_id, $course_user->university_program_id])}}" 
        
       @if($active_section->section_id==$course_user->section_id && $active_section->university_program_id == $course_user->university_program_id) 
        selected      
        @endif
        
        >
        @if(!empty($course_user->name))
          {{$course_user->name}} - {{$course_user->section_name}} ({{(int)$course_user->total_student}})
        @else
          {{$course_user->section_name}} ({{(int)$course_user->total_student}})
        @endif
      </option>
        @endforeach
      </select>
      @endif
    </div>
        
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
      @if($activeSectionTotalStudent)

        <a href="javascript:void(0);" data-action="{{ route('course.remove_group_assign_student',[$row->id, $active_section->section_id, $active_section->university_program_id ]) }}" class="btn btn-label-danger waves-effect waves-light group_remove">
          <i class="ti ti-trash me-1"></i> {{ __("adminstaticword.remove") }} {{ __("adminstaticword.Group") }}
        </a>  
      
        <a href="javascript:void(0);" data-action="{{ route('course.group_assign_student',[$row->id, $active_section->section_id, $active_section->university_program_id ]) }}" class="btn btn-primary waves-effect waves-light form-open">
          <i class="ti ti-plus me-1"></i> {{ __("adminstaticword.group_assign") }}
        </a>         

        @if(permissionCheck(['course_student_remove','All Permission']))
          <button type="submit" class="btn btn-label-danger waves-effect waves-light remove-student">
            <i class="ti ti-trash me-1"></i>{{ __("adminstaticword.remove") }} {{ __("adminstaticword.Students") }}
          </button>
        @endif
      @endif
      @if(permissionCheck(['student_enroll','All Permission']))
        <a href="{{route('course.assign_students_by_section',[$row->id, $active_section->section_id, $active_section->university_program_id ])}}" class="btn btn-label-primary waves-effect waves-light">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Students") }}
        </a>
      @endif
      @if(permissionCheck(['bulkimport_course_student']) && permissionCheck(['bulkimport_bulk_upload']))
        {{-- <a href="javascript:void(0);" data-action="{{ route('course.bulk_upload_by_section',[$row->id, $active_section->section_id]) }}" class="btn btn-primary waves-effect waves-light form-open">
          <i class="ti ti-upload ti-sm"></i> {{ __("adminstaticword.bulk_upload") }} {{ __("adminstaticword.Students") }}
        </a> As discussed with Satyajit --}} 
      @endif
    </div>
  </div>
  <div class="card">
    <div class="card-datatable table" data-action="{{route('course.section_student',[$row->id, $active_section->section_id, $active_section->university_program_id])}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.ID') }}</th>
            <th>{{ __('adminstaticword.Group') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  </form>
  @endif
@else
  <div class="row mt-5 mb-5 justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card text-center mb-3">
        <div class="card-body">
          <h5 class="card-title">In order to enroll students, please create sections first</h5>
          <a href="{{route('course.section',$row->id)}}" class="btn btn-primary waves-effect waves-light mt-4">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Section") }}
          </a>
        </div>
      </div>
    </div>
  </div>
@endif