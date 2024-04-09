@extends(view_admin.'/layouts.master')
@section('parent_url', route('student_venue.index'))
@section('parent_title', __('adminstaticword.Student'). ' ' . __('adminstaticword.Venue'))
@section('title', $title)
@section('stylesheets')
<style>
.switch .switch-input:checked ~ .switch-toggle-slider::after {
    left: 3.15rem;
}
</style>
@endsection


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

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form id="validation-form" class="row g-2" method="post" action="">
  <div class="col-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">{{__('adminstaticword.Add')}} {{__('adminstaticword.Students')}}</h5>
    </div>
  </div>
  <div class="col-9">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header"></h5>
     
    </div>
  </div>
  {{ csrf_field() }}
  <div class="col-3">
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{__('adminstaticword.Venue')}} {{ __('adminstaticword.name') }} : </label>
            Test v name
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Code') }} : </label>
            Test v name
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Capacity') }} : </label>
            Test v name
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.District') }} : </label>
            Test v name
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }} : </label>
            Test v name
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-9">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
            <div class="card-datatable table-responsive">
              <table class="datatables-ajax table">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.Name') }}</th>

                    <th>{{ __('adminstaticword.District') }}</th>

                    <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>
                  </tr>
                </thead>
                <body>
                  <tr>
                    <td>
                      <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                    </td>
                    <td>test name</td>
                    <td>test districe</td>
                    <td>1234567</td>
                  </tr>
                  <tr>
                    <td>
                      <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                    </td>
                    <td>test name</td>
                    <td>test districe</td>
                    <td>1234567</td>
                  </tr>
                  <tr>
                    <td>
                      <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                    </td>
                    <td>test name</td>
                    <td>test districe</td>
                    <td>1234567</td>
                  </tr>
                  <tr>
                    <td>
                      <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                    </td>
                    <td>test name</td>
                    <td>test districe</td>
                    <td>1234567</td>
                  </tr>
                </body>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
      Save
    </button>
    <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
  </div>
</form>

@endsection

@section('scripts')
<script>

</script>

<script src='{{asset(theme."assets/page/venue.js?v=".time())}}'></script>
@endsection