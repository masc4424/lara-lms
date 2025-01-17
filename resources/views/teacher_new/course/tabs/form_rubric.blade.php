<form id="rubric-form" class="row g-1" method="post" enctype="multipart/form-data" novalidate="novalidate">
  @csrf
  <div class="mt-3">
    <input type="hidden" id="i" value="1">
    <input type="hidden" id="course_id" name="course_id" value="{{$id}}">
    <input type="hidden" id="tran_gc_marking_scheme_id" name="tran_gc_marking_scheme_id" value="{{$tran_gc_marking_scheme_id}}">
    <div  id="dynamic_table" class="">
      <div class="card academy-content shadow-none border p-3" id="rubric_1">
        <div class="d-flex justify-content-end">
          <button type="button" name="btn_add" id="add_qua" class="bg-label-primary btn w-px-100 waves-effect waves-light" data-repeater-create="">
            <i class="ti ti-plus me-1"></i>
            <span class="align-middle">Add</span>
          </button>
        </div>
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
    <div class="float-end">
      <a href="{{route('teacher.course.evaluation_marking', $row->id)}}" class="btn bg-label-primary cancel-subscription me-2 mt-3 waves-effect">Cancel</a>
      <button id="import-export-button" class="btn btn-primary mt-3 waves-effect waves-light">
        Save
      </button>
    </div>
  </div>
</form>