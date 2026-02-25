@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>
@endsection
@section('title', 'Paper Specific Result Process')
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


<div class="nav-align-top mb-2">
  <div class="tab-content px-0 bg-transparent shadow-none">
    <div class="tab-pane fade show active" id="examination_list" role="tabpanel">
      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row flex-column mb-3">
            <a href="{{ route('result_process.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h5 class="card-header">Paper Specific Result Process</h5>

            <div class="col-md-6">
            
            </div>
            
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-datatable table-responsive" 
            data-ajax-url="{{ route('result_process-paper', ['var_examination_schedule_id' => $schedule_id]) }}" 
            data-exam-type="e" 
            data-page="{{ __('adminstaticword.Exam') }} Schedule">
          <table class="datatables-ajax-e table">
            <thead>
              <tr>
                
                <th>{{ __('adminstaticword.Course') }} </th>
             
                <th >{{ __('adminstaticword.paper') }} Specific {{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var scheduleDetailsProcess = "{{ route('result_process-paper-specific') }}";
</script>
<script src='{{asset(theme."assets/page/result_process_paper_specific.js?v=".time())}}'></script>
@endsection  



  

