<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Award Type <span class="text-danger">*</span></label>
        <input type="text" id="awards_and_recognitions_award_type" name="awards_and_recognitions_award_type" class="form-control" placeholder="Enter Award Type" value="{{$profile_data->awards_and_recognitions_award_type ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker">
        <label for="term_name" class="form-label">Year <span class="text-danger">*</span></label>
        <input type="text" id="awards_and_recognitions_year" name="awards_and_recognitions_year" class="form-control" placeholder="Enter Year" @if(!empty($profile_data->awards_and_recognitions_year)) value="{{date('d-m-Y',strtotime($profile_data->awards_and_recognitions_year))}}" @else value="{{old('awards_and_recognitions_year')}}" @endif data-input required>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Award Name<span class="text-danger">*</span></label>
        <input type="text" id="awards_and_recognitions_award_name" name="awards_and_recognitions_award_name" class="form-control" placeholder="Enter Award Name" value="{{$profile_data->awards_and_recognitions_award_name ?? ''}}" required>
      </div>
    </div>
  </div>

</div>
