@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
@endsection
@section('title', __('adminstaticword.master_setup'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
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
<div class="row">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill mb-2" role="tablist">
      @foreach($group_headers as $key1 => $group_header)
        <li class="nav-item" role="presentation">     
          <button type="button" class="nav-link text-wrap @if($group_code==$group_header->group_code) active @endif" role="tab" data-bs-toggle="tab" data-header="{{$group_header->group_code}}" data-bs-target="#{{$group_header->group_code}}" aria-controls="{{$group_header->group_code}}" aria-selected="{{($group_code==$group_header->group_code)?'true':'false'}}" @if($key1>0) tabindex="-1" @endif>
            {{$group_header->name}}
          </button>   
        </li>
      @endforeach
    </ul>
    <div class="tab-content bg-transparent shadow-none py-0">
      <div class="nav-align-left mb-4">
        <ul class="nav nav-pills me-2" role="tablist" style="width:20%">
          @foreach($headers as $key => $header)
            <li class="nav-item" role="presentation">     
              <button type="button" class="nav-link text-wrap @if($code==$header->code) active @endif" role="tab" data-bs-toggle="tab" data-header="{{$header->code}}" data-bs-target="#{{$header->code}}" aria-controls="{{$header->code}}" aria-selected="{{($code==$header->code)?'true':'false'}}" @if($key>0) tabindex="-1" @endif>
              {{$header->name}}
              </button>   
            </li>
          @endforeach
        </ul>
        <div class="tab-content bg-transparent shadow-none py-0" style="width:80%">
          @foreach($headers as $key => $header)
          <div class="tab-pane fade @if($code==$header->code) active show @endif" id="{{$header->code}}" role="tabpanel">
            <div class="row">
              <div class="col-12">
                <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                  <h5 class="card-header mt-2">{{$header->name}}</h5>
                  @if($header->code == 'client_setting' || $header->code =='omp')
                  @elseif($header->code == 'master_setup_faq')
                    @if(permissionCheck(['faq_change_sequence_button','All Permission'])) 
                      <a href="{{route('faq.change_sequence')}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.Change') }} {{ __('adminstaticword.Sequence') }}">
                        <i class="ti ti-arrows-down-up me-1"></i>Change Sequence
                      </a>
                    @endif
                    <a href="{{route('faq.faq_create')}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                      <i class="ti ti-plus me-1"></i>Question
                    </a>
                  @elseif($header->code == 'master_setup_po')
                  <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open pl-3 ps-3" data-action="{{route('master_setup.create_po')}}" >
                      <i class="ti ti-plus me-1"></i>PO
                  </a>
                  @else
                    <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('master_setup.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                      <i class="ti ti-plus me-1"></i>{{$header->name}}
                    </a>
                  @endif
                </div>
              </div>
            </div>
            <div class="card">
              @if($header->code == 'client_setting')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('client_setting.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.prop_key') }}</th>
                        <th>{{ __('adminstaticword.prop_val') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @elseif($header->code == 'master_setup_faq')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Question') }}</th>
                        <th>{{ __('adminstaticword.Category') }}</th>
                        <th>{{ __('adminstaticword.Persona') }}</th>
                        <th>{{ __('adminstaticword.Platform') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @elseif($header->code == 'master_setup_po')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Po') }} {{ __('adminstaticword.Number') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th>{{ __('adminstaticword.Accounts') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @else
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @endif
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div> 
</div>
{{-- <div class="row">
  <div class="nav-align-left mb-4">
    <ul class="nav nav-pills me-2" role="tablist" style="width:20%">
      @foreach($headers as $key => $header)
        <li class="nav-item" role="presentation">     
          <button type="button" class="nav-link text-wrap @if($code==$header->code) active @endif" role="tab" data-bs-toggle="tab" data-header="{{$header->code}}" data-bs-target="#{{$header->code}}" aria-controls="{{$header->code}}" aria-selected="{{($code==$header->code)?'true':'false'}}" @if($key>0) tabindex="-1" @endif>
          {{$header->name}}
          </button>   
        </li>
      @endforeach
    </ul>
    <div class="tab-content bg-transparent shadow-none py-0" style="width:80%">
      @foreach($headers as $key => $header)
      <div class="tab-pane fade @if($code==$header->code) active show @endif" id="{{$header->code}}" role="tabpanel">
        <div class="row">
          <div class="col-12">
            <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
              <h5 class="card-header mt-2">{{$header->name}}</h5>
              @if($header->code == 'client_setting' || $header->code =='omp')
              @elseif($header->code == 'master_setup_faq')
                @if(permissionCheck(['faq_change_sequence_button','All Permission'])) 
                  <a href="{{route('faq.change_sequence')}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.Change') }} {{ __('adminstaticword.Sequence') }}">
                    <i class="ti ti-arrows-down-up me-1"></i>Change Sequence
                  </a>
                @endif
                <a href="{{route('faq.faq_create')}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                  <i class="ti ti-plus me-1"></i>Question
                </a>
              @elseif($header->code == 'master_setup_po')
              <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open pl-3 ps-3" data-action="{{route('master_setup.create_po')}}" >
                  <i class="ti ti-plus me-1"></i>PO
              </a>
              @else
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('master_setup.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                  <i class="ti ti-plus me-1"></i>{{$header->name}}
                </a>
              @endif
            </div>
          </div>
        </div>
        <div class="card">
          @if($header->code == 'client_setting')
            <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('client_setting.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
              <table class="datatables-{{$header->code}} table">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.prop_key') }}</th>
                    <th>{{ __('adminstaticword.prop_val') }}</th>
                    <th>{{ __('adminstaticword.Status') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          @elseif($header->code == 'master_setup_faq')
            <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}">
              <table class="datatables-{{$header->code}} table">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.Question') }}</th>
                    <th>{{ __('adminstaticword.Category') }}</th>
                    <th>{{ __('adminstaticword.Persona') }}</th>
                    <th>{{ __('adminstaticword.Platform') }}</th>
                    <th>{{ __('adminstaticword.Status') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          @elseif($header->code == 'master_setup_po')
            <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}">
              <table class="datatables-{{$header->code}} table">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.Po') }} {{ __('adminstaticword.Number') }}</th>
                    <th>{{ __('adminstaticword.Status') }}</th>
                    <th>{{ __('adminstaticword.Accounts') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          @else
            <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
              <table class="datatables-{{$header->code}} table">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Status') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div> --}}
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/master_setup.js?v=".RELEASE_VERSION)}}'></script>
@endsection