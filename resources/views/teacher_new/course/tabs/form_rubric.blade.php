<input type="hidden" id="i" value="1">
<input type="hidden" id="id" name="id" value="{{$id}}">
<div  id="dynamic_table" class="mb-4">
  <div class="card academy-content shadow-none border p-3" id="rubric_1">

    <div class="row">
      <div class="col mb-3">
        <div class="form-group">
          <label for="title" class="form-label">Criterion {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
          <input type="text" id="criterion_name" name="criterion_name[]" class="form-control" placeholder="Enter Criterion {{ __('adminstaticword.Name') }}" value="" required>
        </div>
      </div>
       <div class="col mb-3">
        <div class="form-group">
          <label for="course_code" class="form-label">Points</label>
          <div class="form-group">
           <input type="number" id="criterion_point" name="criterion_point[]" class="form-control" placeholder="Enter Points" value="" required>
          </div>
        </div>
      </div>
    </div>


    <div class="row">
      <div class="col mb-3">
        <div class="form-group">
          <label for="title" class="form-label">{{ __('adminstaticword.Description') }} <span class="text-danger">*</span></label>
          <textarea rows="3" class="form-control" placeholder="Start writing here..."  name="criterion_description[]" required></textarea>
        </div>
      </div>
    </div>
  </div>
</div>
<button type="button" name="btn_add" id="add_qua" class="btn bg-label-primary btn-sm waves-effect waves-light" data-repeater-create="">
      <i class="ti ti-plus me-1"></i>
      <span class="align-middle">Add</span>
    </button>

{{--  <button type="button" name="btn_rem" id="rem_qua" class="btn bg-label-primary btn-sm waves-effect waves-light" data-repeater-create="">
      <i class="ti ti-x me-1"></i>
      <span class="align-middle">Remove</span>
    </button> !--}}