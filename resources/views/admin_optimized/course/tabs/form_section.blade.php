<form id="validation-form-{{$row}}" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="card mt-3">
    <div class="card-body">
      <div class="row">
        <div class="col mb-3">
          <div class="form-group">
            <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Name') }}<span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="section_id{{$row}}" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section">
                <option value="">Select a section</option>
                @foreach($sections as $section)
                <option value="{{$section->section_id}}">{{$section->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        @if(isset($syncSetting->is_program_tagging) && ($syncSetting->is_program_tagging == 'y'))
        <div class="col mb-3">
          <label for="course_code" class="form-label">{{ __('adminstaticword.Program') }} Tagging</label>
          <div class="form-group select2-primary">
            <select id="program_id{{$row}}" name="program_id[]" class="form-select select2" data-allow-clear="true" multiple>
              @foreach($programs_list as $program)
              <option value="{{$program->university_program_id}}">{{$program->name}}</option>
              @endforeach
            </select>
          </div>
        </div>
        @endif

        
        <div class="col mb-3">
          <label for="course_code" class="form-label">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</label>
          <div class="form-group select2-primary">
            <select id="teacher_id{{$row}}" name="teacher_id[]" class="form-select select2" data-allow-clear="true" multiple>
              @foreach($teachers as $teacher)
              <option value="{{$teacher->id}}">{{$teacher->full_name}}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
          Save
        </button>
        <a href="{{route('course.section', $id)}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </div>
  </div>
</form>