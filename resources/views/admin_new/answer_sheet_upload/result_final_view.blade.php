@section('title', 'Exam Result View')
@include('theme.head')

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/css/rtl/theme-default.css') }}" />

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/bs-stepper/bs-stepper.min.css') }}" />
<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/dropzone/dropzone.min.css') }}" />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />

<style>
  .body{
    font-family: sans-serif;
  }

  .accordion-button {
    color: rgb(1, 1, 1);
    background-color: white;
    font-size: 19px;
    padding-bottom: 1.16488px;
    padding-left: 6.16324px;
    padding-right: 6.16324px;
    padding-top: 1.16488px;
    border-bottom-color: rgb(0, 0, 0);
    border-bottom-left-radius: 0.563113px;
    border-bottom-right-radius: 0.563113px;
    font-weight: 401.25;
    border-bottom-width: 0px;
    border-left-color: rgb(0, 0, 0);
    border-left-width: 0px;
    border-right-color: rgb(0, 0, 0);
    border-right-width: 0px;
    border-top-color: rgb(0, 0, 0);
    border-top-left-radius: 0.563113px;
    border-top-right-radius: 0.563113px;
    border-top-width: 0px;
  }

  .accordion-button:not(.collapsed) {
    background-color: white;
    font-weight: 100;
    font-size:19px;
  }

  .accordion-item {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 0.125rem 0.25rem rgba(165, 163, 174, 0.3);
  }

  .accordion-body {
    background-color: #fff;
  }

  .table thead th {
    background-color: white;
    font-weight: 100;
    font-size:12px;
  }

  .accordion-toggle-icon {
    display: inline-block;
    transition: transform 0.3s ease;
    font-size: 1.2rem;
  }

  /* Rotate › to point down when expanded */
  .accordion-button[aria-expanded="true"] .accordion-toggle-icon {
    transform: rotate(90deg);  /* › → down */
  }

  /* Keep › default when collapsed */
  .accordion-button[aria-expanded="false"] .accordion-toggle-icon {
    transform: rotate(0deg); /* › → right */
  }

  .btn-instruction:hover,
  .btn-instruction:focus,
  .btn-instruction:active {
    background-color: none !important;
  }

  .btn-instruction i {
    pointer-events: none;
  }

</style>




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
      <span>Exam Details</span>
      <span class="text-muted" style="font-size: 14px;">{{ now()->format('h:i A') }}</span>
    </div>
    <hr>
    <div class="row justify-content-center">
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Student Name</div>
        <div class="fw-semibold">{{$exam_and_userdetails->full_name}}</div>      
      </div>
      
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Exam</div>
        <div class="fw-semibold">{{$exam_and_userdetails->exam_name}}</div> 
      </div>
      
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Subjects</div>
        <div class="fw-semibold">{{$exam_and_userdetails->title}}</div>    
      </div>

      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Start Time</div>
        <div class="fw-semibold">{{ \Carbon\Carbon::parse($exam_and_userdetails->start_time)->format('d-m-Y h:i A') }}</div>  
      </div>
      
      <div class="col-md-2 mb-4">
        <div class="text-muted small">Duration</div>
        <div class="fw-semibold">
          @php
            echo !empty($exam_and_userdetails->duration) ? (int)$exam_and_userdetails->duration.' Mins' : '--';
          @endphp
        </div>    
      </div>

      {{-- <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Invigilator</div>
        <img src="{{ asset('images/default/user.jpg') }}" alt="Anita Singh" class="rounded-circle" width="24" height="24">
        <span class="fw-semibold">Anita Singh</span>
      </div> --}}
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
      <div class="alert alert-danger">
          {{ session('error') }}
      </div>
  @endif

  <div class="card-body border rounded mx-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="text-muted fw-semibold">Uploaded Answer sheet</div>
      </div>
      
    </div>

    <div id="accordionPayment" class="accordion">
      @if(isset($examination_group))
        @foreach($examination_group as $key => $examination_group_val)
        @php
          $key++;
          $groupId = $examination_group_val->examination_configuration_details_id;
        @endphp
          <div class="card accordion-item border rounded mb-3 shadow-sm">
            <h2 class="accordion-header mb-0" id="heading-{{ $groupId }}">
              <button
                class="accordion-button collapsed accordion-button d-flex justify-content-between align-items-center w-100 p-3"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#accordionPayment-{{$groupId}}"
                aria-expanded="false"
                aria-controls="accordionPayment-{{$groupId}}">
                <span class="fw-semibold">{{ $examination_group_val->group_name }}</span>
                <span class="accordion-toggle-icon ms-auto">&#8250;</span>
              </button>
            </h2>

            <div id="accordionPayment-{{$groupId}}" class="accordion-collapse collapse @if($key == 1) show @endif" aria-labelledby="heading-{{ $groupId }}" data-bs-parent="#accordionPayment">
              <div class="accordion-body px-4">
                
                <input type="hidden" value="1" id="i_{{ $groupId }}">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dynamic_table_{{ $groupId }}">
                    <thead class="table-light">
                      <tr class="text-center">
                        <th width="150">SL NO</th>
                        <th>UPLOADED DOCUMENT</th>
                        {{-- <th>ACTION</th> --}}
                      </tr>
                    </thead>
                    <tbody>
                    @if(isset($section_set[$examination_group_val->examination_configuration_details_id]))
                      @foreach($section_set[$examination_group_val->examination_configuration_details_id] as $id => $sec_val)
                      <tr>
                        <td class="text-center">
                          {{$sec_val->document_order}}
                        </td>
                        <td>
                          <div class="d-flex justify-content-between input-group file-upload-wrapper text-center">
                            
                            @if($sec_val->document_name !='' && App\Helpers\ImageHelper::file_exists_check('\student_exam_answer_sheet_individual_upload/'.$sec_val->document_name))
                              <img src="{{AWS_PATH_SHOW}}/\student_exam_answer_sheet_individual_upload/{{$sec_val->document_name}}" alt="Full Logo" class="img-fluid w-25 mx-auto">
                            @endif
                          </div>
                        </td>
                      </tr>
                      @endforeach
                    @endif
                    </tbody>
                  </table>
                  

                

                      

                      

                </div>
              </div>
            </div>
          </div>

        @endforeach
      @endif
    </div>

    
  </div>
</section>
<div class="d-flex justify-content-end mt-2 mb-2 me-4">
  <a href="{{route('answer_sheet.answersheet_view',$assign_exam_student_id)}}" class="btn btn-label-primary waves-effect  py-2 mb-0 h-100">Cancel</a>

  <form id="formAuthentication" class="mb-3" action="{{ route('answer_sheet.answersheet_final_submit') }}" enctype="multipart/form-data" method="POST">
  @csrf
  <input type="hidden" name="assign_exam_student_id" value="{{$assign_exam_student_id}}">
  <button class="btn btn-primary mx-4 py-2 mb-4" type="submit">Confirm & Submit</button>
  </form>
</div>


<script>
  var getResultViewRow = "{{ route('answer_sheet.answersheetGetResultViewRow') }}";
</script>
<script src='{{asset(theme."assets/page/result_view.js")}}'></script>
<script src="{{ asset(theme . 'assets/vendor/js/bootstrap.js') }}"></script>
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>


   

@include('theme.bottom')
