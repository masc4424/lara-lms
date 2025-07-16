@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_import') }}">Api Import Module</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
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
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Basic Information</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Degree_type') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="degree_type_id" name="degreeErpId" class="form-select select2 required" data-allow-clear="true" data-action="{{route('master_setup.getPoByDegree')}}" data-placeholder="Select {{ __('adminstaticword.Degree') }}" required >
                  <option value="">Select {{ __('adminstaticword.Degree') }}</option>
                  @foreach($degree_types as $dt)
                    <option value="{{ $dt->erp_id }}" @if(!empty($row->c3) && $row->c3 == $dt->erp_id) selected @endif>{{ $dt->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="erpId" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif required  />
              </div>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.description') }}  {{-- <span class="text-danger">*</span> !--}}</label>
              <textarea rows="2" class="form-control" id="c2" placeholder="Start writing here..." name="poDescription" required>{{ ($row->c2) }}</textarea>
            </div>
          </div> 
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>    
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/po_api.js?v=".time())}}'></script>
@endsection