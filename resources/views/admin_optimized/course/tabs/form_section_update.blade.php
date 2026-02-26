<input type="hidden" name ="section_id" value="{{$row->section_id}}" />
<div class="row">
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Name') }}<span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section" disabled>
          <option value="">Select a section</option>
          @foreach($sections as $section)
          <option value="{{$section->section_id}}" {{($row->section_id == $section->section_id) ? 'selected' : ''}}>{{$section->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  @if(permissionCheck(['course_section_program_button','All Permission']) && $syncSetting->is_program_tagging == 'y')
  <div class="col-md-6 mb-3">
    <label for="course_code" class="form-label">{{ __('adminstaticword.Program') }} Tagging</label>
    <div class="form-group select2-primary">
      <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a Program" @if($row->university_program_id) disabled @endif>
        <option value="">Select a Program</option>
        @foreach($programs_list as $program)
        <option value="{{$program->university_program_id}}" {{($row->university_program_id == $program->university_program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  @endif

</div>

<div class="row">
  <div class="col-md-12 mb-3">
    <label for="course_code" class="form-label">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</label>
    <div class="form-group select2-primary">
      <select id="teacher_id" name="teacher_id[]" class="form-select select2" data-allow-clear="true" multiple>
        @foreach($teachers as $teacher)
        <option value="{{$teacher->id}}" {{(in_array($teacher->id,$course_teachers)) ? 'selected' : ''}}>{{$teacher->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>