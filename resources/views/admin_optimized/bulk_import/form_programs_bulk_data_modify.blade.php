@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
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
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Department') }} </label>
                <select id="c1" name="c1" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Department') }}" >
                <option value="">Select {{ __('adminstaticword.Department') }}</option>
                @foreach($department as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c1)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} </label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Name') }}" name="c2"  @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Award') }} </label>
                <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Award') }}" >
                <option value="">Select {{ __('adminstaticword.Award') }}</option>
                @foreach($award as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c3)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Degree_Type') }} </label>
                <select id="c4" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Degree_Type') }}" >
                <option value="">Select {{ __('adminstaticword.Degree_Type') }}</option>
                @foreach($degree_types as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c4)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Code') }} </label>
                <input class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Code') }}" id="c5" name="c5" value="{{isset($row) ? $row->c5 : ''}}">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Duration') }} </label>
                <select id="c6" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Duration') }}" >
                <option value="">Select {{ __('adminstaticword.Duration') }}</option>
                @foreach($semester as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c6)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }} </label>
                <input class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" id="c8" name="c8" value="{{isset($row) ? $row->c8 : ''}}">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c7" name="c7">{{isset($row) ? $row->c7 : ''}}</textarea>
              </div>
            </div>           
          </div>            
        </div>
      </div>
   
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/form_programs_bulk_data_modify.js")}}'></script>
@endsection