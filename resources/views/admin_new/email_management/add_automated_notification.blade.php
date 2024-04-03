@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('emailmanagement.list_automated_notification') }}">Email Management</a> 
</li>

@endsection
@section('title', $title)
@section('body')

@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.css")}}' />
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
<form class="g-3" method="post" enctype="multipart/form-data">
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
                  <input class="form-check-input" type="radio" name="class_mode" id="offline" value="off" >
                  <label class="form-check-label" for="offline">All Users</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="class_mode" id="online" value="on" >
                  <label class="form-check-label" for="online">Specific </label>
                </div>
              </div>
            </div>
        </div>
        <div class="row">
          <div class="col-md-5">
              <div class="form-group mb-4">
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
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Event') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" data-allow-clear="true" data-placeholder="Select">
                      <option value="">Select</option>
                     
                    </select>
                  </div>
                </div>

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
                        <div  action="/upload" class="dropzone needsclick" id="dropzone-basic">                         
                        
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
    if($("#editor1").length>0) initCkeditor('editor1');
</script>
<script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.js")}}'></script>
<script src='{{asset(theme."assets/js/forms-file-upload.js")}}'></script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>
@endsection