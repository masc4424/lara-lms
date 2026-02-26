


<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">Question {{ __('adminstaticword.serial_no') }}  <span class="text-danger">*</span></label>
    <input type="number" id="sl_no" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} Question {{ __('adminstaticword.serial_no') }}" name="sl_no"   value="{{$row->sl_no}}" required/>
  </div>
</div>
                   

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">Question {{ __('adminstaticword.serial_title') }} </label>
    <input type="text" id="question_sl_txt" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} Question {{ __('adminstaticword.serial_title') }}" name="question_sl_txt"  value="{{$row->question_sl_txt}}" maxlength="32" />
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.marks_division') }}  </label>
    <input type="text" id="marks_division" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.marks_division') }}" name="marks_division"  value="{{$row->marks_division}}" maxlength="32" />
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.total_marks') }}  </label>
    <input type="text" id="total_marks" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.total_marks') }}" name="total_marks"  value="{{$row->total_marks}}" maxlength="32" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
  </div>
</div>



