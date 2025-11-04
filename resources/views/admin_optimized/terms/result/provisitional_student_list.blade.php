<form class="form-prov" id="form_provisional_ind_list" @if($process_id) action="{{route('terms.result_process.finalize_result_process',$preprocess_id)}}" @else  action="{{route('terms.result_process.provisitional_result_process',$preprocess_id)}}" @endif method="post">
  {{csrf_field()}}
  <div class="text-center mb-4">
    <button type="submit" id="provisitional_result_ind_process" class="btn btn-primary btn-sm waves-effect waves-light" disabled="disabled"><i class="ti ti-arrow-right  ti-sm"></i> @if($process_id) Finalize Result @else Result Process @endif</button>
  </div>
  <div class="card-datatable table-responsive overflow-visible">
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <td class="dt-checkboxes-cell">
              <input type="checkbox" class="form-check-input" id="all_check">
            </td>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</th>
            <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Credits') }}</th>
          </tr>
        </thead>
        <tbody id="courseCheck">
          @foreach($student_list as $student)
            <tr>
              <td class="dt-checkboxes-cell">
                <input type="checkbox" class="dt-checkboxes form-check-input form-users" name="user_group[]" value="{{$student->university_program_id}}_{{$student->program_id}}_{{$student->student_id}}">
              </td>
              <td>{{ $student->student_name }}</td>
              <td>{{ $student->registration_no }}</td>
              <td>{{ $student->total_course_credits }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</form>