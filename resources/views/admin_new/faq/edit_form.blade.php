@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">Master Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ $route_list }}">FAQs</a>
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h6 class="card-header">{{$faq_details->question}}</h6>
    </div>
  </div>
</div>

<form class="submit-no-disable" id="validation-form" action="{{route('faq.editfaq',$faq_id)}}" method="POST" enctype="multipart/form-data">
      {{ csrf_field() }}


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
                  <select id="question_category" name="question_category" class="form-select text-capitalize w-px-250"  data-placeholder="Select Question Category" required>
                    <option value="">Select</option>
                      @foreach($faq_category as $key=>$cat_val)
                      <option value="{{$cat_val->faq_categories_id}}" {{$faq_details->faq_categories_id == $cat_val->faq_categories_id ? 'selected="selected"' : ''}}>{{$cat_val->name}}</option>
                      @endforeach
                  </select>
                
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="border-end pb-3">
                <div class="col-md p-2 full-height-element">
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" type="checkbox" name="user_support" id="user_support" {{ (($faq_details->users_support_staff == 'y') && ($faq_details->users_support_teacher == 'y') && ($faq_details->users_support_students == 'y')) ? 'checked' : '' }} > All Users

                    <i class="ti ti-info-circle text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Only the selected users will see the FAQs."></i>
                  </div>
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" type="checkbox" value="y" name="users_support_staff" id="users_support_staff" {{$faq_details->users_support_staff == 'y' ? 'checked' : '' }}> Staff &nbsp;
                    <input class="form-check-input" type="checkbox" value="y" name="users_support_teacher" id="users_support_teacher" {{$faq_details->users_support_teacher == 'y' ? 'checked' : '' }}> Teacher &nbsp;
                    <input class="form-check-input" type="checkbox" value="y" name="users_support_students" id="users_support_students" {{$faq_details->users_support_students == 'y' ? 'checked' : '' }}> Students
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="pb-3">
                <div class="col-md p-2 full-height-element">
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" name="platforms_support" type="checkbox" value="all" id="all_phaltforms" {{ (($faq_details->platforms_website == 'y') && ($faq_details->platforms_mobile == 'y')) ? 'checked' : '' }}> All Platforms

                    <i class="ti ti-info-circle text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="FAQs will be visible only on the selected platform."></i>
                  </div>
                  <div class="mt-2 pl-1">
                    <input class="form-check-input" name="platforms_website" type="checkbox" value="y" id="platforms_website" {{$faq_details->platforms_website == 'y' ? 'checked' : '' }}> Website &nbsp;
                    <input class="form-check-input" name="platforms_mobile" type="checkbox" value="y" id="platforms_mobile" {{$faq_details->platforms_mobile == 'y' ? 'checked' : '' }}> Mobile
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      </div>
    </div>
  </div>
</div>

<div class="row mt-2">
  <div class="col-12 mt-4 mb-2">
    <h6 class="card-header">Provide your question and answer here -</h6>
  </div>
</div>
 
<div class="row">
  <div class="col-12">

      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Question <span class="text-danger">*</span></label>
                <input type="text" id="question" class="form-control" placeholder="Enter a Question" name="question" value="{{$faq_details->question}}" required>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">Answer</label>
                <textarea rows="12" class="form-control " id="answer" placeholder="Enter Answer" name="answer" required>{{$faq_details->answer}}</textarea>
              </div>
            </div>

        </div>
      </div>


  </div>
</div>

<div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          {{ __('adminstaticword.Update') }}
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
</form>

@endsection

@section('scripts')
<script>
    initCkeditor('answer');
</script>
<script type="text/javascript">
$(document).ready(function() {
        $('#all_phaltforms').click(function() {
            if ($(this).prop('checked')) {
                // If All Platforms is checked, check Website and Mobile
                $('#platforms_website').prop('checked', true);
                $('#platforms_mobile').prop('checked', true);
            } else {
                // If All Platforms is unchecked, uncheck Website and Mobile
                $('#platforms_website').prop('checked', false);
                $('#platforms_mobile').prop('checked', false);
            }
        });
        // When Website checkbox is clicked
        $('#platforms_website').click(function() {
            if(($(this).prop('checked')) && ($('#platforms_mobile').prop('checked'))) {
              $('#all_phaltforms').prop('checked', true);
            }
            else if ($(this).prop('checked')) {
                // If Website is checked, uncheck All Platforms
                $('#all_phaltforms').prop('checked', false);
            }
            else
            {
              $('#all_phaltforms').prop('checked', false);
            }
        });
        // When Mobile checkbox is clicked
        $('#platforms_mobile').click(function() {
            if(($(this).prop('checked')) && ($('#platforms_website').prop('checked'))) {
              $('#all_phaltforms').prop('checked', true);
            }
            else if($(this).prop('checked')) {
                // If Mobile is checked, uncheck All Platforms
                $('#all_phaltforms').prop('checked', false);
            }
            else
            {
              $('#all_phaltforms').prop('checked', false);
            }
        });
});

$(document).ready(function() {
        $('#user_support').click(function() {
            if ($(this).prop('checked')) {
                // If All Platforms is checked, check Website and Mobile
                $('#users_support_staff').prop('checked', true);
                $('#users_support_teacher').prop('checked', true);
                $('#users_support_students').prop('checked', true);
            } else {
                // If All Platforms is unchecked, uncheck Website and Mobile
                $('#users_support_staff').prop('checked', false);
                $('#users_support_teacher').prop('checked', false);
                $('#users_support_students').prop('checked', false);
            }
        });
        // When Website checkbox is clicked
        $('#users_support_staff').click(function() {
            if(($(this).prop('checked')) && ($('#users_support_teacher').prop('checked'))  && ($('#users_support_students').prop('checked'))) {
              $('#user_support').prop('checked', true);
            }
            else if($(this).prop('checked')) {
                $('#user_support').prop('checked', false);
            }
            else
            {
              $('#user_support').prop('checked', false);
            }
        });
        // When Mobile checkbox is clicked
        $('#users_support_teacher').click(function() {
            if(($(this).prop('checked')) && ($('#users_support_staff').prop('checked'))  && ($('#users_support_students').prop('checked'))) {
              $('#user_support').prop('checked', true);
            }
            else if ($(this).prop('checked')) {
                $('#user_support').prop('checked', false);
            }
            else
            {
              $('#user_support').prop('checked', false);
            }
        });
         $('#users_support_students').click(function() {
            if(($(this).prop('checked')) && ($('#users_support_staff').prop('checked'))  && ($('#users_support_teacher').prop('checked'))) {
              $('#user_support').prop('checked', true);
            }
            else if ($(this).prop('checked')) {
                $('#user_support').prop('checked', false);
            }
            else
            {
              $('#user_support').prop('checked', false);
            }
        });
});
</script>
<script src='{{asset(theme."assets/page/faq_edit.js?v=".time())}}'></script>
@endsection

