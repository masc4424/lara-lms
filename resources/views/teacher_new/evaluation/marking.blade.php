@extends(view_teacher.'/evaluation/layouts.master')
@section('title', __('adminstaticword.Examination') .' '.__('adminstaticword.Center'))
@section('examination_name', $examination_details->examination_name)
@section('schedule_name', $examination_details->schedule_title)
@section('course_name', $examination_details->course_name)
@section('question_paper_set', $examination_details->question_paper_set)
@section('student_name', $examination_details->student_name)
@section('student_img', $examination_details->student_img)
@section('stylesheets')
<style>
.accordion:not(.accordion-bordered) > .card:not(:last-of-type) {
  border-radius: 0rem !important;
  margin-bottom: 0rem !important;
}
.accordion:not(.accordion-bordered) > .card:first-of-type {
  border-top-left-radius: 0.375rem !important;
  border-top-right-radius: 0.375rem !important;
}
.accordion:not(.accordion-bordered) > .card:last-of-type {
  border-top-left-radius: 0rem !important;
  border-top-right-radius: 0rem !important;
}
.slider {
  margin: 30px auto 30px;
}
.slick-slider .slick-slide {
  padding: 0 15px;
}
</style>
@endsection
@section('body')
<div class="row g-2">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header w-px-300">
        <select id="sort_by" name="sort_by" class="form-select select2 announcement_search">
          <option value="sr" selected>Student Response</option>
          <option value="as">Answer Script</option>
        </select>
      </div>
      <div class="card-body">
        <div class="border p-2">
          <iframe
          src="{{AWS_PATH_SHOW}}/student_ans_files/S11679555436.pdf#toolbar=0&navpanes=0&scrollbar=0"
          frameBorder="0"
          scrolling="auto"
          height="320px"
          width="100%"> 
          </iframe>
          </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-2">
      <div class="card-body px-3">
        <div class="d-flex justify-content-between mb-4">
          <div>
            Marks
            <span class="badge bg-label-info bg-glow"><span id="studentMarks">0</span> / {{(int)$examination_details->total_marks}}</span>
          </div>
          <div class="d-flex align-items-start card-widget-2 border-end">
            <div class="pe-3">
              Checked
              <span class="badge bg-label-info bg-glow"><span id="questionChecked">0</span> / {{$examination_details->total_question}}</span>
            </div>
          </div>
          <div>
            <label class="switch">
              <input type="checkbox" class="switch-input" name="view_type" value="y">
              <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
              <span class="switch-label">List</span>
            </label>
          </div>
        </div>
        <div class="d-flex justify-content-between">
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-20 h-px-20"></button>
            Present
          </div>
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-20 h-px-20"></button>
            Not Visited
          </div>
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-20 h-px-20"></button>
            Marked
          </div>
          <div>
          <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-20 h-px-20"></button>
            Unmarked
          </div>
        </div>
      </div>
    </div>
    <div class="grid-view">
      <div class="accordion accordian-marking mt-2" id="accordionExample">
        <div class="card accordion-item border-bottom active">
          <h2 class="accordion-header" id="headingOne">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
              Physics
            </button>
          </h2>
          <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="progress" style="height: 5px">
                <div class="progress-bar" role="progressbar" style="width: 5%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div class="content px-4 mb-2">
                <div class="slider">
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-30 h-px-30">1</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">2</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-30 h-px-30">3</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">4</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">5</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-success waves-effect waves-light w-px-30 h-px-30">6</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">7</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">8</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">9</button>
                  </div>
                </div> <!-- end slider -->
              </div> <!-- end content -->
              <div class="align-items-baseline d-flex justify-content-between">
                <div class="me-1 ms-1 fw-bold" style="width:40%">Q1 :</div>
                <div class="d-flex justify-content-between">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Enter Marks" aria-label="Recipient's username" aria-describedby="basic-addon13">
                    <span class="input-group-text" id="basic-addon13">Out of 20</span>
                  </div>
                  <div class="ms-2">
                    <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                      <i class="ti ti-signature"></i>
                    </button>
                  </div>
                </div>  
              </div>
              <div class="question-text mt-4">
                <p>Construct a quadrilateral ABCD, in which AB=4.2 cm, BC=3 cm, CD=5 cm and&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>B=<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>120</mn><mo>&#176;</mo></math>,&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>C=&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>45</mn><mo>&#176;</mo></math>&nbsp;with the help of ruler and compass only.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="card accordion-item border-bottom">
          <h2 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
              Chemistry
            </button>
          </h2>
          <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="progress" style="height: 5px">
                <div class="progress-bar" role="progressbar" style="width: 5%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div class="content px-4 mb-2">
                <div class="slider">
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-30 h-px-30">1</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">2</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-30 h-px-30">3</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">4</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">5</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">6</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">7</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">8</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">9</button>
                  </div>
                </div> <!-- end slider -->
              </div> <!-- end content -->
              <div class="align-items-baseline d-flex justify-content-between">
                <div class="me-1 ms-1 fw-bold" style="width:40%">Q1 :</div>
                <div class="d-flex justify-content-between">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Enter Marks" aria-label="Recipient's username" aria-describedby="basic-addon13">
                    <span class="input-group-text" id="basic-addon13">Out of 20</span>
                  </div>
                  <div class="ms-2">
                    <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                      <i class="ti ti-signature"></i>
                    </button>
                  </div>
                </div>  
              </div>
              <div class="question-text mt-4">
                <p>Construct a quadrilateral ABCD, in which AB=4.2 cm, BC=3 cm, CD=5 cm and&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>B=<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>120</mn><mo>&#176;</mo></math>,&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>C=&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>45</mn><mo>&#176;</mo></math>&nbsp;with the help of ruler and compass only.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="card accordion-item border-bottom">
          <h2 class="accordion-header" id="headingThree">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionThree" aria-expanded="false" aria-controls="accordionThree">
              Maths
            </button>
          </h2>
          <div id="accordionThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="progress" style="height: 5px">
                <div class="progress-bar" role="progressbar" style="width: 5%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div class="content px-4 mb-2">
                <div class="slider">
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-30 h-px-30">1</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">2</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-30 h-px-30">3</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-30 h-px-30">4</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">5</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">6</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">7</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">8</button>
                  </div>
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect waves-light w-px-30 h-px-30">9</button>
                  </div>
                </div> <!-- end slider -->
              </div> <!-- end content -->
              <div class="align-items-baseline d-flex justify-content-between">
                <div class="me-1 ms-1 fw-bold" style="width:40%">Q1 :</div>
                <div class="d-flex justify-content-between">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Enter Marks" aria-label="Recipient's username" aria-describedby="basic-addon13">
                    <span class="input-group-text" id="basic-addon13">Out of 20</span>
                  </div>
                  <div class="ms-2">
                    <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                      <i class="ti ti-signature"></i>
                    </button>
                  </div>
                </div>  
              </div>
              <div class="question-text mt-4">
                <p>Construct a quadrilateral ABCD, in which AB=4.2 cm, BC=3 cm, CD=5 cm and&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>B=<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>120</mn><mo>&#176;</mo></math>,&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mo>&#8736;</mo></math>C=&nbsp;<math xmlns="http://www.w3.org/1998/Math/MathML"><mn>45</mn><mo>&#176;</mo></math>&nbsp;with the help of ruler and compass only.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="list-view d-none">
      <div class="card">
        <div class="card-body">
          @for($i=1;$i<10;$i++)
          <div class="align-items-baseline d-flex justify-content-between mb-2">
            <div style="width:40%"><button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-30 h-px-30">{{$i}}</button></div>
            <div class="d-flex justify-content-between">
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Enter Marks" aria-label="Recipient's username" aria-describedby="basic-addon13">
                <span class="input-group-text" id="basic-addon13">Out of 20</span>
              </div>
              <div class="ms-2">
                <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                  <i class="ti ti-signature"></i>
                </button>
              </div>
            </div>  
          </div>
          @endfor
        </div>
      </div>
    </div>
    <div class="d-flex justify-content-center mt-2">
      <button type="button" class="btn btn-label-primary me-2 w-50 waves-effect">Save</button>
      <button type="submit" class="btn btn-primary w-50 waves-effect waves-light">Submit</button>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/examination_evaluation_details.js?v=".time())}}'></script>
@endsection