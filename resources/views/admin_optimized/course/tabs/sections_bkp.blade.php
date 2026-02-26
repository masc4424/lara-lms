<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Sections')}}</h5>
      @if(permissionCheck(['course_section_add','All Permission'])) 
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-title="Section" data-action="{{route('course.create_section',$row->id)}}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Sections") }}
        </a>
      @endif
    </div>
  </div>
</div>
@php
$hideColumns = [];
if(!permissionCheck(['course_section_program_button','All Permission']) || $syncSetting->is_program_tagging != 'y') {
  $hideColumns[] = 1;
}
$hide_columns = implode(',',$hideColumns);
@endphp
<div class="card">
  <div class="card-datatable"  data-ajax-url="{{route('course.section',$row->id)}}" data-page="{{__('adminstaticword.Section')}}" data-hide-columns="{{$hide_columns}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Program') }}</th>
          <th>{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


<div class="col-md-12" id="section-container">
  @if(isset($course_users) && count($course_users) > 0)
    @foreach($course_users as $row_key => $course_user)
    <div class="card mt-3">
      <div class="card-body">
          <form class="form-delete" id="form_delete_{{$row_key}}" action="{{route('course.delete_section',$row->id)}}" method="post">
            {{ csrf_field() }}
            <input type="hidden" name="section_id" value="{{$course_user->section_id}}">
            <div class="flex-row">
              <div class="col d-inline-block float-end">
                @if(permissionCheck(['course_section_edit','All Permission'])) 
                  <a href="javascript:void(0);" class="btn-icon item-edit" data-row="{{$row_key}}"><i class="text-primary ti ti-pencil"></i></a>
                @endif
                @if(permissionCheck(['course_section_delete','All Permission'])) 
                  <a href="javascript:void(0);" class="btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                  <div class="dropdown-menu dropdown-menu-end m-0">
                    <button type="button" class="dropdown-item text-danger delete-section" data-title="section" data-key="{{$row_key}}">Delete</button>
                  </div>
                @endif
              </div>
            </div>
          </form>
        <div class="clearfix"></div>
          <form id="validation-form-{{$row_key}}" class="g-1" method="post">  
            {{ csrf_field() }}
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="section_id" value="{{$course_user->section_id}}">
            <div class="row">
              <div class="col mb-3">
                <div class="form-group">
                  <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Name') }}<span class="text-danger">*</span></label>
                  <div class="form-group">
                    <select id="section_id{{$row_key}}" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section" disabled>
                      <option value="">Select a section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" {{($section->section_id==$course_user->section_id) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              @if(permissionCheck(['course_section_program_button','All Permission'])) 


                @if($syncSetting->is_program_tagging == 'y')
                <div class="col mb-3">
                  <label for="course_code" class="form-label"> {{ __('adminstaticword.Program') }}</label>
                  <div class="form-group">
                    <select id="program_id{{$row_key}}" name="program_id[]" class="form-select select2" data-allow-clear="true" multiple disabled>
                      @foreach($programs_list as $program)
                      <option value="{{$program->university_program_id}}" @if(in_array($program->university_program_id, explode(',', $course_user->university_program_id))) selected @endif>{{$program->name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                @endif



              @endif
              <div class="col mb-3">
                <label for="course_code" class="form-label">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</label>
                <div class="form-group">
                  <select id="teacher_id{{$row_key}}" name="teacher_id[]" class="form-select select2" data-allow-clear="true" multiple disabled>
                    @foreach($teachers as $teacher)
                    <option value="{{$teacher->id}}" @if(in_array($teacher->id, explode(',', $course_user->teacher_id))) selected @endif>{{$teacher->full_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              @if(permissionCheck(['course_section_mentor_button','All Permission'])) 
                <div class="col mb-3">
                  <label for="course_code" class="form-label">Mentor</label>
                  <div class="form-group">
                    <select id="mentor{{$row_key}}" name="mentor" class="form-select select2" data-allow-clear="true" disabled> 
                    </select>
                  </div>
                </div>
              @endif
            </div>
            <div class="col-12 d-none" id="action{{$row_key}}">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                Update
              </button>
              <a href="{{route('course.section', $row->id)}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
            </div>
          </form>
      </div>
    </div>
    @endforeach
  @else
  <div class="mt-3 text-center nosec-avail">
    No sections available
  </div>
  @endif
</div>