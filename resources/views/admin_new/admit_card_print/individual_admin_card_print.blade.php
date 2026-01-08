@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</span>
</li>
<li class="breadcrumb-item">
  <span href="javascript:void(0);" class="text-black">Pre-Examination</span>
</li>
<li class="breadcrumb-item">
  <span href="javascript:void(0);" class="text-black">Print</span>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('admit_card_print.index') }}">Admin Card Print</a>
</li>
@endsection
@section('title', $title)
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
    <div class="d-flex">
      <a href="{{route('admit_card_print.index')}}">
        <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
      </a>
      <div class="d-flex flex-column">
        <h4 class="card-header">{{ __('adminstaticword.Individual') }} {{ __('adminstaticword.Admit') }} {{__('adminstaticword.Card') }} {{ __('adminstaticword.Print') }}</h4>
        <h6 class="text-muted">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}: {{$schedule_details->schedule_title}}</h6>
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        {{--    <a href="" class="btn btn-primary waves-effect waves-light form-open" 
              data-bs-toggle="popover"
              data-bs-placement="bottom"
              data-bs-content="Click here to add {{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}"
              data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}">
              <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}
            </a> --}}
        </div>
      </div>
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
          {{__('adminstaticword.Advance')}} {{__('adminstaticword.Search')}}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-4">
              <input type="text" name="full_name" id="full_name" value="" placeholder="{{__('adminstaticword.Student')}} {{__('adminstaticword.Name')}}" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="admit_card_number" id="admit_card_number" value="" placeholder="{{__('adminstaticword.Admit')}} {{__('adminstaticword.Card')}} {{__('adminstaticword.No')}}" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="registration_no" id="registration_no" value="" placeholder="{{__('adminstaticword.Registration')}} {{__('adminstaticword.No')}}" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <div class="form-group">
                <select name="program_id" id="program_id" class="form-control select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                  @foreach($programs as $key=>$value)
                    <option value="{{$value->program_id}}" >{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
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
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          {{-- <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th> --}}
          <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>

          <th>{{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }} {{ __('adminstaticword.No') }}</th>


          <th>{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</th>       

          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>      
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
  var page = "Schedule",
    ajaxUrl = "{{route('admit_card_print.individual_admin_card_print',$id)}}";
</script>
<script src='{{asset(theme."assets/page/individual_admit_card_print.js?v=".time())}}'></script>
@endsection