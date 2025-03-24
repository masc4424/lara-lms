@foreach($course_types as $course_type)
<div class="form-check form-check-inline mb-3">
  <input class="form-check-input" type="checkbox" id="course_type_{{$course_type->course_type_id}}" name="course_types[]" value="{{$course_type->course_type_id}}" {{$course_type->coursetype_degreetype_mapping_id ? 'checked' : ''}}>
  <label class="form-check-label" for="course_type_{{$course_type->course_type_id}}">{{$course_type->name}}</label>
</div>
@endforeach