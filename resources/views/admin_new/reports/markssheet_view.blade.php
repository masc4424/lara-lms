 <table class="table table-bordered">
    <tbody>
      <tr>
        <td colspan="2"><b>Programme:</b> {{ $program->name ?? 'N/A' }} ({{ $program->code ?? 'N/A' }})</td>
        <td><b>{{ __('adminstaticword.Semester') }}:</b> {{ $semester->name ?? 'N/A' }}</td>
      </tr>
      <tr>
        <td colspan="2"><b>Name:</b> {{ $marksheet->user_name ?? 'N/A' }}</td>
        <td><b>Enrollment ID:</b> {{ $marksheet->enroll_no ?? 'N/A' }}</td>
      </tr>
      <tr>
        <td><b>Exam Held In:</b> {{ $marksheet->exam_held_in ?? 'N/A' }}</td>
        <td><b>Session:</b> {{ $marksheet->name ?? 'N/A' }}</td>
        <td><b>Roll No:</b> {{ $marksheet->roll_no ?? 'N/A' }}</td>
      </tr>
    </tbody>
  </table>

  <table class="table table-bordered text-center fw-bold">
    <thead>
      <tr>
        <th>Course Code</th>
        <th>Credits</th>
        <th>Course Name</th>
        <th>Grade</th>
      </tr>
    </thead>
    <tbody> 
      @foreach($marksheets as $marksheet)    
      <tr>
        <td>{{ $marksheet->course_code }}</td>
        <td>{{ $marksheet->credit }}</td>
        <td>{{ $marksheet->course_name }}</td>
        <td>{{ $marksheet->grade }}</td>
      </tr>
        @endforeach

    </tbody>
  </table>

  <table class="table table-bordered text-center fw-bold">
    <thead>
      <tr>
        <th>TOTAL CREDITS</th>
        <th>SGP</th>
        <th>SGPA</th>
        <th>CGPA</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>{{ $gradecardprint['total_credits'] ?? 'N/A' }}</td>
        <td>{{ $gradecardprint['sgp'] ?? 'N/A' }}</td>
        <td>{{ $gradecardprint['sgpa'] ?? 'N/A' }}</td>
        <td>{{ $gradecardprint['cgpa'] ?? 'N/A' }}</td></tr>
      <tr>
        <td>DATE: N/A</td>
        <td>CHECKED BY</td>
        <td colspan="2">CONTROLLER OF EXAMINATION</td>
      </tr>
    </tbody>
  </table>
