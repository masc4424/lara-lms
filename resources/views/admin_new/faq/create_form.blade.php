@extends(view_admin.'/layouts.master')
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">Course</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card mt-2">
      <div class="card-body card-widget-separator">
        
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-6 col-lg-4">
              <div class="border-end pb-3">
                <div class="col-md p-2 full-height-element">
                
                  <label class="form-label" for="formValidationName">Question Category
                    <span class="text-danger">*</span>
                  </label>
                  <select id="question_category" name="question_category" class="form-select text-capitalize w-px-250"  data-placeholder="Select Question Category">
                    <option value="">Select</option>
                      @foreach($faq_category as $key=>$cat_val)
                      <option value="{{$cat_val->faq_categories_id}}">{{$cat_val->name}}</option>
                      @endforeach
                  </select>
                
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="border-end pb-3">
                <div class="col-md p-2 full-height-element">
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked=""> All Users

                    <i class="ti ti-info-circle text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Only the selected users will recieve the notifications."></i>
                  </div>
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked=""> Staff
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked=""> Teacher
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked=""> Students
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="pb-3">
                <div class="col-md p-2 full-height-element">
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" name="platforms_support" type="checkbox" value="a" id="all_phaltforms"> All Platforms

                    <i class="ti ti-info-circle text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Notifications will be sent to the selected platform."></i>
                  </div>
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" name="platforms_support" type="checkbox" value="w" id="website_platform"> Website
                    <input class="form-check-input" name="platforms_support" type="checkbox" value="m" id="mobile_platform"> Mobile
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 mt-4">
    <p>Provide your question and answer here -</p>
  </div>
</div>
 <form class="submit-no-disable" id="wizard-validation-form" action="" method="POST" onsubmit="return false" enctype="multipart/form-data">
      {{ csrf_field() }}
<div class="row">
  <div class="col-12">

      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Question <span class="text-danger">*</span></label>
                <input type="text" id="question" class="form-control only-text" placeholder="Enter a Question" name="question" value="">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">Answer</label>
                <textarea rows="12" class="form-control " id="text-editor" placeholder="Enter Answer" name="answer" ></textarea>
              </div>
            </div>

        </div>
      </div>


  </div>
</div>

<div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          {{ __('adminstaticword.Save') }}
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
</form>

@endsection

@section('scripts')
<script>
    initCkeditor('text-editor');
</script>

@endsection

