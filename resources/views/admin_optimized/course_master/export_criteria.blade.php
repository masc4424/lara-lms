<div class="text-center">
  <h6>Unselect the following which you don't want to export -</h6>
  <input type="hidden" name="name" id="export_name" />
  <input type="hidden" name="code" id="export_code" />
  <input type="hidden" name="course_type" id="export_course_type" />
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
