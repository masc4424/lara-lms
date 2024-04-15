@extends(view_admin.'/layouts.master')
@section('parent_url', route('admit_card_print.index'))
@section('parent_title', __('adminstaticword.Print') . ' ' .__('adminstaticword.Admit') . ' ' .__('adminstaticword.Card'))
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.Individual') }} {{ __('adminstaticword.Print') }} {{ __('adminstaticword.Admit') }} {{__('adminstaticword.Card') }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(!permissionCheck(['exam.schedule.create','All Permission']))
    {{--    <a href="" class="btn btn-primary waves-effect waves-light form-open" 
          data-bs-toggle="popover"
          data-bs-placement="bottom"
          data-bs-content="Click here to add {{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}"
          data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}">
          <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}
        </a> --}}
        @endif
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
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>

          <th>{{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}</th>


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