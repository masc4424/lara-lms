@extends(view_admin.'/layouts.master')
@section('parent_url', route('venue_foil.index'))
@section('parent_title', __('adminstaticword.Venue') . ' ' .__('adminstaticword.Foil'))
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


{{--<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>--}}

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{$title}}</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{$title}}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                     
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Sub') }}<span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}"">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                     
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }} </label>
                    <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}" name="foil_no" />
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }}<span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                     
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Sub') }}<span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                     
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Capacity') }}<span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                     
                    </select>
                  </div>
                </div>

        
          </div>            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>

</script>

<script src='{{asset(theme."assets/page/venue.js?v=".time())}}'></script>
@endsection