<input name="examination_id" type="hidden" value="{{$id}}">
<div class="row">
  <div class="col-md-12 mb-2">
    <label for="end_date" class="form-label">Select Date <span class="text-danger">*</span></label>
    <div class="input-group datepicker end-datepicker" id="datepickerEnd" data-enddatepicker=".end-datepicker">
        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
    </div>
  </div>
  <div class="col-md-12">
    <label for="exam_slot_id" class="form-label">Select Slot <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="exam_slot_id" name="exam_slot_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Slot">
        <option value="">Select Slot</option>

      </select>
    </div>
  </div>
</div>