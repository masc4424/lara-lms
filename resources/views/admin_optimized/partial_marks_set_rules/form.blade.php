<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="num_correct_op" class="form-label">{{ __('adminstaticword.correctoption') }} <span class="text-danger">*</span></label>
        <input type="number" min="0" name="num_correct_op" value="{{ old('num_correct_op', $data->num_correct_op ?? '') }}" id="num_correct_op" class="form-control" placeholder="Enter correct option number">
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="indi_current_given_ans" class="form-label">{{ __('adminstaticword.gcorrectoption') }} <span class="text-danger">*</span></label>
        <input type="number" min="0" name="indi_current_given_ans" value="{{ old('indi_current_given_ans', $data->indi_current_given_ans ?? '') }}" id="indi_current_given_ans" class="form-control" placeholder="Enter given correct option number">
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="indi_incurrent_given_ans" class="form-label">{{ __('adminstaticword.gincorrectoption') }} <span class="text-danger">*</span></label>
        <input type="number" min="0" name="indi_incurrent_given_ans" value="{{ old('indi_incurrent_given_ans', $data->indi_incurrent_given_ans ?? '') }}" id="indi_incurrent_given_ans" class="form-control" placeholder="Enter given incorrect option number">
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="weightage" class="form-label">{{ __('adminstaticword.Weightage') }} <span class="text-danger">*</span></label>
        <input type="number" step=2 name="weightage" value="{{ old('weightage', isset($data->weightage) ? number_format($data->weightage, 0, '', '') : '') }}" id="weightage" class="form-control" placeholder="Enter correct option number">
      </div>
    </div>
  </div>
</div>