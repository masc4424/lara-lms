

<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->title : ''}}" maxlength="60">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Publish on<span class="text-danger">*</span></label>
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="publish_on" name="publish_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>
<div class="row g-2">
  <div class="col">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="content">{{isset($row) ? $row->content : ''}}</textarea>
    </div>
  </div>
</div>