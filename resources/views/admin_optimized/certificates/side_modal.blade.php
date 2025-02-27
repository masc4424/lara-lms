<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">{{ $gradingData[0]->result_formate_name }}</h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<p class="m-4 mb-0 mt-xxl-n4 text-muted">{{ $gradingData[0]->course_name }}</p>
<div class="offcanvas-body mx-0 flex-grow-0"> 
    <div class="card-datatable table-responsive">
        <table class="datatables-basic border table display nowrap">
        <thead>
            <tr>
                <th>GRADE</th>
                <th>SCALE</th>
                <th>POINT</th>
                <th>DESCRIPTION</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gradingData as $grading)
                <tr>
                    <td>{{ $grading->name }}</td>
                    <td>{{ $grading->marks_from }}-{{ $grading->marks_to }}</td>
                    <td>{{ $grading->credit }}</td>
                    <td>{{ $grading->description }}</td>
                </tr>
            @endforeach
        </tbody>
        </table>
    </div>              
</div>
