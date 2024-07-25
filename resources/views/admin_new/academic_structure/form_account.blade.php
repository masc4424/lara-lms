@if(!empty($row->academic_struct_id))
<input type="hidden" name="academic_struct_id" @if(!empty($row->academic_struct_id)) value="{{$row->academic_struct_id}}" @endif>
@endif
<input type="hidden" name="parent_academic_struct_id" value="{{$parent_academic_struct_id}}">
<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.name') }}" name="name"  @if(!empty($row->name)) value="{{$row->name}}" @endif />
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.code') }} <span class="text-danger">*</span></label>
      <input type="text" id="code" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.code') }}" name="code"  @if(!empty($row->code)) value="{{$row->code}}" @endif />
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
      <select id="academic_type_id" name="academic_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Type') }}">
        <option value="">{{ __('adminstaticword.Type') }}</option>
        @foreach($type_rows as $value)
        <option value="{{$value->academic_type_id}}" @if(!empty($row->academic_type_id) && $row->academic_type_id==$value->academic_type_id) selected @endif>{{$value->type_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="details">{{ __('adminstaticword.ShortDetail') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="details"> @if(!empty($row->details)) {{$row->details}} @endif</textarea>
    </div>
  </div>
</div>