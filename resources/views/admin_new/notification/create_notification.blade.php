@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Notification</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('notification.sent')}}">Sent</a>
</li>
@endsection
@section('title', 'New Notification')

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

<div class="col-md-12">
    <h6>Select User</h6>
    <div class="card h-100">
        <div class="card-header d-flex align-items-center gap-3">
            <div class="form-check">
                <input name="default-radio-1" class="form-check-input" type="radio" value="" id="all_users" checked>
                <label class="form-check-label" for="all_users"> All Users </label>
            </div>
            <div class="form-check">
                <input name="default-radio-1" class="form-check-input" type="radio" value="" id="specific_user">
                <label class="form-check-label" for="specific_user"> Specific Users </label>
            </div>
        </div>
        <div class="card-body d-flex align-items-center gap-3" id="userCheckboxes">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="chk_staff" checked>
                <label class="form-check-label" for="chk_staff"> Staff </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="chk_teacher">
                <label class="form-check-label" for="chk_teacher"> Teacher </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="chk_student">
                <label class="form-check-label" for="chk_student"> Student </label>
            </div>
        </div>
        <div class="card-body d-flex align-items-center gap-3 d-none pt-0 mt-0" id="usertypeDropdown">
            <div class="col-md-3">
                <label class="form-label" for="userselectType">Filter Users By</label>
                <select id="userselectType" class="form-select color-dropdown select2">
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
                    <li class="list-group-item d-flex justify-content-between flex-column">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label for="emailBackdrop" class="form-label">Term<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="course_term" name="course_term" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
                                        <option value="">Select a term</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="dobBackdrop" class="form-label">Course <span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="course_select_id" name="course_select_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                                        <option value="">Select a Course</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="select2course" class="form-label">Section(s)</label>
                                <div class="select2-secondary">
                                    <select id="select2Course" class="select2 form-select" multiple disabled>
                                        <option value="all" selected>All</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <a href="#" target="" class="fw-medium">Add Course</a>
        </div>
        <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="program_select">
            <div class="col-md-12 mb-3">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between flex-column">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label for="emailBackdrop" class="form-label">Term<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="program_term_id" name="program_term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
                                        <option value="">Select a term</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="dobBackdrop" class="form-label">Program <span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="program_select_id" name="program_select_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                                        <option value="">Select a Program</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="select2Program" class="form-label">Semister(s)</label>
                                <div class="select2-secondary">
                                    <select id="select2Program" class="select2 form-select" multiple disabled>
                                        <option value="all" selected>All</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <a href="#" target="" class="fw-medium">Add Program</a>
        </div>
        <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="account_select">
            <div class="col-md-12 mb-3">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between flex-column">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label for="emailBackdrop" class="form-label">Account<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="account_select_id" name="account_select_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Account">
                                        <option value="">Account</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chk_acc_staff" checked>
                                <label class="form-check-label" for="chk_staff"> Staff </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chk_acc_teacher" checked>
                                <label class="form-check-label" for="chk_teacher"> Teacher </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chk_acc_student" checked>
                                <label class="form-check-label" for="chk_student"> Student </label>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <a href="#" target="" class="fw-medium">Add Account</a>
        </div>
        <div class="card-body align-items-center gap-3 d-none pt-0 mt-0" id="email_select">
            <div class="col-md-12 mb-3">
                <div>
                    <label for="multiemailtextarea" class="form-label">Email</label>
                    <input id="TagifyBasic" class="form-control" name="TagifyBasic" value="" />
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
                        <input name="send_option" class="form-check-input" type="radio" value="platform" id="send_p" checked>
                        <label class="form-check-label" for="send_p"> Send on this platform </label>
                    </div>
                    <div class="form-check">
                        <input name="send_option" class="form-check-input" type="radio" value="email" id="send_e">
                        <label class="form-check-label" for="send_e"> Send as an email </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-none" id="typeDropdown">
                <label class="form-label" for="selectType">From Email Address</label>
                <select id="selectType" class="form-select color-dropdown select2">
                    <option value="text-primary" selected="">Select Email</option>
                    <option value="text-secondary">no-reply-@adamastech.in</option>
                </select>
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
                        <form id="notification-form" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="basic-default-subject">Subject</label>
                                <input type="text" class="form-control" id="basic-default-subject" name="subject" placeholder="Subject" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-default-message">Message</label>
                                <textarea name="message" class="form-control" id="basic-default-message" rows="10" placeholder="Message"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <form action="/upload" class="dropzone needsclick" id="dropzone-multi">
                                        @csrf   
                                        <div class="dz-message needsclick">
                                        Drop files here or click to upload
                                            <span class="note needsclick">(This is just a demo dropzone. Selected files are<span class="fw-medium">not</span> actually uploaded.)</span>
                                        </div>
                                        <div class="fallback">
                                            <input name="file" type="file" />
                                        </div>
                                    </form>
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
            <input type="radio" class="btn-check" name="btnradio" id="later" checked="">
            <label class="btn btn-outline-primary waves-effect" for="later">Later</label>

            <input type="radio" class="btn-check" name="btnradio" id="now">
            <label class="btn btn-outline-primary waves-effect" for="now">Now</label>
        </div>
        </div>
        <div class="form-check mt-2 pb-4 pe-4">
            <label class="form-check-label" for="schedule_date_time"> Schedule Date & Time </label>
            <input class="form-control" type="datetime-local" value="2021-06-18T12:30:00" id="schedule_date_time">
        </div>
    </div>
</div>

<div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" id="publish-button" type="submit">
        Publish
    </button>

    <a href="#" class="btn btn-outline-primary waves-effect cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
</div>


@endsection
@section('scripts')
<script>
    var notificationUrl = "{{ route('notification.send') }}";
</script>
<script src='{{asset(theme."assets/page/notificationpanel.js")}}'></script>
<script src='{{asset(theme."assets/js/forms-file-upload.js")}}'></script>
<script src='{{asset(theme."assets/js/forms-tagify.js")}}'></script>
@endsection