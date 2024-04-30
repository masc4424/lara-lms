<div class="row">
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.marks_from') }} <span class="text-danger"></span></label>
      <input type="number" id="marks_from" name="marks_from" class="form-control" placeholder="Enter {{ __('adminstaticword.marks_from') }} (Eg. 20)" value="{{isset($row) ? $row->marks_from : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.marks_to') }} <span class="text-danger"></span></label>
      <input type="number" id="marks_to" name="marks_to" class="form-control" placeholder="Enter {{ __('adminstaticword.marks_to') }} (Eg. 40)" value="{{isset($row) ? $row->marks_to : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Name') }} <span class="text-danger"></span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter {{ __('adminstaticword.Name') }}" value="{{isset($row) ? $row->name : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Credits') }} <span class="text-danger"></span></label>
      <input type="number" id="credit" name="credit" class="form-control" placeholder="Enter {{ __('adminstaticword.Credits') }}" value="{{isset($row) ? $row->credit : ''}}">
    </div>
  </div>
</div>