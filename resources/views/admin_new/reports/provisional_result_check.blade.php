@extends(view_admin.'/layouts.master')
@section('title', 'Provisional Result Check')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Provisional Result Check</h5>
      
        <button type="button" 
            class="btn btn-label-primary waves-effect form-export" 
            data-action=""
            data-title="Export {{ $title }} as XLS file">
          <i class="ti ti-file-export me-1"></i> Export {{ $title }}
        </button>    

    </div>
  </div>
</div>
<div class="accordion" id="accordionExample">
  <div class="card accordion-item">
    <h6 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
      </button>
    </h6>
    <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
        <div class="accordion-body">
            <div class="row justify-content-center1">
              
              <div class="col-md-4 mb-2">
                <label for="examination_schedule_id">Schedule <span class="text-danger">*</span></label>
               <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2 filter_data" data-allow-clear="true" 
                  data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}" data-next-id="university_program_id" data-next-url="{{ route('ajax.getUniversityProgramBySchedule') }}" required>
                  <option value="">Select a Schedule</option>
                  @foreach($exam_schedules as $schedule)
                      <option value="{{ $schedule->examination_schedule_id }}">{{ $schedule->schedule_title }}</option>
                  @endforeach
              </select>

              </div>
              <div class="col-md-4 mb-2">
                  <label for="university_program_id">Program <span class="text-danger">*</span></label>
                  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select a Program" data-next-id="program_id" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" required>

                  </select>
              </div>
              <div class="col-md-3 mb-2">
                  <label for="program_id">Term Category</label>
                  <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}} ">
                      <option value="">Semester</option>

                  </select>
              </div>
           
            </div>
            <div class="justify-content-center mt-3 text-center">
                <a href="{{route('reports.provisional_result_check')}}" class="btn btn-label-primary waves-effect">Reset</a>
                <button type="submit" id="search" name="search" class="btn btn-primary waves-effect waves-light text-white m-1" disabled>Search</button>
            </div>
        </div>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.provisional_result_check')}}" data-page="Student Grade Report">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{__('adminstaticword.Program')}}</th>
          <th>{{__('adminstaticword.Semester')}}</th>
          <th>Cheking Status</th>
          <th>{{__('adminstaticword.action')}}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/page/provisional_result_check.js?v=".time())}}'></script>
@endsection