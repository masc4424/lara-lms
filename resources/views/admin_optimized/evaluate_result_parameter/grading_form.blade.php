<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Grading_Scheme') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Grading_Scheme') }}" required>
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Grading_Scheme') }}</option>
          @foreach($grding_scheme as $key=>$value)
          <option value="{{$value->result_formate_header_id}}" {{(isset($row) && ($value->result_formate_header_id==$row->result_formate_header_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>