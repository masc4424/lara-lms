<div class="d-flex align-items-sm-start align-items-center justify-content-between flex-md-row flex-column mt-2 mb-3">
  <div class="d-flex gap-2 justify-content-start">
    <a href="{{route('teacher.course.index')}}" class="show-listView"><i class="fas fa-arrow-left text-muted mt-1"></i></a>
    <h5>Student Progress</h5>
  </div>
  <div class="d-flex gap-2">
    @if(permissionCheck(['teacher_view_student_certificate','All Permission']))             
      <button class="btn btn-secondary h-px-40"><i class="ti ti-eye"></i> Certificate</button>
    @endif
    <div class="mb-2">
      <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select a section" data-next-url="{{route('ajax.getStudentBySection')}}" data-next-id="student_id">
        <option value="">Select a section</option>
        @foreach($sections as $section)
          <option value="{{$section->section_id}}, {{$section->university_program_id}}, {{$cid}}">{{$section->university_name}} : {{$section->name}}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-2">
      <select id="student_id" name="student_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select a student">
        <option value="">Select a student</option>
        {{-- @foreach($students as $student)
          <option value="{{ $student->user_id }}" {{ $student->user_id == $student_id ? 'selected' : '' }}>
            {{ $student->full_name }}
          </option>
        @endforeach --}}
      </select>
    </div>
  </div>
</div> 

<div id="std_progress">

</div>


<script>
  var student_id = "{{$student_id}}";
  var course_id = "{{$cid}}";
  var section_id = "{{$section_id}}";
  var std_progress_url = "{{route('teacher.course.fetch_student_progress')}}"
</script>
<script src='{{asset(theme."assets/page/teacher".$custom_js."?v=".time())}}'></script>

