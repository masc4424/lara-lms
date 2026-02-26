

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.question') }} Order  </label>
    <input type="number" id="position_order" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.number') }}" name="position_order"  value="{{$row->position_order}}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
  </div>
</div>


<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.question') }} Label  </label>
    <input type="text" id="off_line_question_sl" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.number') }}" name="off_line_question_sl"  value="{{$row->off_line_question_sl}}" />
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">Number of Option Columns</label>
    <input type="number" id="option_columns_no" class="form-control" min="1" max="4" step="1" placeholder="4" name="option_columns_no"  value="{{$row->option_columns_no}}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
  </div>
</div>



