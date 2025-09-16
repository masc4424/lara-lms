@extends(theme_admin.'/layouts.master')
@section('title', __('adminstaticword.Terms') . ' ' . __('adminstaticword.details'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Terms')}}  {{ __("adminstaticword.details") }}</h5>      
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <form method="GET" action="{{ route('terms_details.index') }}">
            <div class="row justify-content-center1">
              <div class="col-md-3 mb-4">
                <input type="text" name="term_name" id="term_name" value="{{ request('term_name') }}" placeholder="{{ __('adminstaticword.Term') }}" class="form-control">
              </div>
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="{{ route('terms_details.index') }}" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" class="btn btn-primary waves-effect waves-light m-1">
                {{ __('adminstaticword.Search') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">  
    <div class="card-datatable table-responsive">
      <table class="datatables-basic table">
        <thead class="bg-body bg-label-primary btn-gray">
          <tr>
            <th>{{ __('adminstaticword.Term') }} {{ __('adminstaticword.id') }}</th>
            <th>{{ __('adminstaticword.Term') }} {{ __('adminstaticword.Title') }}</th>
            <th>{{ __('adminstaticword.ExpiresOn') }}</th>
            <th>{{ __('adminstaticword.Type') }}</th>
            <th class="text-center">{{ __('adminstaticword.Program') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($term_list as $key => $value)
            <tr>
              <td>{{$value->term_serial_id}}</td>
              <td>{{$value->term_name}}</td>
              <td>{{$value->expires_on}}</td>
              <td>{{$value->semester_type}}</td>
              <td class="text-center">
                <a href="{{ route('terms_details.terms_wise_program_details',$value->term_id) }}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
              </td>
            </tr>
          @endforeach 
        </tbody>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var title = "{{ __('adminstaticword.Terms') . ' ' . __('adminstaticword.details') }}";
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".RELEASE_VERSION)}}'></script>
@endsection