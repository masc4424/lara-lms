<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    <b>{{ $lesson_plan->module_title }}</b>
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4">
  <p class="text-muted">3 Topics & 2 Quizzes</p>
  <div class="card mb-3">
    <div class="card-body d-flex p-2">
      <small><img src="{{ asset('images/default/user.png') }}" class="avatar avatar-sm rounded-circle img-fluid"></small>
      <b><small>2 topics are left to be covered. Thermo dynamics and advanced kinetic energy & advanced numericals.</small></b>
    </div>
  </div>
  <div class="mt-2 mb-4">
    <small class="fw-bold"> LEARNING OUTCOME</small>
  </div>
  <div class="mb-4">
    <p>{{ $lesson_plan->learning_outcome }}</p>
  </div>

  <!-- CLASS OUTCOMES start -->
  <div class="mt-2 mb-4">
    <small class="fw-bold">CLASS OUTCOMES</small>
  </div>

  @foreach($lesson_plan_cos as $co)
    <div class="col-md mb-4 mb-md-2">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item ">
          <h2 class="accordion-header" id="headingOne">
            <button
              type="button"
              class="accordion-button collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#accordionOne"
              aria-expanded="true"
              aria-controls="accordionOne">    
                <span>{{ $co->name }} - Analysing BT4, understanding BL2</span>
            </button>
          </h2>

          <div
            id="accordionOne"
            class="accordion-collapse collapse "
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
              <div class="col-md-12 mb-3">
                <small class="text-muted">DESCRIPTION</small>
              </div>
              <div class="col-md-12 mb-3">
                <small class="text-muted">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</small>
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div> 
  @endforeach
  <!-- CLASS OUTCOMES end -->

  <!-- BLOOMS TAXONOMY LEVELS -->
  <div class="mt-4 mb-4">
    <small class="fw-bold"> BLOOMS TAXONOMY LEVELS</small>
  </div>
  <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
    @foreach($lesson_plan_blooms_taxonomy as $bloom)
      <span class="badge rounded-pill bg-label-secondary text-black">
        {{ $bloom->name }}
      </span>
    @endforeach
  </div>
  <!-- BLOOMS TAXONOMY LEVELS end -->

  <!-- Units start -->
  <div class="mt-2 mb-3">
    <small class="fw-bold">UNITS</small>
  </div>

  @foreach($lesson_plan_units_blooms as $unit_id => $blooms) 
    <div class="col-md mb-4">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="heading{{ $unit_id }}">
            <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordion{{ $unit_id }}"
                aria-expanded="false"
                aria-controls="accordion{{ $unit_id }}">
                <span>{{ $blooms->first()->unit_name }}</span>
            </button>
          </h2>
          <div id="accordion{{ $unit_id }}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
                <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
                  @foreach($blooms as $bloom)
                    <span class="badge rounded-pill bg-label-secondary text-black">
                      {{ $bloom->blooms_taxonomy_level_name }}
                    </span>
                  @endforeach
                </div>
                <div class="col-md-12 mb-3">
                  <small class="text-muted">DESCRIPTION</small>
                </div>
                <div class="col-md-12 mb-3">
                  <small class="text-muted">
                    {{ $bloom->description }}
                  </small>
                </div>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  <!-- Units end -->

  <div class="mt-2 mb-3">
    <small class="fw-bold"> ASSIGNMENTS</small>
  </div>

  <div class="row">
    <div class="col-md-6 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                  <span class="badge btn bg-label-info mb-2">2 days</span>
                </div>
                <h6 class="card-title">Assignment Title</h6>
                <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 30 marks</span>
                <div class="mt-3">
                    <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100 shadow-none"><i class="ti ti-eye"></i>  Details</a>
                </div>
            </div>
        </div>
    </div>
</div>

  <div class="mt-2 mb-4">
    <small>POP QUIZZES</small>
  </div>

  <div class="row mt-3">
    <div class="col-md-6 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">2 mins</span>
                  
                </div>
                <h6 class="card-title">Quiz Title A</h6>
                <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 5 questions</span>
                <div class="mt-3">
                    <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100 shadow-none">View <i class="ti ti-eye"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-12 mb-4">
      <div class="card">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                  <span class="badge btn bg-label-info mb-2">2 mins</span>
                
              </div>
              <h6 class="card-title">Quiz Title A</h6>
              <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 5 questions</span>
              <div class="mt-3">
                  <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100 shadow-none">View <i class="ti ti-eye"></i></a>
              </div>
          </div>
      </div>
    </div>
  </div>
</div>