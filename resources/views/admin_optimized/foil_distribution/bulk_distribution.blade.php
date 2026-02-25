@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Post") }} {{ __("adminstaticword.Examination") }}</span>
</li>
<li class="breadcrumb-item">
  <a href="{{route('foil_distribution')}}">{{ __("adminstaticword.Foil") }} {{ __("adminstaticword.Distribution") }}</a>
</li>
@endsection
@section('title', __("adminstaticword.Bulk") . ' ' . __('adminstaticword.Foil') . ' ' . __('adminstaticword.Distribution'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center align-items-sm-center flex-md-row flex-column gap-1 mb-3">
      <a href="{{route('foil_distribution')}}">
        <i class="ti ti-arrow-left text-muted"></i>
      </a>
      <h4 class="card-header">{{ __("adminstaticword.Bulk") }} {{ __("adminstaticword.Foil") }} {{ __("adminstaticword.Distribution") }}
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <!-- Courses with a Single Teacher -->
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo1">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo1"
          aria-expanded="true"
          aria-controls="accordionTwo1">
          Auto Assign to Course Teacher (Courses with a Single Teacher)
        </button>
      </h2>
      <div
        id="accordionTwo1"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo1"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="mb-4">
              <label class="form-label fw-bold">{{ __('adminstaticword.allocated') }} {{ __('adminstaticword.Role') }}</label>
              <div class="d-flex gap-3 mt-2" id="exam_grade_container">
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-single" type="radio" name="role_single" value="evaluator">
                  <label class="form-check-label" for="roleEvaluatorSingle">{{ __('adminstaticword.Evaluator') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-single" type="radio" name="role_single" value="scrutinizer">
                  <label class="form-check-label" for="roleScrutinizerSingle">{{ __('adminstaticword.scrutinizer') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-single" type="radio" name="role_single" value="head_examiner">
                  <label class="form-check-label" for="roleHeadExaminerSingle">{{ __('adminstaticword.hoe') }}</label>
                </div>
              </div>
            </div>

            <hr>

            <div class="table-responsive mb-4 card-datatable" data-ajax-url="{{ route('foil_distribution.bulk') }}" data-page="{{ __('adminstaticword.foil_distribution') }}">
              <table class="table datatables-ajax">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
                    <th>{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}</th>
                    <th>{{ __('adminstaticword.Teacher') }}</th>
                  </tr>
                </thead>
              </table>
            </div>

            <div class="d-flex justify-content-end">
              <button type="button" id="bulk-save-btn-single" class="btn btn-primary" disabled>
                <i class="bi bi-check-circle me-1"></i> {{ __('adminstaticword.Save') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Courses with Multiple Teachers -->
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo2">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo2"
          aria-expanded="true"
          aria-controls="accordionTwo2">
          Auto Assign to Course Teacher (Courses with Multiple Teachers)
        </button>
      </h2>
      <div
        id="accordionTwo2"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo2"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="mb-4">
              <label class="form-label fw-bold">{{ __('adminstaticword.allocated') }} {{ __('adminstaticword.Role') }}</label>
              <div class="d-flex gap-3 mt-2" id="exam_grade_container">
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-multi" type="radio" name="role_multi" value="evaluator">
                  <label class="form-check-label" for="roleEvaluatorMulti">{{ __('adminstaticword.Evaluator') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-multi" type="radio" name="role_multi" value="scrutinizer">
                  <label class="form-check-label" for="roleScrutinizerMulti">{{ __('adminstaticword.scrutinizer') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-multi" type="radio" name="role_multi" value="head_examiner">
                  <label class="form-check-label" for="roleHeadExaminerMulti">{{ __('adminstaticword.hoe') }}</label>
                </div>
              </div>
            </div>

            <hr>

            <div class="table-responsive mb-4 card-datatable" data-ajax-url="{{ route('foil_distribution.bulk') }}" data-page="{{ __('adminstaticword.foil_distribution') }}">
              <table class="table datatables-ajax-1">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
                    <th>{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}</th>
                    <th>{{ __('adminstaticword.Teacher') }}</th>
                  </tr>
                </thead>
              </table>
            </div>

            <div class="d-flex justify-content-end">
              <button type="button" id="bulk-save-btn-multi" class="btn btn-primary" disabled>
                {{ __('adminstaticword.Save') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- All Teachers -->
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo3">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo3"
          aria-expanded="true"
          aria-controls="accordionTwo3">
          Distribute to Foil Unallocated Course User
        </button>
      </h2>
      <div
        id="accordionTwo3"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo3"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="mb-4">
              <label class="form-label fw-bold">{{ __('adminstaticword.allocated') }} {{ __('adminstaticword.Role') }}</label>
              <div class="d-flex gap-3 mt-2" id="exam_grade_container">
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-all" type="radio" name="role_all" value="evaluator">
                  <label class="form-check-label" for="roleEvaluator">{{ __('adminstaticword.Evaluator') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-all" type="radio" name="role_all" value="scrutinizer">
                  <label class="form-check-label" for="roleScrutinizer">{{ __('adminstaticword.scrutinizer') }}</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input role-radio-all" type="radio" name="role_all" value="head_examiner">
                  <label class="form-check-label" for="roleHeadExaminer">{{ __('adminstaticword.hoe') }}</label>
                </div>
              </div>
            </div>

            <hr>

            <div class="table-responsive mb-4 card-datatable" data-ajax-url="{{ route('foil_distribution.bulk') }}" data-page="{{ __('adminstaticword.foil_distribution') }}">
              <table class="table datatables-ajax-2">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
                    <th>{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}</th>
                    <th>{{ __('adminstaticword.Teacher') }}</th>
                  </tr>
                </thead>
              </table>
            </div>

            <div class="d-flex justify-content-end">
              <button type="button" id="bulk-save-btn-all" class="btn btn-primary" disabled>
                {{ __('adminstaticword.Save') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var bulkAssign = "{{ route('foil_distribution.bulk_assign') }}";
  var bulkAssignMultiple ="{{ route('foil_distribution.bulk_assign_multiple_teacher')}}";
  var bulkAssignAllTeacher ="{{ route('foil_distribution.bulk_assign_all_teacher')}}";
</script>
<script src='{{asset(theme."assets/page/bulk_foil_distribution.js?v=".RELEASE_VERSION)}}'></script>
@endsection