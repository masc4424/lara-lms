@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
</li>
@endsection
@section('title',  'Generate')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body') 
<div class="d-flex justify-content-between"> 
  <div class="d-flex gap-2">
    <a href="{{ route('grading-certificate.certificates.program_certificate') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>
    <h5>Transcripts</h5>
  </div>
  <div class="d-flex gap-3">
    <select id="" name="selectedSection" class="form-select select2">
      <option value="Guy Hawkins">Guy Hawkins</option>   
    </select>
    <a href="" class="btn btn-primary w-100"><i class="ti ti-printer"></i> Print</a>
  </div>
</div>

<div class="d-flex gap-2 mx-4">
  <p>Jan 2024 - July 2025 (Odd Term) &bull; B.Tech in Civil Engineering 2025-2029</p>
</div>
<div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">
      No transcript available for Guy Hawkins    
    </h5>
    <div class="text-center mb-1 mt-2">      
        <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
    </div>
</div> 

<div class="d-flex align-items-center mt-3 mb-3">
  <img src="{{asset('images/default/user.png')}}" class="rounded-circle me-2" width="32" height="32">
  <span>Guy Hawkins</span>
</div>

<div class="accordion" id="accordionExample1">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo1">
      <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#accordionTwo1"
        aria-expanded="true"
        aria-controls="accordionTwo">
        Semester 1
      </button>
    </h2>
    <div
      id="accordionTwo1"
      class="accordion-collapse collapse"
      aria-labelledby="headingTwo1"
      data-bs-parent="#accordionExample1">
      <div class="accordion-body">
        <div class="card-datatable table-responsive">
          <table class="datatables-basic border table display nowrap">
            <thead>
                <tr>
                    <th>COURSE</th>
                    <th>TYPE</th>
                    <th>CREDIT</th>
                    <th>MARKS</th>
                    <th>GRADE</th>
                </tr>
            </thead>
            <tbody>
              <tr>
                <td class="d-flex align-items-center">
                  <div>
                    <div>Media & Communication 2025-2029</div>
                    <small class="text-muted">AU92393</small>
                  </div>
                </td>
                <td>Core</td>
                <td>6</td>
                <td>92</td>
                <td>O</td>
              </tr>
              <tr>
                <td class="d-flex align-items-center">
                  <div>
                    <div>Media & Communication 2025-2029</div>
                    <small class="text-muted">AU92393</small>
                  </div>
                </td>
                <td>Core</td>
                <td>6</td>
                <td>92</td>
                <td>O</td>
              </tr>
              <tr>
                <td class="d-flex align-items-center">
                  <div>
                    <div>Media & Communication 2025-2029</div>
                    <small class="text-muted">AU92393</small>
                  </div>
                </td>
                <td>Core</td>
                <td>6</td>
                <td>92</td>
                <td>O</td>
              </tr>
              <tr>
                <td class="d-flex align-items-center">
                  <div>
                    <div>Media & Communication 2025-2029</div>
                    <small class="text-muted">AU92393</small>
                  </div>
                </td>
                <td>Elective</td>
                <td>6</td>
                <td>92</td>
                <td>O</td>
              </tr>
              <tr>
                <td><b>Semester Total</b></td>
                <td></td>
                <td>32</td>
                <td>368</td>
                <td>O</td>
              </tr>
              <tr>
                <td><b>Cumulative Total</b></td>
                <td></td>
                <td>32</td>
                <td>368</td>
                <td>O</td>
              </tr>
            </tbody>
          </table>
        
        </div>  
      </div>
    </div>
  </div>
</div>

<div class="accordion mt-2" id="accordionExample2">
    <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo2">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo2"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Semester 3
          </button>
        </h2>
        <div
          id="accordionTwo2"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo2"
          data-bs-parent="#accordionExample2">
          <div class="accordion-body">
            <div class="card-datatable table-responsive">
              <table class="datatables-basic border table display nowrap">
                <thead>
                    <tr>
                        <th>COURSE</th>
                        <th>TYPE</th>
                        <th>CREDIT</th>
                        <th>MARKS</th>
                        <th>GRADE</th>
                    </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Elective</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td><b>Semester Total</b></td>
                    <td></td>
                    <td>32</td>
                    <td>368</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td><b>Cumulative Total</b></td>
                    <td></td>
                    <td>32</td>
                    <td>368</td>
                    <td>O</td>
                  </tr>
                </tbody>
              </table>
            
            </div>
          </div>
        </div>
      </div>
</div>

<div class="accordion mt-2" id="accordionExample3">
    <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo3">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo3"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Semester 5
          </button>
        </h2>
        <div
          id="accordionTwo3"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo3"
          data-bs-parent="#accordionExample3">
          <div class="accordion-body">
            <div class="card-datatable table-responsive">
              <table class="datatables-basic border table display nowrap">
                <thead>
                    <tr>
                        <th>COURSE</th>
                        <th>TYPE</th>
                        <th>CREDIT</th>
                        <th>MARKS</th>
                        <th>GRADE</th>
                    </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Core</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td class="d-flex align-items-center">
                      <div>
                        <div>Media & Communication 2025-2029</div>
                        <small class="text-muted">AU92393</small>
                      </div>
                    </td>
                    <td>Elective</td>
                    <td>6</td>
                    <td>92</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td><b>Semester Total</b></td>
                    <td></td>
                    <td>32</td>
                    <td>368</td>
                    <td>O</td>
                  </tr>
                  <tr>
                    <td><b>Cumulative Total</b></td>
                    <td></td>
                    <td>32</td>
                    <td>368</td>
                    <td>O</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/transcript.js?v=".RELEASE_VERSION)}}'></script>
@endsection