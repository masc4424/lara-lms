@extends(view_admin.'/layouts.master')
@section('title', 'Marksheet')
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">

      <div>
      <h6 class="card-header"><i class="ti ti-arrow-left me-1"></i>View Marksheet</h6>

      <span class="fs-tiny">Jan 2024 - July 2025 (Odd Term)</span>
            <i class="ti ti-circle-filled fs-tiny ms-1 mt-1"></i>
            <span class="ms-1 fs-tiny">B.Tech in Civil Engineering 2025-2029</span>
              <i class="ti ti-circle-filled fs-tiny ms-1 mt-1"></i>
            <span class="ms-1 fs-tiny">All Semesters</span>
    </div>



      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

        <div>
          <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url=""  data-allow-clear="true">
          <option value="">Kabir Sahani</option>        
          </select>
        </div>


                  <a href="#" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Print</a>
                  
                
      </div>
    </div>
  </div>
</div>


<div class="row">                
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0 mt-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <img class="img-fluid rounded my-3" src="../../images/logo/Login_screen_background_image_1.png" height="110" width="110" alt="User avatar">
            <div class="customer-info text-center">
              <h4 class="mb-1">Kabir Sahani</h4>
              <small>AU102938</small><i class="ti ti-circle-filled fs-tiny ms-1 mt-0"></i>
              <a href="#">O</a>
              <button type="button" class="btn btn-label-success waves-effect btn-sm">Pass</button>
            </div>
          </div>
        </div>


        <div class="flex-wrap my-4">
          <div class="d-flex align-items-center gap-2 mb-">
            <div class="">
              <div class="avatar-initial rounded">
                <i class="ti ti-stack-2 ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>B.Tech in Civil Engineering 2025-2029</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="">
              <div class="avatar-initial rounded">
              <i class="ti ti-briefcase ti-md fs-4 p-1 text-primary"></i>
              </div>
            </div>
            <div class="gap-0 d-flex flex-column user-profile-details">
              <small>Semester I</small>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-center">
          <span>PERFORMANCE</span>
        </div>


        <div class="d-flex justify-content-around flex-wrap my-4">
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              SGPA
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">9.8</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              CGPA
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">9.8</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="avatar1">
              Score
            </div>
            <div class="gap-0 d-flex flex-column">
              <span class="badge bg-label-primary">97%</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 mt-4">
    <div class="card">
    <table class="datatables-ajax table table-bordered">
          <thead>
            <tr>
              <th>Course</th>
              <th>type</th>
              <th>credit</th>
              <th>marks</th>
              <th>grade</th>
            </tr>
          </thead>
          
          <tbody>
              <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
            <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center customer-name">
                    <div class="d-flex flex-column">
                        <span class="fw-medium">Media & Communication 2025-2029</span>
                      <small class="text-muted text-nowrap">AU92393</small></div></div>
                </td>
              <td>Core</td>
              <td>
                6
              </td>
              <td>
                92
              </td>
              <td>
                0
              </td>
            </tr>
          
            </tbody>
          </table>
    </div>

  </div>
</div>






@endsection
@section('scripts')
<script>
  var columns = [0,1];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/report_course_students.js?v=".time())}}'></script>
@endsection