<form id="validation-form-{{$row}}" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="card mt-3">
    <div class="card-body">
      <div class="row">
        <div class="col mb-3">
          <div class="form-group">
            <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }}<span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="section_id{{$row}}" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.asection') }}">
                <option value="">{{ __('adminstaticword.Select') }} a section</option>
                @foreach($sections as $section)
                <option value="{{$section->section_id}}">{{$section->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="col mb-3">
          <label for="course_code" class="form-label">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Teachers') }}</label>
          <div class="form-group">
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
        {{ __('adminstaticword.Save') }}
        </button>
        <a href="{{route('course.section', $id)}}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.Cancel') }}</a>
      </div>
    </div>
  </div>
</form>