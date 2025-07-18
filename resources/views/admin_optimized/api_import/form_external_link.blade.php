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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DisplayName') }}</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DisplayName') }}" name="display_text"  maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Custom') }} {{ __('adminstaticword.Link') }}</label>
                <input type="text" id="c3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Custom') }} {{ __('adminstaticword.Link') }}" name="custom_link" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Admin') }}</label>
                <select id="c4" name="is_admin" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Admin') }}">
                  <option value="n" {{ (old('c4') == 'n' || (isset($row) && $row->c4 == 'n')) ? 'selected' : '' }}>No</option>
                  <option value="y" {{ (old('c4') == 'y' || (isset($row) && $row->c4 == 'y')) ? 'selected' : '' }}>Yes</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Teacher') }}</label>
                <select id="c5" name="is_teacher" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Teacher') }}">
                  <option value="n" {{ (old('c5') == 'n' || (isset($row) && $row->c5 == 'n')) ? 'selected' : '' }}>No</option>
                  <option value="y" {{ (old('c5') == 'y' || (isset($row) && $row->c5 == 'y')) ? 'selected' : '' }}>Yes</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Student') }}</label>
                <select id="c6" name="is_student" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Student') }}">
                  <option value="n" {{ (old('c6') == 'n' || (isset($row) && $row->c6 == 'n')) ? 'selected' : '' }}>No</option>
                  <option value="y" {{ (old('c6') == 'y' || (isset($row) && $row->c6 == 'y')) ? 'selected' : '' }}>Yes</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Setcolor') }}</label>
                <input type="text" id="c7" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Setcolor') }}" name="set_color"  maxlength="32" @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="erpId"  maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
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
<script src='{{asset(theme."assets/page/external_link_api.js?v=".time())}}'></script>
@endsection