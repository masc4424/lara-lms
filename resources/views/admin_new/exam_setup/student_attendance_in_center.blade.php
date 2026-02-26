<div class="card-datatable border table-responsive p-2">
<table class="datatables-static table">
  <thead>
    <tr>
      <th></th>
      <th></th>
      <th>{{ __('adminstaticword.Name') }}</th>
      <th>{{ __('adminstaticword.Email') }}</th>
    </tr>
  </thead>
  <tbody>
    @foreach($assigned_students as $student)
    <tr>
      <td>{{$student->assign_exam_student_id}}</td>
      <td>{{$student->attendence_status_in_centre}}</td>
      <td>{{$student->full_name}}</td>
      <td>{{$student->email}}</td>
    </tr>
    @endforeach
  </tbody>  
</table>
</div>