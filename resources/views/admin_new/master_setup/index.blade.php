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
<div class="row">
<div class="nav-align-left mb-4">
  <ul class="nav nav-pills me-2" role="tablist" style="width:20%">
    @foreach($headers as $key => $header)
      @if($header->code == "examination" && permissionCheck(['master_setup_examination','All Permission']) || $header->code == "question_difficulty" && permissionCheck(['master_setup_question_difficulty','All Permission']) || $header->code == "question_categories" && permissionCheck(['master_setup_question_categories','All Permission']) || $header->code == "gender" && permissionCheck(['master_setup_gender','All Permission']) || $header->code == "section" && permissionCheck(['master_setup_section','All Permission']) || $header->code == "question_type" && permissionCheck(['master_setup_question_type','All Permission']) || $header->code == "holiday_type" && !permissionCheck(['master_setup_holiday_type','All Permission']) || $header->code == "degree_type" && permissionCheck(['master_setup_degree_type','All Permission']) || $header->code == "specialization" && permissionCheck(['master_setup_specialization','All Permission']) || $header->code == "course_type" && 
      permissionCheck(['master_setup_specialization','All Permission']) || $header->code == "award" && 
      permissionCheck(['master_setup_gender','All Permission']) || $header->code == "result_formate_header" && 
      permissionCheck(['master_setup_gender','All Permission']))
      <li class="nav-item" role="presentation">     
        <button type="button" class="nav-link text-wrap @if($key==0) active @endif" role="tab" data-bs-toggle="tab" data-header="{{$header->code}}" data-bs-target="#{{$header->code}}" aria-controls="{{$header->code}}" aria-selected="{{($key==0)?'true':'false'}}" @if($key>0) tabindex="-1" @endif>
        {{$header->name}}
        </button>   
      </li>
      @endif
    @endforeach

  </ul>
  <div class="tab-content bg-transparent shadow-none py-0" style="width:80%">
    @foreach($headers as $key => $header)
    <div class="tab-pane fade @if($key==0) active show @endif" id="{{$header->code}}" role="tabpanel">
      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
            <h5 class="card-header">{{$header->name}}</h5>
            @if($header->code == 'client_setting' || $header->code =='omp')
              {{--<a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open-setting" data-action="{{route('client_setting.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                <i class="ti ti-plus me-1"></i>{{$header->name}}
              </a>--}}
            @else
             @if($header->code == "examination" && permissionCheck(['master_setup_examination','All Permission']) || $header->code == "question_difficulty" && permissionCheck(['master_setup_question_difficulty','All Permission']) || $header->code == "question_categories" && permissionCheck(['master_setup_question_categories','All Permission']) || $header->code == "gender" && permissionCheck(['master_setup_gender','All Permission']) || $header->code == "section" && permissionCheck(['master_setup_section','All Permission']) || $header->code == "question_type" && permissionCheck(['master_setup_question_type','All Permission']) || $header->code == "holiday_type" && permissionCheck(['master_setup_holiday_type','All Permission']) || $header->code == "degree_type" && permissionCheck(['master_setup_degree_type','All Permission']) || $header->code == "specialization" && permissionCheck(['master_setup_specialization','All Permission']) || $header->code == "course_type" && 
             permissionCheck(['master_setup_specialization','All Permission']) || $header->code == "award" && 
             permissionCheck(['master_setup_gender','All Permission']) || $header->code == "result_formate_header" && 
      permissionCheck(['master_setup_gender','All Permission']))

              <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('master_setup.create')}}" data-title="{{ __('adminstaticword.New') }} {{$header->name}}">
                <i class="ti ti-plus me-1"></i>{{$header->name}}
              </a>
              @endif
            @endif
          </div>
        </div>
      </div>
      <div class="card">
        @if($header->code == 'client_setting')
          <div class="card-datatable table-responsive @if($key==0) active @endif" data-ajax-url="{{route('client_setting.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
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
        @else
          <div class="card-datatable table-responsive @if($key==0) active @endif" data-ajax-url="{{route('master_setup.index')}}" data-header="{{$header->code}}" data-page="{{$header->name}}" style="width:100%">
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
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/master_setup.js?v=".time())}}'></script>
@endsection