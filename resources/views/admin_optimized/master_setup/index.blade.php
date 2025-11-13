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
  <link rel="stylesheet" href='{{asset("admin/css/media/cropper.css")}}' />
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
  <div class="nav-align-top">
    <ul class="nav nav-tabs nav-fill mb-2" role="tablist">
      @foreach($group_headers as $key1 => $group_header)
        <li class="nav-item" role="presentation">     
          <a href="{{ route('master_setup.index_group', ['group_code' => $group_header->group_code]) }}" 
            type="button" 
            class="nav-link {{ Nav::isResource('group/'.$group_header->group_code) }}" 
            data-header="{{$group_header->group_code}}">
             {{$group_header->name}}
          </a>         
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
                  @if($header->has_add_option == 'y')
                    <div class="create-button d-none" id="add_button_{{$header->code}}">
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
                      <a href="{{route('master_setup.add_new_po')}}" class="btn btn-primary waves-effect waves-light  pl-3 ps-3">
                          <i class="ti ti-plus me-1"></i>New PO
                      </a>
                      @elseif($header->code == 'master_setup_course_categories')
                        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('master_setup.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                          <i class="ti ti-plus me-1"></i>Course Category
                        </a>
                      @else
                        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('master_setup.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                          <i class="ti ti-plus me-1"></i>{{$header->name}}
                        </a>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            </div>
            <div class="card">
              @if($header->code == 'client_setting')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('client_setting.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}"  data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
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
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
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
              @elseif($header->code == 'master_setup_external_link')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.ButtonText') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

              @elseif($header->code == 'bulk_assign_grading_scheme')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.name') }}</th>
                        <th>{{ __('adminstaticword.Grading_Scheme') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>

              @elseif($header->code == 'master_setup_po')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Degree') }} {{ __('adminstaticword.Type') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th>{{ __('adminstaticword.Po') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @elseif($header->code == 'master_setup_section' && $client_setting == 'section_with_order')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.Ordering') }}</th>
                        <th>{{ __('adminstaticword.Status') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @elseif($header->code == 'master_setup_authority')
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
                  <table class="datatables-{{$header->code}} table">
                    <thead>
                      <tr>
                        <th>{{ __('adminstaticword.Sr') }}</th>
                        <th>{{ __('adminstaticword.Code') }}</th>
                        <th>{{ __('adminstaticword.designation') }}</th>
                        <th>{{ __('adminstaticword.Signature') }}</th>
                        <th>{{ __('adminstaticword.start_date') }}</th>
                        <th>{{ __('adminstaticword.end_date') }}</th>
                        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              @else
                <div class="card-datatable table-responsive @if($code==$header->code) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" data-empty-title="{{$header->empty_title}}"  data-empty-subtitle="{{$header->empty_subtitle}}" style="width:100%">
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
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
<script src='{{asset("admin/js/media/cropper.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/master_setup.js?v=".RELEASE_VERSION)}}'></script>
<script src='{{asset(theme."assets/page/global_settings.js?v=".time())}}'></script>
<script>
  var client_setting = "{{ $client_setting }}";
</script>
@endsection