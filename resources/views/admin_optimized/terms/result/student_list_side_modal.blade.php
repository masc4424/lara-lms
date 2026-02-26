<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="tf-icons ti ti-list"></i> {{ __('adminstaticword.Student')}} {{ __('adminstaticword.list')}}
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0">                          
  <p>Fresh {{ __('adminstaticword.Student')}} </p>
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
  <p>Backlog {{ __('adminstaticword.Student')}} </p>
  <div class="card-datatable table-responsive overflow-visible">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Student')}} {{ __('adminstaticword.Name')}}</th>
          <th>{{ __('adminstaticword.Registration')}} {{ __('adminstaticword.No')}}</th>
          <th>{{ __('adminstaticword.GetScore')}}</th>
          <th>{{ __('adminstaticword.Action')}}</th>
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