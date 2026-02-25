@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Notification</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('notification.sent')}}">Sent</a>
</li>
@endsection
@section('title', 'New Notification')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
@endsection
@section('body')
<style>
    .not-allowed {
    cursor: not-allowed;
}
</style>
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">New Notification</h4>
      </div>
  </div>
</div>  
<!-- Form Open -->
<form action="{{route('notification.create_notification')}}" id="notification-form" name="notification-form" method="post" enctype="multipart/form-data">
    @csrf
    <div class="col-md-12">
        <h6>Select User</h6>
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-3">
                @if(permissionCheck(['notification.notification_send_all_users','All Permission'])) 
                    <div class="form-check">
                        <input name="user_type" class="form-check-input" type="radio" value="a" id="all_users">
                        <label class="form-check-label" for="all_users"> All Users </label>
                    </div>
                @endif
                <div class="form-check">
                    <input name="user_type" class="form-check-input" type="radio" value="s" id="specific_user" checked>
                    <label class="form-check-label" for="specific_user"> Specific Users </label>
                </div>
            </div>
            <div class="card-body d-flex align-items-center gap-3 d-none" id="userCheckboxes">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="y" name="is_staff" id="chk_staff" checked>
                    <label class="form-check-label" for="chk_staff"> Staff </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="y" name="is_teacher" id="chk_teacher" checked>
                    <label class="form-check-label" for="chk_teacher"> Teacher </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="y" name="is_student" id="chk_student" checked>
                    <label class="form-check-label" for="chk_student"> Student </label>
                </div>
            </div>
            <div class="card-body d-flex align-items-center gap-3 pt-0 mt-0" id="usertypeDropdown">
                <div class="col-md-3">
                    <label class="form-label" for="userselectType">Filter Users By <span class="text-danger">*</span></label>
                    <select name="module" id="userselectType" class="form-select color-dropdown select2">
                        <option value="text-primary" selected>Select Type</option>
                        <option value="course">Course</option>
                        <option value="program">Program</option>
                        <option value="account">Account</option>
                        <option value="email">Email</option>
                    </select>
                </div>
            </div>
            <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="course_select">
                <div class="col-md-12 mb-3">
                    <ul class="list-group">
                    </ul>
                </div>
                <a href="#" target="" id="addnew_course" class="fw-medium">Add Course</a>
            </div>
            <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="program_select">
                <div class="col-md-12 mb-3">
                    <ul class="list-group">
                    </ul>
                </div>
                <a href="#" target="" id="addnew_program" class="fw-medium">Add Program</a>
            </div>
            <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="account_select">
                <div class="col-md-12 mb-3">
                    <ul class="list-group">
                    </ul>
                </div>
                <a href="#" target="" id="addnew_account" class="fw-medium">Add Account</a>
            </div> 
            <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="email_select">
                <div class="col-md-3">
                    <label class="form-label" for="role_id">Role</label>
                    <select name="role_id" id="role_id" class="form-select color-dropdown select2 filter_data" data-next-id="specific_role_user_email" data-next-url="{{route('ajax.getUserByRole')}}" data-id="role_id">
                        <option value="" selected>Select Role</option>
                        @if (isset($role) && !empty($role))
                            @foreach ($role as $key => $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach                        
                        @endif                       
                    </select>
                </div>
                <div class="mt-4 d-flex align-items-center gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_specific_role" name="is_specific_role">
                        <label class="form-check-label" for="is_specific_role"> Specific User </label>
                    </div>
                </div>
                <div class="col-md-12 mb-3 mt-4 d-none" id="specific_role_user">
                    <div>
                        <label class="form-label" for="specific_role_user_email">Email(s)</label>
                        <select name="specific_role_user_email[]" id="specific_role_user_email" class="form-select color-dropdown select2" multiple> 
                            @if ($user_mails)
                                @foreach ($user_mails as $mail)
                                    <option value="{{$mail}}">{{$mail}}</option>
                                @endforeach
                            @endif                            
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12 mt-4">
        <h6>Content</h6>
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input name="platform" class="form-check-input" type="radio" value="s" id="send_p" checked>
                            <label class="form-check-label" for="send_p"> Send on this platform </label>
                        </div>
                        <div class="form-check">
                            <input name="platform" class="form-check-input" type="radio" value="e" id="send_e">
                            <label class="form-check-label" for="send_e"> Send as an email </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="form-check nav-align-top mb-4">
                    <ul class="nav nav-tabs w-100" role="tablist">
                        <li class="nav-item">
                            <button
                                type="button"
                                class="nav-link active"
                                role="tab"
                                data-bs-toggle="tab"
                                data-bs-target="#navs-top-home"
                                aria-controls="navs-top-home"
                                aria-selected="true">
                                Details
                            </button>
                        </li>
                        <li class="nav-item">
                            <button
                                type="button"
                                class="nav-link"
                                role="tab"
                                data-bs-toggle="tab"
                                data-bs-target="#navs-top-profile"
                                aria-controls="navs-top-profile"
                                aria-selected="false">
                                Attachments (0)
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
                            <div class="form-group mb-3">
                                <label class="form-label" for="basic-default-subject">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="basic-default-subject" name="msg_title" placeholder="Subject" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-default-message">Message <span class="text-danger">*</span></label>
                                <textarea name="msg_body" class="form-control" id="basic-default-message" rows="10" placeholder="Message"></textarea>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="dropzone needsclick" id="dropzone-multi">
                                            <div class="dz-message needsclick">
                                                Drop files here or click to upload
                                                <span class="note needsclick">(You can only upload one file at once. Make a .zip file if you want to upload multiple files.)</span>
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
            </div>
        </div>
    </div>
    <div class="col-md-12 mt-4">
        <h6>Schedule</h6>
        <div class="card h-100">
            <div class="form-check pt-4">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="is_scheduled" value="l" id="later" checked="">
                    <label class="btn btn-outline-primary waves-effect" for="later">Later</label>

                    <input type="radio" class="btn-check" name="is_scheduled" value="n" id="now">
                    <label class="btn btn-outline-primary waves-effect" for="now">Now</label>
                </div>
            </div>
            <div class="form-group form-check mt-2 pb-4 pe-4 col-md-6">
                <label class="form-check-label" for="schedule_date_time"> Schedule Date & Time </label>
                <input class="form-control" type="datetime-local" name="send_date_time" id="schedule_date_time" required="required">
            </div>
        </div>
    </div>
    <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" id="publish-button" type="submit">
            Publish
        </button>
        <a href="{{route('notification.sent')}}" class="btn btn-outline-primary waves-effect cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
    </div>
</form>
<!-- Form -->
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
    var notificationUrl = "{{ route('notification.sent') }}";
    var courseFormUrl = "{{ route('notification.getCourseForm') }}";
    var programFormUrl = "{{ route('notification.getProgramForm') }}";
    var accountFormUrl = "{{ route('notification.getAccountForm') }}";
</script>
<script src='{{asset(theme."assets/page/create_notification_admin.js?v=".RELEASE_VERSION)}}'></script>
<script src='{{asset(theme."assets/page/notificationpanel.js?v=".RELEASE_VERSION)}}'></script>
<script src='{{asset(theme."assets/js/forms-tagify.js")}}'></script>
<script>
  // Get today's date and time
  const today = new Date();
  // Format the date and time to match the input's expected format (YYYY-MM-DDTHH:MM)
  const formattedDate = today.toISOString().slice(0, 16);
  // Set the min attribute to the formatted date
  document.getElementById('schedule_date_time').setAttribute('min', formattedDate);
</script>
@endsection