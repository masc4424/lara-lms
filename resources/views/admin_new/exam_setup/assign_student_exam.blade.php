@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:(0)" class="text-black"> Examinations</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('exam_setup')}}">Online Examination</a>
</li>
@endsection
@section('title',$per_info->name)
@section('body')


<div class="row">
  <div class="col-12">
    <div class="align-items-center align-items-md-end align-items-sm-start d-flex flex-column flex-md-row mb-3">
      <a class="btn" href="{{route('exam_setup')}}"><i class="ti ti-arrow-left"></i></a>
      <h5 class="card-header m-lg-2 mb-2">{{ __('adminstaticword.Assigned')}} {{ __('adminstaticword.Students')}}</h5>
    </div>
  </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-assigned-student"
                data-table="1"
                aria-controls="nav-assigned-student"
                aria-selected="true">
                {{ __('adminstaticword.Assigned')}} {{ __('adminstaticword.Students')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new != 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-new-assign"
                data-table="2"
                aria-controls="nav-new-assign"
                aria-selected="false">
                {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Students') }}
              </button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="nav-assigned-student" role="tabpanel">
              <div class="row g-2 mb-2">

                @if(permissionCheck(['assign_student_term','All Permission']))
                <div class="col-md-2">
                  <select id="term_id_for_assigned" name="term_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}">{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_university_program','All Permission']))
                <div class="col-md-2">
                  <select id="university_program_id_for_assigned" name="university_program_id" class="form-select select2 filter_data"  data-next-url="{{ route('ajax.getTermCategoryByProgram_for_assigned_student') }}" data-next-id="program_id_for_assigned" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                    @foreach($university_programs as $program)
                    <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_program','All Permission']))
                <div class="col-md-2">
                  <select id="program_id_for_assigned" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semesters')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semesters')}}</option>
                    @foreach($programs as $program)
                    <option value="{{$program->program_id}}">{{$program->name}} ({{$program->code}})</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_course','All Permission']))
                <div class="col-md-2">
                  <select id="assign_student_course_id" name="assign_student_course_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}" data-next-id="assign_student_section_id" data-next-url="{{route('ajax.section_by_course_for_search_student')}}" data-next-value="assign_student_section_id">
                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                    @foreach($course_list as $key=>$value)


                    <option value="{{$value->id}}">{{$value->course_name}} ({{$value->course_code}})</option>


                    @endforeach
                  
                  </select>
                </div>
                @endif

            {{--    @if(permissionCheck(['assign_student_course_two','All Permission'])) !--}}
                <div class="col-md-2">
                  <select id="assign_student_course_id_two" name="assign_student_course_id_two" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} two" data-next-id="assign_student_section_id" data-next-url="{{route('ajax.section_by_course_for_search_student')}}" data-next-value="assign_student_section_id">
                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} two</option>
                    @foreach($course_list as $key=>$value)


                    <option value="{{$value->id}}">{{$value->course_name}} ({{$value->course_code}})</option>


                    @endforeach
                  
                  </select>
                </div>
          {{--    @endif !--}}

                @if(permissionCheck(['assign_student_school_type','All Permission']))
                  <div class="col-md-2">
                    <select id="assign_student_section_id3" name="assign_student_section_id3" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} School {{__('adminstaticword.Type')}}">
                    <option value="">Select Section</option>
                        @foreach($sections as $section)
                        <option value="{{$section->section_id}}" >{{$section->name}}</option>
                        @endforeach
                    </select>
                  </div>
                @endif

                @if(permissionCheck(['assign_student_section','All Permission']))
                <div class="col-md-3">
                  <select  id="assign_student_section_id" name="assign_student_section_id" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
                    <option value="">Select Section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_stream','All Permission']))
                <div class="col-md-3">
                  <select id="assign_student_section_id2" name="assign_student_section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="All Stream" style="width:100%">
                    <option value="">Select Stream</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>
                @endif

                <div class="col-md-2 mt-1">
                  <label  name="assign_student_search" id="assign_student_search" class="btn btn-primary waves-effect waves-light m-1">Search</label>
                </div> 
              </div>


              <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex justify-content-end mb-2 gap-3">
                 @if($is_exam_ended == 'completed')
                    <a href="javascript:void(0);" class="btn btn-secondary waves-effect waves-light not-started">
                        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }} {{ __("adminstaticword.Students") }}
                    </a>
                  @else
                    <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light student-form-open" 
                      data-action="{{route('exam_setup.assign_not_list_students', $per_info->examination_id)}}" 
                      data-title="{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Students') }}">
                        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }} {{ __("adminstaticword.Students") }}
                    </a>
                  @endif
                  <button type="submit" name="submit" value="delete" class="btn btn-label-danger waves-effect waves-light float-end remove-student" disabled>
                    {{ __("adminstaticword.remove") }} {{ __("adminstaticword.Students") }}
                  </button>
                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>
                        <th>{{ __('adminstaticword.is_live_streaming_required') }} </th>
                        <th>{{ __('adminstaticword.is_photo_verification_required') }}</th>
                        <th>{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </form>
            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="nav-new-assign" role="tabpanel">
              <div class="row g-2 mb-2">


                @if(permissionCheck(['assign_student_term','All Permission']))
                <div class="col-md-2">
                  <select id="term_id" name="term_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}">{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_university_program','All Permission']))
                <div class="col-md-2">
                  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data"  data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                    @foreach($university_programs as $program)
                    <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_program','All Permission']))
                <div class="col-md-2">
                  <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semesters')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semesters')}}</option>
                    @foreach($programs as $program)
                    <option value="{{$program->program_id}}">{{$program->name}} ({{$program->code}})</option>
                    @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_course','All Permission']))
                <div class="col-md-2">
                  <select id="course_id" name="course_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="section_id">
                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
                    @foreach($course_list as $key=>$value)
                    <option value="{{$value->id}}">{{$value->course_name}} ({{$value->course_code}})</option>
                    @endforeach
                  </select>
                </div>
                @endif


              @if(permissionCheck(['assign_student_subject_two','All Permission']))
                <div class="col-md-2">
                  <select id="course_id_two" name="course_id_two" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} Two" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="section_id">
                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} Two</option>
                    @foreach($course_list as $key=>$value)
                    <option value="{{$value->id}}">{{$value->course_name}} ({{$value->course_code}})</option>
                    @endforeach
                  </select>
                </div>
              @endif


                @if(permissionCheck(['assign_student_school_type','All Permission']))
                <div class="col-md-2">
                  <select  id="section_id3" name="section_id3" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} School {{__('adminstaticword.Type')}}">
                    <option value="">Select Section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_section','All Permission']))
                <div class="col-md-3">
                  <select id="section_id" name="section_id" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
                    <option value="">Select Section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>
                @endif

                @if(permissionCheck(['assign_student_stream','All Permission']))
                <div class="col-md-3">
                  <select id="section_id2" name="section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="All Stream" style="width:100%">
                    <option value="">Select Stream</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                  </select>
                </div>
                @endif

                <div class="col-md-2 mt-1">
                  <label  name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</label>
                </div>
              </div>
              <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">
                {{csrf_field()}}
                <input type="hidden" name="exam_slot_id" value="{{ $per_info->exam_slot_id }}">

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-2 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="mt-2 mb-3 float-end">
                  <button type="reset" class="btn btn-outline-primary waves-effect">
                    Clear All
                  </button>
                  @if($is_exam_ended == 'completed')
                    <a href="javascript:void(0)" class="btn btn-secondary waves-effect not-started">Assign</a>
                  @else
                    <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Assign</button>
                  @endif
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

 
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Student')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/assign_student_exam.js")}}'></script>
@endsection