@section('title', 'Exam Result View')
@include('theme.head')

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/css/rtl/theme-default.css') }}" />

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/bs-stepper/bs-stepper.min.css') }}" />
<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/dropzone/dropzone.min.css') }}" />




<form id="formAuthentication" class="mb-3" action="{{ route('answer_sheet.answersheet_view',$assign_exam_student_id) }}" enctype="multipart/form-data" method="POST">
  @csrf
<section class="exam-instruction pb-3" id="exam_instruction">
  <div class="bg-white">
    <div class="card">
      <div class="card-header bg-white border-0 mb-3">
        <div class="row">
          <div class="col-md-3">
            <div class="logo">
              @php
              $setting = App\Setting::first();
              @endphp
              <img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body border rounded mx-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="text-muted">Exam Details</span>
      <span class="text-muted" style="font-size: 14px;">{{ now()->format('h:i A') }}</span>
    </div>
    <hr>
    <div class="row text-center">
      <div class="col">
        <div class="text-muted small">Student Name</div>
        <div class="fw-semibold">Ankit Yadav</div>
      </div>
      <div class="col">
        <div class="text-muted small">Exam</div>
        <div class="fw-semibold">Unit Test 4</div>
      </div>
      <div class="col">
        <div class="text-muted small">Subjects</div>
        <div class="fw-semibold">English</div>
      </div>
      <div class="col">
        <div class="text-muted small">Start Time</div>
        <div class="fw-semibold">02:00PM</div>
      </div>
      <div class="col">
        <div class="text-muted small">Duration</div>
        <div class="fw-semibold">2 hrs</div>
      </div>
      <div class="col">
        <div class="text-muted small">Invigilator</div>
        <div class="d-flex justify-content-center align-items-center gap-2">
          <img src="{{ asset('images/default/user.jpg') }}" alt="Anita Singh" class="rounded-circle" width="24" height="24">
          <span class="fw-semibold">Anita Singh</span>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body border rounded mx-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="text-muted fw-semibold">Upload Answer sheet</div>
        <small class="text-muted">Time Left to Upload Answer sheet</small>
      </div>
      <div class="text-muted" style="font-size: 14px;">
        <i class="fa fa-clock me-1"></i> 05:00:00
      </div>
    </div>



    <div id="accordionPayment" class="accordion">
                        <div class="card accordion-item">
                          <h2 class="accordion-header">
                            <button
                              class="accordion-button"
                              type="button"
                              data-bs-toggle="collapse"
                              aria-expanded="true"
                              data-bs-target="#accordionPayment-1"
                              aria-controls="accordionPayment-1">
                              When is payment taken for my order?
                            </button>
                          </h2>

                          <div id="accordionPayment-1" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                              Payment is taken during the checkout process when you pay for your order. The order number
                              that appears on the confirmation screen indicates payment has been successfully processed.
                            </div>
                          </div>
                        </div>

                      </div>

    <div class="card border rounded mt-3">
      <div class="card-header bg-white font-weight-light d-flex justify-content-between align-items-center">
        <div class="fw-semibold">Section A</div>
        <div class="d-flex gap-2">
          <a class="btn btn-question-action-2 btn-primary mx-2" id="add_qua">
            <i class="fa fa-plus"></i> Add More
          </a>
          <a class="btn btn-question-action-2 btn-danger" id="rem_qua" disabled>
            <i class="fa fa-trash"></i> Remove
          </a>
        </div>
      </div>

      <div class="card-body">
        <input type="hidden" value="1" id="i">
        <table class="table border" id="dynamic_table">
          <thead class="table-light ">
            <tr>
              <th class="font-weight-light border">Sl No</th>
              <th class="font-weight-light border">Upload Document</th>
              <th class="font-weight-light border">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="border">1</td>
              <td class="border">
                <div class="dropzone needsclick" id="dropzone-multi-1">
                  <div class="dz-message needsclick text-black">Drop files here or click to upload
                    <span class="note needsclick">Max upload range 5 files</span>
                  </div>
                  <div class="fallback">
                    <input name="file[]" id="image-1" type="file"/>
                  </div>
                </div> 
              </td>
              <td class="align-content-center border text-center">
                <button type="button" class="btn btn-primary btn-sm"> <i class="fa fa-eye"></i> View</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<div class="d-flex justify-content-end mt-2 mb-2 me-4">
  <button class="btn btn-primary mx-4 py-2 mb-4" type="submit">Confirm & Submit</button>
</div>
</form>
@include('theme.scripts')
<script>
  var getResultViewRow = "{{ route('answer_sheet.answersheetGetResultViewRow') }}";
</script>
<script src='{{asset(theme."assets/page/result_view.js?v=".RELEASE_VERSION)}}'></script>
<script src="{{ asset(theme . 'assets/vendor/libs/bs-stepper/bs-stepper.min.js') }}"></script>
<script src="{{ asset(theme . 'assets/vendor/libs/dropzone/dropzone.min.js') }}"></script>
<script src="{{ asset(theme . 'assets/vendor/js/bootstrap.js') }}"></script>

   

@include('theme.bottom')
