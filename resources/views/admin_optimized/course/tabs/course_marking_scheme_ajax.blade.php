
<p style="font-size: 11px;">ASSESSMENT TYPES</p>
  <div class="d-flex gap-1 fs-tiny">
    <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
    <i class="tf-icons ti ti-clock fs-6"></i> Quiz
    <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
  </div>

  <div class="d-flex gap-3">
    @foreach($marking_scheme['non_custom'] as $scheme)
    @if($scheme['nevigate_type'] == 'e')
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-clipboard-list"></i> {{ $scheme['exam_type_mame'] }}
        <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
        <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
        </a>
        <div class="d-flex mx-4">
          <a href="{{route('exam_setup')}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
    @elseif($scheme['nevigate_type'] == 'a')
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
      <i class="tf-icons ti ti-writing-sign"></i> Assignments
        <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
        <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
        </a>
        <div class="d-flex mx-4">
          <a href="{{route('course.assignment', $course_id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
    @elseif($scheme['nevigate_type'] == 'q')
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-clock"></i> Quizzes
        <button class="btn btn-sm btn-label-success mx-2">{{ $scheme['weightage'] }}%</button>
        <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $scheme['tran_gc_marking_scheme_id'])}}?nevigate_type={{$scheme['nevigate_type']}}">
          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
        </a>
        <div class="d-flex mx-4">
          <a href="{{route('course.quizzes', $course_id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a>
        </div>
      </div>
    </div>
    @endif
    @endforeach
  </div>

  <div class="d-flex gap-1 fs-tiny mt-2">
    <i class="tf-icons ti ti-settings fs-6"></i> Custom
  </div>
    <div class="d-flex gap-3">
  @foreach($marking_scheme['custom'] as $custom)
    
      <div class="border card mt-2 shadow-none">
        <div class="card-body waves-button">
          <i class="tf-icons ti ti-settings"></i> {{ $custom['custom_name'] }}
          <button class="btn btn-sm btn-label-success mx-2"> {{ $custom['weightage'] }}%</button>

         <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd">
                  <span class="badge badge-center rounded-pill bg-label-primary bg-glow"><i class="ti ti-eye"></i></span>
                </a>

                <a href="{{ route('course.create_rubric', ['id' => $course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}" data-title="Add Rubric">
                  <span class="badge badge-center rounded-pill bg-primary bg-glow"><i class="ti ti-plus"></i></span>
                </a>



          

          <a class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $custom['tran_gc_marking_scheme_id'])}}?nevigate_type={{$custom['nevigate_type']}}"><span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span></a>

        </div>
      </div>
    
  @endforeach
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
 