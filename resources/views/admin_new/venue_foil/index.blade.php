@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Venue').' '.__('adminstaticword.Foil'))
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
      <h5 class="card-header">{{__('adminstaticword.Venue')}} {{__('adminstaticword.Foil')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(!permissionCheck(['exam.schedule.create','All Permission']))
        <a href="{{route('venue_foil.add_venue_foil')}}" class="btn btn-primary waves-effect waves-light form-open" 
          data-bs-toggle="popover"
          data-bs-placement="bottom"
          data-bs-content="Click here to add {{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}"
          data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}">
          <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}
        </a>
        @endif
      </div>
    </div>
  </div>
</div>



<div class="row g-2 mb-2">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
  {{--<div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-6 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-6 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">Status</option>
                <option value="y">Active</option>
                <option value="n">Inactive</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div> --}}
</div>


<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Name') }}</th>
          
          <th>{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Code') }}</th>

          <th>{{ __('adminstaticword.Capacity') }}</th>

          <th>{{ __('adminstaticword.District') }}</th>

          <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>

          <th>{{ __('adminstaticword.No') }}. {{ __('adminstaticword.Student') }}</th>

          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
      <body>
        <tr>
          <td></td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>Test 1</td>
          <td>
                      <div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>

                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="{{route('venue_foil.venue_foil_assign_student',1)}}" class="dropdown-item change-status" data-action=>Assign Student</a>
                        </div>
                      </div>
          </td>
        </tr>
      </body>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
//var page = "Vanue",
   // ajaxUrl = "{{route('venue_foil.index')}}";
   
</script>
<script src='{{asset(theme."assets/page/venue_foil.js?v=".time())}}'></script>
@endsection