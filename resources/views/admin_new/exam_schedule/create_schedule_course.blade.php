
<div class="row">
<div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">Program <span class="text-danger">*</span></label>
    <div class="form-group">
        <!-- <select id="university_program_id" name="university_program_id" class="form-control select2" 
                data-allow-clear="true" 
                data-next-id="program_id" 
                data-next-url="{{ route('ajax.getProgramListByTerm') }}" 
                data-next-value="{{ old('program_id') }}">
            <option value="">Select a Program</option>
        </select> -->
        <select id="university_program_id" name="university_program_id" class="form-control select2 required" data-allow-clear="true" 
                data-next-id="program_id" 
                data-next-url="{{ route('ajax.getProgramListByTerm') }}" 
                data-next-value="{{ old('program_id') }}"
                data-placeholder="Select Program"

                >
          <option value="">Select a Program</option>
          @foreach ($universityPrograms as $program)
              <option value="{{ $program->university_program_id }}">{{ $program->name }}</option>
          @endforeach
      </select>
    </div>
</div>

  <div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
    <div class="form-group">
    <select name="program_id" id="program_id" class="form-contro select2 required"  data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_exam_schedule')}}" data-next-value="{{old('course_id')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
    </select>

    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 mb-2">
    <label for="dobBackdrop" class="form-label">Course <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select Course">
        <option value="">Select Course</option>
       
      </select>
    </div>
  </div>
</div>
