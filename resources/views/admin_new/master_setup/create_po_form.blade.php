<input type="hidden" name="header_code" value="{{$header_code}}">
<input type="hidden" name="name" value="{{$name}}">
<input type="hidden" name="po_order" value="{{$po_order}}">
<div class="modal-header justify-content-center pt-0">
  <h5 class="modal-title text-center" id="backDropModalTitle">New {{$name}}</h5>
</div>
<div class="row">
  <div class="col-md-12 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
      
      <select id="academic_struct_id" name="academic_struct_id[]" class="form-select select2 required" multiple data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
      @if(isset($academic_structure) && !empty($academic_structure))
        @foreach($academic_structure as $strc)
        <option value="{{$strc->academic_struct_id}}" >{{$strc->name}}</option>
        @endforeach
      @endif
    </select>

    <label for="name" class="form-label">{{ __('adminstaticword.Description') }}</label>
    <textarea name="description" class="form-control"></textarea>
    </div>
  </div>
</div>
