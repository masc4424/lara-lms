<div class="row">
  <div class="col-md-12 mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} </label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->title : ''}}">
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="application_start_date" class="form-label">Application start date </label>
      <div class="input-group datepicker end-datepicker datepicker-disable-past" id="datepickerEnd">
        <input type="text" id="application_start_date" name="application_start_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->application_start_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="application_end_date" class="form-label">Application end date </label>
      <div class="input-group datepicker end-datepicker datepicker-disable-past" id="datepickerEnd">
        <input type="text" id="application_end_date" name="application_end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->application_end_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="exam_start_date" class="form-label">Exam start date </label>
      <div class="input-group datepicker end-datepicker datepicker-disable-past" id="datepickerEnd">
        <input type="text" id="exam_start_date" name="exam_start_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->exam_start_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="form-group">
      <label for="exam_end_date" class="form-label">Exam end date </label>
      <div class="input-group datepicker end-datepicker datepicker-disable-past" id="datepickerEnd">
        <input type="text" id="exam_end_date" name="exam_end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->exam_end_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>