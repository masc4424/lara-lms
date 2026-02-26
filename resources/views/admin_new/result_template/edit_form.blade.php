@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('result_template')}}">Result Templates</a>
</li>
@endsection
{{-- @section('parent_url', $route_list)
@section('parent_title', $parent_title) --}}
@section('title', $title)
@section('body')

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" action="{{route('result_template.create')}}" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Template') }} {{ __('adminstaticword.Formate') }} <span class="text-danger">*</span></label>
                <input type="text" id="name" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Template') }}" name="name"  value="Result Template(Bsc Math - 2024)"/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Template') }}  <span class="text-danger">*</span></label>
                <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                  <option value="">Select</option>
                  @foreach($template_header as  $val)
                  <option value="{{$val->result_formate_header_id}}" selected>{{$val->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>

          </div>

          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="description" id="description" maxlength="200">In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as</textarea>
            </div>
          </div>

        </div>
      </div>
      

      <div class="col-12">
         
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          Save
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    ajaxUpdateStatusUrl = "",
    ajaxUrlAccountRole = "";
    initCkeditor('description',285);


</script>
<script src='{{asset(theme."assets/page/result_template.js?v=".time())}}'></script>

@endsection