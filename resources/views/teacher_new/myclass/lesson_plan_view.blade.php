@extends(view_teacher.'/layouts.master')
@section('parent_title', $parent_title)
@section('title', $title)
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
<div class="d-flex justify-content-between align-items-center">
  <div class="row">
    <div class="d-flex justify-content-between">
      <h4>
        <a href="{{ route('teacher.reports.lesson_plan') }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a> 12th Feb, 2025 at 2:30PM
      </h4>
    </div>
    <div class="d-flex justify-content-between">
      <h6 class="mx-4 mt-xl-n3 text-muted">
        Understanding of Physics and its potential &bull; 
        Offline &bull; 
        <span class="text-primary" 
            data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" 
            data-bs-content="<div style='display: flex; gap: 10px;'>Section A</div>" 
            data-bs-trigger="hover focus">
          <b>2 Sections</b>
        </span>
      </h6>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
      <div class="d-flex justify-content-between">
        <b><h5 class="mb-0">Module Title Here (Dynamic)</h5></b>
      </div>
      <p class="text-muted">3 Topics & 2 Quizzes</p>
      <div class="card mb-3">
        <div class="card-body d-flex p-2 align-items-center gap-2">
          <img src="{{ asset('images/default/user.png') }}" class="avatar avatar-sm rounded-circle img-fluid">
          <b>2 topics are left to be covered. Thermo dynamics and advanced kinetic energy & advanced numericals.</b>
        </div>
      </div>
      <div class="mt-2 mb-4">
        <small class="fw-bold"> LEARNING OUTCOME</small>
      </div>
      <div class="mb-4">
        <p>Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.
            First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:

            ΔU=Q−W\Delta U = Q - WΔU=Q−W
        </p>
      </div>
    
      <!-- CLASS OUTCOMES start -->
      <div class="mt-2 mb-4">
        <small class="fw-bold">CLASS OUTCOMES</small>
      </div>

      <div class="col-md mb-4 mb-md-2">
        <div class="accordion mt-3" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="heading1">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordion1" aria-expanded="false" aria-controls="accordion1">    
                <span>CO2
                  @if(!empty($co->blooms_levels) && $co->blooms_levels->isNotEmpty())
                    - {{ $co->blooms_levels->pluck('name')->implode(', ') }}
                  @endif
                </span>
              </button>
            </h2>

            <div
              id="accordion1"
              class="accordion-collapse collapse"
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
      <!-- CLASS OUTCOMES end -->

      <!-- BLOOMS TAXONOMY LEVELS -->
      <div class="mt-4 mb-4">
        <small class="fw-bold"> BLOOMS TAXONOMY LEVELS</small>
      </div>
      <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
        <span class="badge rounded-pill bg-label-secondary text-black">
          Analysing - BL1
        </span>
        <span class="badge rounded-pill bg-label-secondary text-black">
          Learning - BL3
        </span>
      </div>

      <!-- BLOOMS TAXONOMY LEVELS end -->

      <!-- Units start -->
      <div class="mt-2 mb-3">
        <small class="fw-bold">UNITS</small>
      </div>

      <div class="col-md mb-4">
        <div class="accordion mt-3" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="heading2">
              <button
                  type="button"
                  class="accordion-button collapsed"
                  data-bs-toggle="collapse"
                  data-bs-target="#accordion2"
                  aria-expanded="false"
                  aria-controls="accordion2">
                  <span>Unit Title 1</span>
              </button>
            </h2>
            <div id="accordion2" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
                  <span class="badge rounded-pill bg-label-secondary text-black">
                    Analysing - BL5
                  </span>
                </div>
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
      <!-- Units end -->

      <div class="mt-2 mb-4">
        <small> ASSIGNMENTS</small>
      </div>

      <div class="row">
        <div class="col-md-4 col-sm-12 mb-4">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">2 days</span>
                  </div>
                  <h6 class="card-title">Assignment Title</h6>
                  <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> 30 marks</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="" class="btn btn-label-primary flex-fill w-100 side_modal_open"><i class="ti ti-eye"></i> 
                      <small>{{ __('adminstaticword.Detail') }}</small>
                    </a>
                  </div>
              </div>
          </div>
        </div>
      </div>

      <div class="mt-2 mb-4">
        <small> POP QUIZZES</small>
      </div>

      <div class="row">
        <div class="col-md-4 col-sm-12 mb-4">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                      <span class="badge btn bg-label-info mb-2">2 mins</span>
                  </div>
                  <h6 class="card-title">Quiz Title A</h6>
                  <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="" class="btn btn-label-primary flex-fill w-100 side_modal_open"><i class="ti ti-eye"></i> 
                      <small>{{ __('adminstaticword.Detail') }}</small>
                    </a>
                  </div>
              </div>
          </div>
        </div>

        <div class="col-md-4 col-sm-12 mb-4">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                      <span class="badge btn bg-label-info mb-2">2 mins</span>
                  </div>
                  <h6 class="card-title">Quiz Title B</h6>
                  <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="" class="btn btn-label-primary flex-fill w-100 side_modal_open"><i class="ti ti-eye"></i> 
                      <small>{{ __('adminstaticword.Detail') }}</small>
                    </a>
                  </div>
              </div>
          </div>
        </div>
      </div>
  </div>
</div>
@endsection