  <div class="card academy-content shadow-none border p-3 mt-4"  id="rubric_{{$i}}">


  <p class="text-end mb-0">
    <a href="javascript:void(0)" name="remove_row" id="remove_row" data-rowid="{{$i}}" class="btn-icon btn-label-primary rounded-pill w-auto h-auto">
      <i class="ti ti-x m-1"></i>
    </a>
  </p>


    <div class="row">
      <div class="col mb-3">
        <div class="form-group">
          <label for="title" class="form-label">Criterion {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
          <input type="text" id="criterion_name" name="criterion_name[]" class="form-control" placeholder="Enter Criterion {{ __('adminstaticword.Name') }}" value="">
        </div>
      </div>
       <div class="col mb-3">
        <div class="form-group">
          <label for="course_code" class="form-label">Points</label>
          <div class="form-group">
           <input type="number" id="criterion_point" name="criterion_point[]" class="form-control" placeholder="Enter Points" value="">
          </div>
        </div>
      </div>
    </div>


    <div class="row">
      <div class="col mb-3">
        <div class="form-group">
          <label for="title" class="form-label">{{ __('adminstaticword.Description') }} <span class="text-danger">*</span></label>
          <textarea rows="3" class="form-control" placeholder="Start writing here..."  name="criterion_description[]"></textarea>
        </div>
      </div>
    </div>
  </div>
