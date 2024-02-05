@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
@section('body')

<style>
  .dashboard-hide
  {
    display: none;
  }
  .progress {
    --bs-progress-height: 0.25rem;
  }
  .logistics-fleet-sidebar-body {
    height: calc(100vh - 15.5rem);
    overflow-y: scroll;
}
</style>

<div class="line">
  <a href=""><i class="ti ti-chevron-left"></i> Back</a>
</div>
<div class="row invoice-preview mt-3">
  <div class="col-8 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2 gap-1">
          <div class="me-1">
            <h5 class="mb-1">Are you enjoying the course ?</h5>
            <!-- <p class="mb-1">Prof. <span class="fw-medium"> Devonne Wallbridge </span></p> -->
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-label-warning">Hide Votes</span>
            <!-- <i class="ti ti-share ti-sm mx-4"></i>
            <i class="ti ti-bookmarks ti-sm"></i> -->
          </div>
        </div>

          <div class="w-100">            

            <div id="accordionIcon" class="accordion mt-3 accordion-without-arrow">
              <div class="accordion-item active">
                <a type="button" class="accordion-button collapsed pl-0 pr-0" data-bs-toggle="collapse" data-bs-target="#accordionIcon-1" aria-controls="accordionIcon-1" aria-expanded="false">
                  
                  <div class="plan-statistics w-100">
                    <div class="d-flex justify-content-between">
                      <h6 class="mb-2">Yes</h6>
                      <h6 class="mb-2">
                        
                              <div class="d-flex align-items-center">                                
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Kaith D'souza" data-bs-original-title="Kaith D'souza">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="John Doe" data-bs-original-title="John Doe">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Alan Walker" data-bs-original-title="Alan Walker">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar">
                                  </li>
                                  <li class="avatar avatar-sm">
                                    <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="14 more">+36</span>
                                  </li>
                                </ul>
                              </div>


                      </h6>
                    </div>
                    <div class="progress">
                      <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>              
                  </div>

                </a>

                <div id="accordionIcon-1" class="accordion-collapse collapse show" data-bs-parent="#accordionIcon" style="">
                  <div class="card-body accordion-body custom-option pl-0 pr-0" id="app-logistics-fleet-sidebar">
                    <div class="card-body logistics-fleet-sidebar-body pt-0 pb-0">
                      <table class="list-unstyled chat-contact-list mb-0 w-100">
                        <body>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Jacob Jones</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Krystal Norton</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                        </body>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <a type="button" class="accordion-button collapsed  pl-0 pr-0" data-bs-toggle="collapse" data-bs-target="#accordionIcon-2" aria-controls="accordionIcon-2" aria-expanded="false">
                  
                  <div class="plan-statistics w-100">
                    <div class="d-flex justify-content-between">
                      <h6 class="mb-2">No</h6>
                      <h6 class="mb-2">
                        
                             <div class="d-flex align-items-center">                                
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Kaith D'souza" data-bs-original-title="Kaith D'souza">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="John Doe" data-bs-original-title="John Doe">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Alan Walker" data-bs-original-title="Alan Walker">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar">
                                  </li>
                                  <li class="avatar avatar-sm">
                                    <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="14 more">+36</span>
                                  </li>
                                </ul>
                              </div>


                      </h6>
                    </div>
                    <div class="progress">
                      <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>              
                  </div>

                </a>
                <div id="accordionIcon-2" class="accordion-collapse collapse" data-bs-parent="#accordionIcon" style="">
                  <div class="accordion-body custom-option pl-0 pr-0">
                    <div class="card-body pt-0 pb-0">
                      <table class="list-unstyled chat-contact-list mb-0 w-100">
                        <body>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Jacob Jones</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Krystal Norton</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                        </body>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <a type="button" class="accordion-button collapsed  pl-0 pr-0" data-bs-toggle="collapse" data-bs-target="#accordionIcon-3" aria-controls="accordionIcon-3" aria-expanded="false">
                  
                  <div class="plan-statistics w-100">
                    <div class="d-flex justify-content-between">
                      <h6 class="mb-2">Maybe</h6>
                      <h6 class="mb-2">
                        
                              <div class="d-flex align-items-center">                                
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Kaith D'souza" data-bs-original-title="Kaith D'souza">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="John Doe" data-bs-original-title="John Doe">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar">
                                  </li>
                                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-sm pull-up" aria-label="Alan Walker" data-bs-original-title="Alan Walker">
                                    <img class="rounded-circle" src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar">
                                  </li>
                                  <li class="avatar avatar-sm">
                                    <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="14 more">+36</span>
                                  </li>
                                </ul>
                              </div>


                      </h6>
                    </div>
                    <div class="progress">
                      <div class="progress-bar w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>              
                  </div>

                </a>
                <div id="accordionIcon-3" class="accordion-collapse collapse" data-bs-parent="#accordionIcon" style="">
                  <div class="accordion-body custom-option pl-0 pr-0">
                    <div class="card-body pt-0 pb-0">
                      <table class="list-unstyled chat-contact-list mb-0 w-100">
                        <body>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701422597.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Jacob Jones</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1701674596.jpg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Krystal Norton</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <a class="d-flex align-items-center pb-2 pt-1">
                                <div class="flex-shrink-0 avatar ">
                                  <img src="http://127.0.0.1:8000/lms_media/profile_img/1706076301.jpeg" alt="Avatar" class="rounded-circle">
                                </div>
                                <div class="chat-contact-info flex-grow-1 ms-2">
                                  <h6 class="chat-contact-name text-truncate m-0">Bessie Cooper</h6>
                                  <p class="chat-contact-status text-muted text-truncate mb-0">Yesterday, 1:08 PM</p>
                                </div>
                              </a>
                            </td>
                          </tr>
                        </body>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>


          </div>
          
      </div>
    </div>

    <div class="col-12 d-flex justify-content-between mt-4">
      <button class="btn btn-outline-primary badge bg-label-primary mt-3 btn_add_option waves-effect" disabled="">
        <i class="ti ti-chevron-left me-sm-1 me-0"></i>
        <span class="align-middle d-sm-inline-block d-none">Previous Item</span>
      </button>
      <button class="btn btn-outline-primary badge bg-label-primary mt-3 btn_add_option waves-effect">
        <span class="align-middle d-sm-inline-block d-none me-sm-1">Next Item</span>
        <i class="ti ti-chevron-right"></i>
      </button>
    </div>

  </div>
  <div class="col-4">
    <div class="card mb-4">
      <h5 class="card-header">Course Content</h5>
      <div class="card-body">
        <div id="jstree-basic">
          structure_hierarchy
        </div>
      </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/vendor/js/app-logistics-fleet.js")}}'></script>
@endsection
