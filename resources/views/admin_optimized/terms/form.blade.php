@if(isset($academic_structure_group) && count($academic_structure_group) == 0)
<span class="text-danger">
  * Before create new term , you have to add <a href="{{route('academic_structure.group.index')}}">Academic Structure</a>.
</span>
@endif
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
        <input type="text" id="term_name" name="term_name" class="form-control" placeholder="Enter the title for the term" value="{{isset($row) ? $row->term_name : ''}}" maxlength="50" pattern="[^,;\\/]*">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.SemesterType') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="semester_type_id" name="semester_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.SemesterType') }}" >
          <option value="">Select {{ __('adminstaticword.SemesterType') }}</option>
          @foreach($examination_name_list as $key=>$value)
          <option value="{{$value->semester_type_id}}" {{(isset($row) && ($value->semester_type_id==$row->semester_type_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                <option value="">Select a level</option>
                @foreach($academic_structure as $struct)
                  <option value="{{$struct->academic_struct_id}}" {{(isset($row) && $row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
  @if(permissionCheck(['is_dept_specific_hod','All Permission']))
  <div class="col-md-6 mb-2 d-flex align-items-center">
    <div class="form-check mt-4">
      <input class="form-check-input" type="checkbox" id="is_department_specific" name="is_department_specific"
            value="y" {{ isset($row) && $row->is_department_specific == 'y' ? 'checked' : '' }}>
      <label class="form-check-label" for="is_department_specific">
        Department Specific
      </label>
    </div>
  </div>
  @endif
</div>
<div class="row g-2">
  <div class="col mb-0">
    <label for="start_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->start_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col mb-0">
    <label for="end_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.EndsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker end-datepicker" id="datepickerEnd">
        <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>
@if($show_referral_term)
  <div class="row mt-3">
    <div class="col-md-6">
      <div class="form-group mb-3">
        <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.referral') }} {{ __('adminstaticword.Term') }}</label>
        <div class="form-group">
          <select id="referral_term_id" name="referral_term_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.referral') }} {{ __('adminstaticword.Term') }}" >
            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.referral') }} {{ __('adminstaticword.Term') }}</option>
            @foreach($referral_term as $key=>$value)
            <option value="{{$value->term_id}}" {{(isset($row) && ($value->term_id==$row->referral_term_id)) ? 'selected="selected"' : ''}}> {{$value->term_name}}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>
  </div>
@endif