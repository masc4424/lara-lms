<div id="std_progress">

</div>


<script>
  var student_id = "{{$student_id}}";
  var course_id = "{{$cid}}";
  var std_progress_url = "{{route('student.course.fetch_student_progress')}}"
</script>
<script src='{{asset(theme."assets/page/teacher".$custom_js."?v=".time())}}'></script>

