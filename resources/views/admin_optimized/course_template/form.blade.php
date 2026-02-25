@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('coursetemplate.index')}}"> {{__('adminstaticword.Course').' '.__('adminstaticword.Plan').' '.__('adminstaticword.Templates')}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />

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
<form id="validation-form" class="row g-2" method="post" action="{{$action}}">
  <div class="col-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">{{__('adminstaticword.Template')}}</h5>
    </div>
  </div>
  <div class="col-9">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.Hiearchy')}}</h5>
      @if(permissionCheck(['course_template_create_hierarchy','All Permission']))
        <button type="button" class="btn btn-primary btn-sm float-end" data-repeater-create>
          <i class="ti ti-plus me-1"></i>
          <span class="align-middle">{{ __("adminstaticword.Hiearchy") }}</span>
        </button>
      @endif
    </div>
  </div>
  {{ csrf_field() }}
  <div class="col-3">
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{__('adminstaticword.Template')}} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
            <input type="text" 
            id="name" 
            class="form-control" 
            placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.name') }}" 
            name="name" 
            @if(isset($row->name) && strlen(trim($row->name)) > 0) 
                value="{{$row->name}}" 
            @endif />          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-9">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="mb-1 col-sm-9 mb-0 pe-0">
            <label class="form-label" for="form-repeater-0">Tag for level 1</label>
            <input type="text" id="form-repeater-0" class="form-control" placeholder="{{ __('adminstaticword.Course') }}" disabled>
          </div>
        </div>
        <hr>
        <div data-repeater-list="hiearchy">
          @if (count($levels) > 0)
          @foreach($levels as $key => $level)
          <div class="repeater" data-repeater-item data-row="{{$key+2}}" 
              data-template-id="{{isset($level->course_template_id) ? $level->course_template_id : ''}}"
              data-existing="1">
            <div class="row">
              <div class="mb-1 col-sm-9 mb-0 pe-0 pl-n" style="--depth:{{$key+2}}">
                <label class="form-label" for="form-repeater-{{$key+1}}">Tag for level {{$key+2}}</label>
                <input type="text" id="form-repeater-{{$key+1}}" name="level" class="form-control" 
                      placeholder="{{ __('adminstaticword.Level') }} {{ __('adminstaticword.Title') }}" 
                      value="{{$level->name}}">
              </div>
              <div class="mb-1 col-sm-3 align-items-center mb-0">
                @if(permissionCheck(['course_template_remove','All Permission']))
                  <button class="btn btn-label-danger mt-4 waves-effect float-end" type="button" data-repeater-delete="">
                    <i class="ti ti-x ti-xs me-1"></i>
                    <span class="align-middle">Remove</span>
                  </button>
                @endif
              </div>
            </div>
            <hr>
          </div>
          @endforeach
          @else
          <div class="repeater" data-repeater-item data-row="2">
            <div class="row">
              <div class="mb-1 col-sm-9 mb-0 pe-0 pl-n" style="--depth:2">
                <label class="form-label" for="form-repeater-1">Tag for level 2</label>
                <input type="text" id="form-repeater-1" name="level" class="form-control" 
                      placeholder="{{ __('adminstaticword.Level') }} {{ __('adminstaticword.Title') }}" required>
              </div>
              <div class="mb-1 col-sm-3 align-items-center mb-0">
                @if(permissionCheck(['course_template_remove','All Permission']))
                  <button class="btn btn-label-danger mt-4 waves-effect float-end" type="button" data-repeater-delete="">
                    <i class="ti ti-x ti-xs me-1"></i>
                    <span class="align-middle">Remove</span>
                  </button>
                @endif
              </div>
            </div>
            <hr>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    @if(permissionCheck(['course_template_save','All Permission']))
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Save
      </button>
    @endif
    <a href="{{route('coursetemplate.index')}}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var page = "{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}",
      ajaxUrl = "{{route('coursetemplate.index')}}",
      row = {!! count($levels)>0 ? count($levels)+1 : 2 !!},
      deleteTemplateStruct = "{{route('coursetemplate.delete_structure')}}"
  var originalHierarchyCount = {{ count($levels) > 0 ? count($levels) : 1 }};
  console.log("Has Previus Heirarcy: ", originalHierarchyCount);
</script>
<script src='{{asset(theme."assets/vendor/libs/jquery-repeater/jquery-repeater.js")}}'></script>
<script src='{{asset(theme."assets/page/course_template.js?v=".RELEASE_VERSION)}}'></script>
@endsection