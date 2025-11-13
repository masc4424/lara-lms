<div class="text-center">
  <h6>Unselect the following which you don't want to export -</h6>
  <input type="hidden" name="status" id="export_status" />
  <input type="hidden" name="mobile_no" id="export_mobile_no" />
  <input type="hidden" name="email" id="export_email" />
  <input type="hidden" name="role" id="export_role" />
  <input type="hidden" name="term_id" id="export_term_id" />
  <input type="hidden" name="university_program_id" id="export_university_program_id" />
  <input type="hidden" name="program_id" id="export_program_id" />
  <input type="hidden" name="role" id="export_role" />
  <input type="hidden" name="verified" id="export_verified" />
  <div class="d-flex">
    <div class="w-25"></div>
    <div>
      @foreach($columns as $key => $column)
      <div class="form-check d-flex mb-2">
        <input class="form-check-input me-2" type="checkbox" name="columns[]" value="{{$key}}" id="{{$key}}" checked="">
        <label class="form-check-label" for="{{$key}}"> {{$column}} </label>
      </div>
      @endforeach
    </div>
  </div>
</div>
