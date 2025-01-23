<div class="text-center">
  <h6>Unselect the following which you don't want to export -</h6>
  <input type="hidden" name="term_id" id="export_term_id" />
  <input type="hidden" name="university_program_id" id="export_university_program_id" />
  <input type="hidden" name="program_id" id="export_program_id" />
  <input type="hidden" name="name" id="export_name" />
  <input type="hidden" name="code" id="export_code" />
  <div class="d-flex justify-content-around">
    <div></div>
    <div>
      @foreach($columns_1 as $key => $column)
      <div class="form-check d-flex mb-2">
        <input class="form-check-input me-2" type="checkbox" name="columns[]" value="{{$key}}" id="{{$key}}" checked="">
        <label class="form-check-label" for="{{$key}}"> {{$column}} </label>
      </div>
      @endforeach
    </div>
    <div>
      @foreach($columns_2 as $key => $column)
      <div class="form-check d-flex mb-2">
        <input class="form-check-input me-2" type="checkbox" name="columns[]" value="{{$key}}" id="{{$key}}" checked="">
        <label class="form-check-label" for="{{$key}}"> {{$column}} </label>
      </div>
      @endforeach
    </div>
  </div>
</div>
