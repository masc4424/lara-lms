@if(count($course_sections)>0)
  <div class="row">
    <div class="col-12">
      @foreach($course_sections as $key => $course_user)
      @if($active_section->section_id==$course_user->section_id && $active_section->university_program_id==$course_user->university_program_id)
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
        <div class="col-md-6">
          <h5 class="card-header">{{$course_user->name}} - {{$course_user->section_name}} ({{(int)$course_user->total_student}})</h5>
        </div>
        <a href="{{route('course.section_student',[$row->id, $course_user->section_id])}}" class="btn btn-label-primary waves-effect waves-light form-open" data-action="{{route('course.create_page', $row->id)}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Page') }}">
          <i class="ti ti-chevron-left me-1"></i>Back
        </a>
      </div>
      @endif
      @endforeach
    </div>
  </div>
  @if(!empty($active_section->section_id))
  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
        <h5 class="card-header">{{__('adminstaticword.Select')}} {{__('adminstaticword.Students')}}</h5>
      </div>
    </div>
  </div>
  <div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row">
            @if(!$up_id)
            <div class="col-md-3 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Program')}}"  data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Program')}}</option>
                @foreach($program_list as $key=>$value)
                <option value="{{$value->university_program_id}}">{{$value->name}}</option>
                @endforeach
              </select>
            </div>


            <div class="col-md-4 mb-3">
              <div class="form-group">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}} {{__('adminstaticword.category')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}} {{__('adminstaticword.category')}}</option>
                  @foreach($programs as $prog)
                    <option value="{{$prog->program_id}}">
                      {{$prog->name}}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>


            @endif 

            @if(permissionCheck(['active_course_student_search_section','All Permission'])) 
            <div class="col-md-3">
              <select id="section_id" name="section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="All Section" style="width:100%">
                <option value="">Select Section</option>
                  @foreach($section_list as $key=>$value)
                  <option value="{{$value->section_id}}">{{$value->name}}</option>
                  @endforeach
              </select>
            </div>
            @endif
            @if(permissionCheck(['active_course_student_search_stream','All Permission']))
            <div class="col-md-3">
              <select id="section_id3" name="section_id3" class="form-select select2 " data-allow-clear="true" data-placeholder="All Stream" style="width:100%">
                <option value="">Select Stream</option>
                  @foreach($section_list as $key=>$value)
                    <option value="{{$value->section_id}}">{{$value->name}}</option>
                  @endforeach
              </select>
            </div>
            @endif


          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<form id="validation-form" class="g-3" method="post" action="{{route('course.assign_students_by_section',[$row->id, $active_section->section_id, $active_section->university_program_id])}}" success-url="{{route('course.section_student',[$row->id, $active_section->section_id,$active_section->university_program_id])}}">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-datatable table" data-action="{{route('course.section_student',[$row->id, $active_section->section_id, $active_section->university_program_id ])}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.Program') }}</th>
            <th>{{ __('adminstaticword.Sections') }}</th>
            <th>Unique id</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" data-bs-toggle="modal" data-bs-target="#pricingModal">
      Assign
    </button>
    <a href="{{route('course.section_student',[$row->id, $active_section->section_id])}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
  </div>
</form>
@endif
@endif