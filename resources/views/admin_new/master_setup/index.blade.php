@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.master_setup'))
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

<div class="nav-align-left mb-4">
  <ul class="nav nav-pills me-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-left-home" aria-controls="navs-pills-left-home" aria-selected="true">
        {{ __('adminstaticword.Examination') }}
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-left-profile" aria-controls="navs-pills-left-profile" aria-selected="false" tabindex="-1">
      {{ __('adminstaticword.QuestionDifficulty') }}
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-left-messages" aria-controls="navs-pills-left-messages" aria-selected="false" tabindex="-1">
      {{ __('adminstaticword.QuestionCategories') }}
      </button>
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade active show" id="navs-pills-left-home" role="tabpanel">
      <p>
        Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
        powder. Bear claw candy topping.
      </p>
      <p class="mb-0">
        Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
        jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
        jujubes sweet.
      </p>
    </div>
    <div class="tab-pane fade" id="navs-pills-left-profile" role="tabpanel">
      <p>
        Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
        cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
        cheesecake fruitcake.
      </p>
      <p class="mb-0">
        Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
        cotton candy liquorice caramels.
      </p>
    </div>
    <div class="tab-pane fade" id="navs-pills-left-messages" role="tabpanel">
      <p>
        Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
        cupcake gummi bears cake chocolate.
      </p>
      <p class="mb-0">
        Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
        roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
        jelly-o tart brownie jelly.
      </p>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Terms')}}</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('terms.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Term') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Term") }}
      </a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('terms.index')}}" data-page="{{__('adminstaticword.Term')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Term') }} {{ __('adminstaticword.id') }}</th>
          <th>{{ __('adminstaticword.Term') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.ExpiresOn') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/term.js?v=".time())}}'></script>
@endsection