@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.Course'))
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
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-header d-flex">
        <a href="" class="waves-effect waves-light text-muted"><i class="fa-solid fa-arrow-left"></i></a> 
        <span class="ms-2">Group Project I</span>
      </h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md mb-4 mb-md-2">

    <div class="accordion mb-3" id="accordionExample">
      <div class="card accordion-item active">
        <h2 class="accordion-header" id="headingOne">
          <button
            type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordionOne"
            aria-expanded="true"
            aria-controls="accordionOne">
            <span>Section A</span> <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i> <span>8 Groups of 6 students</span>
          </button>
        </h2>

        <div id="accordionOne"
          class="accordion-collapse collapse show"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
              <div class="accordion">

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-success mt-1 mb-1">Submited</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-primary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

              </div>
          </div>
        </div>
      </div>
    </div>

    <div class="accordion mb-3" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingOne">
          <button
            type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordion2"
            aria-expanded="true"
            aria-controls="accordion2">
            <span>Section B</span> <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i> <span>8 Groups of 6 students</span>
          </button>
        </h2>

        <div id="accordion2"
          class="accordion-collapse collapse "
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
              <div class="accordion">

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-success mt-1 mb-1">Submited</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-primary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

              </div>
          </div>
        </div>
      </div>
    </div>

    <div class="accordion mb-3" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingOne">
          <button
            type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordion3"
            aria-expanded="true"
            aria-controls="accordion3">
            <span>Section C</span> <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i> <span>8 Groups of 6 students</span>
          </button>
        </h2>

        <div id="accordion3"
          class="accordion-collapse collapse "
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
              <div class="accordion">

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-success mt-1 mb-1">Submited</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-primary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

                <div class="accordion-item border card" data-course-id="2" data-sorting-type="structure" data-parent-id="0" data-item-id="38">
                  <div class="accordion-header d-flex justify-content-md-between">
                    <div>
                      <a href="#" class="ms-3"><span>Group 1</span></a>
                      <i class="ti ti-circle-filled fs-tiny mt-1 m-2"></i>
                      <button type="button" class="btn btn-label-danger mt-1 mb-1">Pending</button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-secondary waves-effect mt-1 m-1">View</button>
                    </div>
                  </div>
                </div>

              </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@section('scripts')

@endsection