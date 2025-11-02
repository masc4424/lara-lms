@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.SemesterGradeCard'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
      <p class="mb-0 text-black-50">{{Session::get('success_details')}}</p>
      @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

@if ($marksheets->isEmpty())
  <div class="card mt-2 text-center">
    <div class="card-body py-5">
      <div class="text-center">
        <h5>Marksheet not generated yet!</h5>
        <img class="w-auto" src="{{ url('images/default/Marksheet_1.png') }}" alt="No Marksheet">
      </div>
    </div>
  </div>
@else
  <div class="row g-2">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h4 class="card-header">{{__('adminstaticword.SemesterGradeCard')}}</h4>   
    </div>
  </div>
  @foreach($groupedMarksheets as $universityProgramId => $programs)
    <div class="row">
      <div class="col-md mb-4 mb-md-2">
        <div class="accordion mt-3" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="heading{{ $universityProgramId }}">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordion{{ $universityProgramId }}"
                aria-expanded="false"
                aria-controls="accordion{{ $universityProgramId }}">
                <span id="accordionHeaderText">
                  {{ $programs->first()->university_program_name }}
                </span>
              </button>
            </h2>

            <div id="accordion{{ $universityProgramId }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $universityProgramId }}" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <div class="card-datatable table-responsive">
                  <table class="datatables-basic border table display nowrap">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Semester') }}</th>
                        <th>{{ __('adminstaticword.Term') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>          
                        <th>{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($programs as $marksheet)
                        <tr>
                          <td>{{ $marksheet->program_name }}</td>
                          <td>{{ $marksheet->term_name }}</td>
                          <td>
                            <div class="badge {{ $marksheet->status == 'Generated' ? 'bg-label-success' : 'bg-label-danger' }} mt-1">
                              {{ $marksheet->status }}
                            </div>
                          </td>
                          <td>
                            @if($marksheet->status == 'Generated')
                              <a href="{{ route('student.marksheet.view', $marksheet->student_id) }}" class="btn btn-primary btn-sm">View</a>
                            @else
                              <button class="btn btn-secondary btn-sm" disabled>View</button>
                            @endif
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div> 
              </div>
            </div>
          </div>
        </div>
      </div>       
    </div>
  @endforeach
@endif

@endsection