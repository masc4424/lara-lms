<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.MarkingScheme') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="gc_marking_scheme_header_id" name="gc_marking_scheme_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.MarkingScheme') }}" required>
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.MarkingScheme') }}</option>
          @foreach($marking_scheme as $key=>$value)
          <option value="{{$value->gc_marking_scheme_header_id}}" {{(isset($row) && ($value->gc_marking_scheme_header_id==$row->gc_marking_scheme_header_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>