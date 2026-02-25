<div class="row">
  <!-- <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Scale') }} {{ __('adminstaticword.From') }} <span class="text-danger"></span></label>
      <input type="number" id="marks_from" name="marks_from" class="form-control" placeholder="Enter {{ __('adminstaticword.Scale') }} {{ __('adminstaticword.From') }} (Eg. 20)" value="{{isset($row) ? $row->marks_from : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Scale') }} {{ __('adminstaticword.To') }} <span class="text-danger"></span></label>
      <input type="number" id="marks_to" name="marks_to" class="form-control" placeholder="Enter {{ __('adminstaticword.Scale') }} {{ __('adminstaticword.To') }} (Eg. 40)" value="{{isset($row) ? $row->marks_to : ''}}">
    </div>
  </div> -->
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Grade') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter {{ __('adminstaticword.Grade') }}" value="{{isset($row) ? $row->name : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Point') }} <span class="text-danger"></span></label>
      <select id="credit" name="credit" class="form-select">
        <option>Choose {{ __('adminstaticword.Point') }}</option>
        @for($i=1; $i<=10; $i++)
        <option value="{{$i}}" {{(isset($row) && (int)$row->credit==$i) ? 'selected' : ''}}>{{$i}}</option>
        @endfor
      </select>
    </div>
  </div>
  <div class="col-md-12 mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Description') }} <span class="text-danger"></span></label>
      <input type="text" id="description" name="description" class="form-control" placeholder="Enter {{ __('adminstaticword.Description') }}" value="{{isset($row) ? $row->description : ''}}">
    </div>
  </div>
</div>