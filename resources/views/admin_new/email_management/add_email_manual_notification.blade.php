@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('emailmanagement.list_manual_notification') }}">{{ __('adminstaticword.Manual') }} {{ __('adminstaticword.Notifications') }}</a> 
</li>

@endsection
@section('title', $title)
@section('body')

@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.css")}}' />
<style type="text/css">
  #specific_user_container
  {
    display: none;
  }
</style>
@stop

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
<form class="validation-form" class="g-3" method="post" enctype="multipart/form-data">
{{ csrf_field() }}

<div class="row mb-3">
  <div class="col-12">
    <h6 class="mt-0">{{ __('adminstaticword.SelectUsers') }}</h6>
    <div class="card">
      <div class="card-body pb-0">
        <div class="col-12">
      {{--    <h6>{{ __('adminstaticword.SelectUser') }}</h6>
          <hr class="mt-0" /> --}}
        </div>        
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
              <div class="form-group mb-4">
                <div class="form-check form-check-inline mt-1">
                  <input class="form-check-input" type="radio" name="user_type" id="user_type" value="all_users" checked>
                  <label class="form-check-label" for="offline">All Users</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="user_type" id="user_type" value="specific_users" >
                  <label class="form-check-label" for="online">Specific Users</label>
                </div>
              </div>
            </div>
        </div>
        <div class="row">
          <div class="col-md-12">
              <div class="form-group mb-4" id="all_user_container">
                <div class="form-check form-check-inline mt-1">
                  <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked="">
                  <label class="form-check-label" for="offline">Staff</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked="">
                  <label class="form-check-label" for="offline">Teachers</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked="">
                  <label class="form-check-label" for="offline">Students</label>
                </div>
              </div>
              <div class="form-group mb-4" id="specific_user_container">
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Filter') }} {{ __('adminstaticword.Users') }} {{ __('adminstaticword.By') }} <span class="text-danger">*</span></label>
                    <select name="filter_users_by" class="form-select filter_users_by" id="filter_users_by" data-allow-clear="true" data-placeholder="Select">
                      <option value="">Select</option>
                      <option value="course">Course</option>
                      <option value="program">Program</option>
                      <option value="account">Account</option>
                      <option value="email">E-mail</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-12 form-group mb-4" id="specific_container_wrap"></div>
              </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
      <h6 class="mt-0">{{ __('adminstaticword.Content') }}</h6>
      <div class="card">        
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
       {{--   <div class="col-12">
            <h6>Content</h6>
            <hr class="mt-0" />
          </div> --}}
          @endif

          <div class="card-header pt-0">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
              <li class="nav-item">
                <button
                  class="nav-link active"
                  data-bs-toggle="tab"
                  data-bs-target="#form-tabs-details"
                  role="tab"
                  aria-selected="true">
                  Details
                </button>
              </li>
              <li class="nav-item">
                <button
                  class="nav-link"
                  data-bs-toggle="tab"
                  data-bs-target="#form-tabs-attachments"
                  role="tab"
                  aria-selected="false">
                  Attachments
                </button>
              </li>
            </ul>
          </div>


          <div class="tab-content">
            <div class="tab-pane fade active show" id="form-tabs-details" role="tabpanel">

              <div class="row">
                
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Event') }} {{ __('adminstaticword.Name') }}  <span class="text-danger">*</span></label>
                    <input type="text" id="event_name" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Event') }} {{ __('adminstaticword.Name') }}" name="event_name" />
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }} {{ __('adminstaticword.Subject') }}</label>
                    <input type="text" id="email_subject" class="form-control only-text" placeholder="write an {{ __('adminstaticword.Email') }} {{ __('adminstaticword.Subject') }}" name="email_subject" />
                  </div>
                </div>
                
                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.HTML') }} {{ __('adminstaticword.Email') }} {{ __('adminstaticword.text') }}  <span class="text-danger">*</span></label>
                    <textarea id="editor1" name="html_email_text" rows="2" class="form-control editor clear_txt" placeholder="" required></textarea>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Senders') }} {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
                    <input type="text" id="senders_name" class="form-control" placeholder="{{ __('adminstaticword.Senders') }} {{ __('adminstaticword.Name') }}" name="senders_name"/>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.From') }} {{ __('adminstaticword.Email') }} {{ __('adminstaticword.Address') }}<span class="text-danger">*</span></label>
                    <select class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                      <option value="">Select</option>
                     
                    </select>
                  </div>
                </div>               
              </div>

            </div>
            <div class="tab-pane fade" id="form-tabs-attachments" role="tabpane1">
              <div class="row g-3">
                <div class="col-12">
                        <div action="/upload" class="dropzone needsclick" id="dropzone-basic">                         
                        
                          <div class="dz-message needsclick">
                            Drop files here or click to upload                            
                          </div>
                          <div class="fallback">
                            <input name="file" type="file" />
                          </div>

                        </div>
                </div>
              </div>
            </div>
          </div>

          
            
        </div>
      </div>

      <h6 class="mt-3">{{ __('adminstaticword.Schedule') }}</h6>
      <div class="card">        
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          

          <div class="btn-group mb-4" role="group" aria-label="radio toggle button group">
            <input type="radio" class="btn-check" name="btnradio" id="dailyRadio" checked="">
            <label class="btn btn-primary waves-effect" for="dailyRadio">Later</label>
            <input type="radio" class="btn-check" name="btnradio" id="yearlyRadio">
            <label class="btn bg-label-primary waves-effect" for="yearlyRadio">Now</label>
          </div>

          <div class="col-md-6">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Date') }} &  {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
              <input type="text" id="event_name" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Event') }} {{ __('adminstaticword.Name') }}" name="event_name" />
            </div>
          </div>

        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
      </div>
    
  </div>
</div>

</form>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "",
    isStudent = "",
    requiredRole = "";
    

$(".filter_users_by").change(function () {
  var filter_users_by_type = $(this).val();
  if(filter_users_by_type != "")
  {
    var urlLike = "{{route('emailmanagement.specific_users')}}";
    $.ajax({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type:"GET",
              url: urlLike,
              async: true,
              data: {filter_users_by_type: filter_users_by_type},
              success:function(data){

                $('#specific_container_wrap').html(data);
                

                // $('#question_body').append(data);
                // $('#submit').attr('disabled',false);
                // $('#download_template').attr('disabled',false);
                // var table_lenth = $('#i').val();
                // table_lenth = parseInt(table_lenth)+2;
                // if($("#editor0").length>0) initCkeditor('editor0');
                // if($("#editor1").length>0) initCkeditor('editor1');



                $(".select2").select2();
                if(filter_users_by_type == 'course')
                {
                  repeater_fun_course();
                }
                else if(filter_users_by_type == 'account')
                {
                  repeater_fun_account();
                }
              },
              error: function(XMLHttpRequest, textStatus, errorThrown) {
                console.log(XMLHttpRequest);
              }
            });

  }
  else
  {
    $('#specific_container_wrap').html('');
  }
});


</script>




<script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.js")}}'></script>
<script src='{{asset(theme."assets/js/forms-file-upload.js")}}'></script>
<script src='{{asset(theme."assets/js/forms-selects.js")}}'></script>

<script src='{{asset(theme."assets/page/email-management.js")}}'></script>

<script src='{{asset(theme."assets/vendor/libs/jquery-repeater/jquery-repeater.js")}}'></script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>
@endsection