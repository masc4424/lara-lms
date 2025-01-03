
<div class="row g-2 mb-2 m-0"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <div class="accordion-body">
        <div class="row">
          <div class="col-12">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
              <div class="col-md-6">Marking Scheme Title Here 02
              </div>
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
                  <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                </a>
                <div class="d-flex mx-4"><a href="#">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-clock"></i> Quizzes
                <button class="btn btn-sm btn-label-success mx-2">15%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                </a>
                <div class="d-flex mx-4"><a href="#">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-writing-sign"></i> Assignments
                <button class="btn btn-sm btn-label-success mx-2">30%</button>
                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                </a>
                <div class="d-flex mx-4"><a href="#">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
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


                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary bg-glow"><i class="ti ti-eye"></i></span>
                </a>

                <a href="javascript:void(0);" class="form-open" data-action="{{route('teacher.course.create_rubric',$id)}}" data-title="Add Rubric"><span class="badge badge-center rounded-pill bg-primary bg-glow"><i class="ti ti-plus"></i></span></a>


                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                 <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                </a>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-settings"></i> Class Behaviour
                <button class="btn btn-sm btn-label-success mx-2">10%</button>

                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary bg-glow"><i class="ti ti-eye"></i></span>
                </a>

                <a href="javascript:void(0);" class="form-open" data-action="{{route('teacher.course.create_rubric',$id)}}" data-title="Add Rubric">
                <span class="badge badge-center rounded-pill bg-primary bg-glow"><i class="ti ti-plus"></i></span>
              </a>

                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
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


<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd1" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h4 id="offcanvasEndLabel" class="offcanvas-title"><i class="tf-icons ti ti-settings mt-2 ms-1"></i>Homework
      <br /><small class="text-muted text-truncate d-none d-sm-block pl-2 mt-lg-n2">Media & Communication 2024-2025</small>
    </h4>
    

    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <p class="fs-tiny">RUBRIC DESCRIPTION</p>

    
    <div class="accordion mt-3" id="accordionExample">
                    <div class="card accordion-item active">
                      <h2 class="accordion-header" id="headingOne">
                        <button
                          type="button"
                          class="accordion-button"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionOne"
                          aria-expanded="true"
                          aria-controls="accordionOne">
                          Excellent <span class="badge badge-dot bg-success m-2 bg-gradient-dark"></span> 4 Points
                        </button>
                      </h2>

                      <div
                        id="accordionOne"
                        class="accordion-collapse collapse show"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>DESCRIPTION</p>
                          Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo"
                          aria-expanded="false"
                          aria-controls="accordionTwo">
                          Good <span class="badge badge-dot bg-success m-2 bg-gradient-dark"></span> 3 Points
                        </button>
                      </h2>
                      <div
                        id="accordionTwo"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake
                          dragée ice cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies.
                          Jelly beans candy canes carrot cake. Fruitcake chocolate chupa chups.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionThree"
                          aria-expanded="false"
                          aria-controls="accordionThree">
                          Below Average <span class="badge badge-dot bg-success m-2 bg-gradient-dark"></span> 3 Points
                        </button>
                      </h2>
                      <div
                        id="accordionThree"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingThree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
                          gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
                          dragée caramels. Ice cream wafer danish cookie caramels muffin.
                        </div>
                      </div>
                    </div>
                  </div>


  </div>
</div>
