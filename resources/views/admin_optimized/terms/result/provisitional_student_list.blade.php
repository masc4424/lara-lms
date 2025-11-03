<div class="card-datatable table-responsive overflow-visible">
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</th>
            <th>{{ __('adminstaticword.GetScore') }}</th>
            <th>{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($student_list as $student)
            <tr>
              <td>{{ $student->student_name }}</td>
              <td>{{ $student->registration_no }}</td>
              <td>{{ $student->get_score }}</td>
              <td>
                <a href="javascript:void(0);" class="text-primary form-req-res text-reset" data-bs-dismiss="offcanvas" aria-label="Close" data-action="{{route('terms.result.marksheet', $student->student_id)}}" data-title="">
                  <i class="ti ti-eye"></i>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>