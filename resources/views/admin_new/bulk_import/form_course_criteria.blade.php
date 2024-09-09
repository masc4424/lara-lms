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

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} </label>
                <select id="c1" name="c1" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Program') }}" >
                <option value="">Select {{ __('adminstaticword.Program') }}</option>
                @foreach($programs as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c1)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="c2" name="c2" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" >
                <option value="">Select {{ __('adminstaticword.Semester') }}</option>
                @foreach($semester as $value)
                <option value="{{$value->name}}" {{(isset($row) && ($value->name==$row->c2)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Core') }} </label>
                <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Core') }}" >
                <option value="">Select {{ __('adminstaticword.Core') }}</option>
                @foreach($core as $value)
                <option value="{{$value}}" {{(isset($row) && ($value==$row->c3)) ? 'selected="selected"' : ''}}>{{$value}}</option>
                @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Elective') }} </label>
                <select id="c4" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Elective') }}" >
                <option value="">Select {{ __('adminstaticword.Elective') }}</option>
                @foreach($core as $value)
                <option value="{{$value}}" {{(isset($row) && ($value==$row->c4)) ? 'selected="selected"' : ''}}>{{$value}}</option>
                @endforeach
                </select>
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
<script>
</script>
@endsection