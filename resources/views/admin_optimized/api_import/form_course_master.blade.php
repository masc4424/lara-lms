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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}" name="courseName" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif required  />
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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}" name="courseCode" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }}" name="courseCredit" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="isElectiveCourse">Is this an elective course?</label>
                <select name="isElectiveCourse" id="c5" class="form-control select2">
                  <option value="y" {{ $row->c5 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c5 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Account') }} </label>
                <select id="c8" name="accountErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                  @foreach($accounts as $a)
                    <option value="{{ $a->erp_id }}" @if(!empty($row->c8) && $row->c8 == $a->erp_id) selected @endif>{{ $a->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Department') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c9" name="departmentErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Department') }}</option>
                  @foreach($department as $dept)
                    <option value="{{ $dept->erp_id }}" @if(!empty($row->c9) && $row->c9 == $dept->erp_id) selected @endif>{{ $dept->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Award') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c10" name="levelOfStudyErpId" class="form-select filter_multi select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}">                
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Award') }}</option>
                  @foreach($award as $a)
                    <option value="{{ $a->erp_id }}" @if(!empty($row->c10) && $row->c10 == $a->erp_id) selected @endif>{{ $a->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }} </label>
                <select id="c7" name="courseTypeErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}</option>
                  @foreach($courseType as $ct)
                    <option value="{{ $ct->erp_id }}" @if(!empty($row->c7) && $row->c7 == $ct->erp_id) selected @endif>{{ $ct->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }} </label>
                <select id="c6" name="courseTemplateErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</option>
                  @foreach($courseTemplate as $cte)
                    <option value="{{ $cte->erp_id }}" @if(!empty($row->c6) && $row->c6 == $cte->erp_id) selected @endif>{{ $cte->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.L') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c11" class="form-control" placeholder="{{ __('adminstaticword.Enter') }}" name="L" maxlength="32" @if(!empty($row->c11)) value="{{$row->c11}}" @else value="{{old('c11')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.T') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c12" class="form-control" placeholder="{{ __('adminstaticword.Enter') }}" name="T" @if(!empty($row->c12)) value="{{$row->c12}}" @else value="{{old('c12')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.P') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c13" class="form-control" placeholder="{{ __('adminstaticword.Enter') }}" name="P" @if(!empty($row->c13)) value="{{$row->c13}}" @else value="{{old('c13')}}" @endif required  />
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