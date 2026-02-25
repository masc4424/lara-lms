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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}" name="programName" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="erpId" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.ID') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Program') }} {{ __('adminstaticword.ID') }}" name="programCode" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Department') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c4" name="departmentErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Department') }}</option>
                  @foreach($department as $dept)
                    <option value="{{ $dept->erp_id }}" @if(!empty($row->c4) && $row->c4 == $dept->erp_id) selected @endif>{{ $dept->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Degree') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c5" name="degreeErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Degree') }}</option>
                  @foreach($degreeType as $dt)
                    <option value="{{ $dt->erp_id }}" @if(!empty($row->c5) && $row->c5 == $dt->erp_id) selected @endif>{{ $dt->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Award') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c6" name="levelOfStudyErpId" class="form-select filter_multi select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}">                
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}</option>
                  @foreach($award as $a)
                  <option value="{{ $a->erp_id }}" @if(!empty($row->c6) && $row->c6 == $a->erp_id) selected @endif>{{ $a->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Duration') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c7" name="semesterDurationErpId" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Duration') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Duration') }}</option>
                  @foreach($duration as $d)
                  <option value="{{ $d->erp_id }}" @if($row->c7 == $d->erp_id) selected @endif>{{ $d->name }}</option>
                  @endforeach
                </select>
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
<script src='{{asset(theme."assets/page/routine_api.js?v=".time())}}'></script>
@endsection