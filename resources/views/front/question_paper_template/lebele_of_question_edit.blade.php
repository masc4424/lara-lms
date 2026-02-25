


<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Label_order') }}  </label>
    <input type="number" id="lebel_order_no" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Label_order') }}" name="lebel_order_no"  value="{{$row->lebel_order_no}}" />
  </div>
</div>                    
<div class="row">
<div class="col-md-6">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.marks_division') }}  </label>
    <input type="text" id="lable_marks_division" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.marks_division') }}" name="lable_marks_division" maxlength="32"  value="{{$row->marks_division}}"/>
  </div>
</div>

<div class="col-md-6">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.total_marks') }}  </label>
    <input type="number" id="lable_total_marks" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.total_marks') }}" name="lable_total_marks" maxlength="32"  value="{{$row->total_marks}}"/>
  </div>
</div>
</div>
<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Label_name') }}</label>
    <textarea  rows="8" class="form-control text-editor" id="editor1" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="lebel_txt">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $row->lebel_txt) !!}</textarea>
  </div>
</div>

