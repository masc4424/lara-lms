
<div class="row g-2 mb-2 m-0"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <div class="accordion-body">
        <div class="row">
          <div class="col-12">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
              <div class="col-md-6">
                <select id="marking_scheme" name="marking_scheme" data-id="{{$row->id}}" data-action="{{route("ajax.getMarkingSchemeByAjax")}}" class="form-select select2" data-allow-clear="true" data-placeholder="Select Marking Scheme" style="width:100%">
                  <option value="">Select Marking Scheme</option>
                  <option value="1">Scheme I</option>
                  <option value="3">Scheme II</option>
                  <option value="3">Scheme III</option>
                </select>
              </div>
              <button class="btn btn-primary waves-effect waves-light">
                Save
              </button>
            </div>
          </div>
        </div> 


        <div class="c_m_s">

          <!-- Delete -->
          <p style="font-size: 11px;">ASSESSMENT TYPES</p>
          <div class="d-flex gap-1 fs-tiny">
            <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
            <i class="tf-icons ti ti-clock fs-6"></i> Quiz
            <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
          </div>
          <div class="d-flex gap-3">
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-clipboard-list"></i>  Mid-Term Examination
                <button class="btn btn-sm btn-label-success mx-2">30%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
                <div class="d-flex mx-4"><a href="{{route('exam_setup')}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-clock"></i> Quizzes
                <button class="btn btn-sm btn-label-success mx-2">15%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
                <div class="d-flex mx-4"><a href="{{route('course.quizzes', $row->id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-writing-sign"></i> Assignments
                <button class="btn btn-sm btn-label-success mx-2">30%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
                <div class="d-flex mx-4"><a href="{{route('course.assignment', $row->id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
              </div>
            </div>
          </div>
          <div class="d-flex gap-1 fs-tiny mt-2">
            <i class="tf-icons ti ti-settings fs-6"></i> Custom
          </div>
          <div class="d-flex gap-3">
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-settings"></i>  Homework
                <button class="btn btn-sm btn-label-success mx-2">15%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-settings"></i> Class Behaviour
                <button class="btn btn-sm btn-label-success mx-2">10%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
          </div>
        <!-- Delete -->

        </div>

      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="tf-icons ti ti-clipboard-list"></i> Mid-Term Examination</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <p class="fs-tiny">DESCRIPTION</p>
    <p><i class="tf-icons ti ti-info-circle"></i> The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
    <p><i class="tf-icons ti ti-bulb"></i> If the student has scored 90 & 56 out of 100 & 60 respectively in the examinations, then 30% of 90+56 which is 43.8 will be the score considered for generating gradebook & marksheet.</p>
    <div class="d-flex justify-content-center">
      <button type="button" class="btn btn-primary mb-2 d-grid waves-effect waves-light">Okay, understood</button>
    </div>
  </div>
</div>
