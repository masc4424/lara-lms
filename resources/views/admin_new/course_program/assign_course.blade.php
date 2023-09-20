

@if($disable)

<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <input type="hidden" name="term_id" value="{{$select_term_id}}">
      <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" disabled>
        <option value="" >Select a Terms</option>
        @foreach($term_list as $value)
        <option value="{{$value->term_id }}" @if(isset($select_term_id)) {{ $value->term_id==$select_term_id ? 'selected="selected"' : ''}} @endif>{{$value->term_name}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>


@else

<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template">
        <option value="">Select a Terms</option>
        @foreach($term_list as $value)
        <option value="{{$value->term_id }}" @if(isset($select_term_id)) {{ $value->term_id==$select_term_id ? 'selected="selected"' : ''}} @endif>{{$value->term_name}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>
@endif


<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="course_id" name="course_id[]" class="form-select select2 js-example-basic-single" data-allow-clear="true" data-placeholder="Select a template" multiple="multiple">
        <option value="">Select a Course</option>
        @foreach($course_list as $value)
        <option value="{{$value->mst_courses_id}}" @if(!empty($select_course_array)) {{in_array($value->mst_courses_id,$select_course_array) ? 'selected="selected"' : ''}} @endif>{{$value->title}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>
