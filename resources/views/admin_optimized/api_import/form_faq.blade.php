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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.category') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="faq_categories_id" name="faqCategoryErpId" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.category') }}" required >
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.category') }}</option>
                  @foreach($faq_category as $fc)
                    <option value="{{ $fc->erp_id }}" @if(!empty($row->c4) && $row->c4 == $fc->erp_id) selected @endif>{{ $fc->name }}</option>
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

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="users_support_staff">{{ __('adminstaticword.Staff') }}</label>
                <select name="users_support_staff" id="c7" class="form-control select2">
                  <option value="y" {{ $row->c7 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c7 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="users_support_teacher">{{ __('adminstaticword.Teacher') }}</label>
                <select name="users_support_teacher" id="c8" class="form-control select2">
                  <option value="y" {{ $row->c8 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c8 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="users_support_students">{{ __('adminstaticword.Student') }}</label>
                <select name="users_support_students" id="c9" class="form-control select2">
                  <option value="y" {{ $row->c9 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c9 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="platforms_website">{{ __('adminstaticword.website') }}</label>
                <select name="platforms_website" id="c5" class="form-control select2">
                  <option value="y" {{ $row->c5 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c5 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label for="platforms_mobile">{{ __('adminstaticword.mobile') }}</label>
                <select name="platforms_mobile" id="c6" class="form-control select2">
                  <option value="y" {{ $row->c6 == 'y' ? 'selected' : '' }}>Yes</option>
                  <option value="n" {{ $row->c6 == 'n' ? 'selected' : '' }}>No</option>
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="question">{{ __('adminstaticword.Question') }}  {{-- <span class="text-danger">*</span> !--}}</label>
              <input type="text" id="c2" class="form-control" placeholder="Enter a Question" name="question" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif required />
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Answer') }}  {{-- <span class="text-danger">*</span> !--}}</label>
              <textarea rows="12" class="form-control " id="c3" placeholder="Enter Answer" name="answer" required>{{ ($row->c3) }}</textarea>
            </div>
          </div> 
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          {{ __('adminstaticword.Save') }}
        </button>    
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/faq_api.js?v=".time())}}'></script>
@endsection