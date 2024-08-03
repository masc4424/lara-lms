<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
</style>

<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}</label>
      <input type="text" name="program_name" id="program_name" class="form-control readonly-prog" maxlength="128" placeholder="{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}"  value="{{$row->program_name}}" readonly />
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.roll_no') }}</label>
      <input type="text" class="form-control" maxlength="128" placeholder="{{ __('adminstaticword.roll_no') }}" name="roll_no"  value="{{$row->roll_no}}" />
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.SchoolType') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.School') }} {{__('Type')}}" >
          <option value="">Select {{ __('adminstaticword.School') }} {{__('Type')}}</option>

           @foreach($sections as $section)
          <option value="{{$section->section_id}}" {{(isset($row) && ($section->section_id==$row->section_id)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
          @endforeach
         
        </select>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="section_id_2" name="section_id_2" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Section') }}" >
          <option value="">Select {{ __('adminstaticword.Section') }}</option>

          @foreach($sections as $section)
          <option value="{{$section->section_id}}" {{(isset($row) && ($section->section_id==$row->section_id_2)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
          @endforeach
         
        </select>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Stream') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="section_id_3" name="section_id_3" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Stream') }}" >
          <option value="">Select {{ __('adminstaticword.Stream') }}</option>

          @foreach($sections as $section)
          <option value="{{$section->section_id}}" {{(isset($row) && ($section->section_id==$row->section_id_3)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
          @endforeach
         
        </select>
      </div>
    </div>
  </div>


</div>

