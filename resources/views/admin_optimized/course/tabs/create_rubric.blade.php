@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('course.index') }}" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('course.marking_scheme', ['id' => $mst_course_id]) }}" class="text-black">
    {{ $row->title }}
  </a> 
</li>
@endsection
@section('title', $marking_scheme->custom_name)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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

@elseif(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp


@endif
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row align-items-lg-center flex-column mb-3">
      <a href="{{ route('course.marking_scheme', ['id' => $mst_course_id]) }}"><i class="ti ti-arrow-left text-muted"></i></a>
     @if($existing_rubrics->count() > 0)
        <h5 class="ms-2 card-header">
          Edit rubric
        </h5>
      @else
        <h5 class="ms-2 card-header">
          Create rubric
        </h5>
      @endif
    </div>
  </div>
</div>
<div class="bg-white rounded p-3 d-flex flex-wrap justify-content-between align-items-center mb-4">
  <div class="d-flex flex-wrap gap-4 align-items-center">
    <div>
      <span class="text-muted fw-normal">Course</span> 
      <span class="fw-semibold text-dark">{{ $row->title }}</span>
    </div>
    <div>
      <span class="text-muted fw-normal">Rubric For</span> 
      <span class="fw-semibold text-dark">{{ $marking_scheme->custom_name }}</span>
    </div>
    <div>
      <span class="text-muted fw-normal">Weightage</span> 
      <span class="fw-semibold text-dark">{{ $marking_scheme->weightage ?? 0 }}%</span>
    </div>
  </div>

  <div>
    @if($is_complete == 'y')
      <span class="badge bg-label-success">Completed</span>
    @else
      <span class="badge bg-label-danger">Not Completed</span>
    @endif
  </div>
</div>

<div class="d-flex flex-md-row flex-column gap-1">
  @include('admin_optimized.course.tabs.sidebar')
  <form class="col" id="rubric-form" method="POST" action="{{ route('course.marking_scheme.create_rubric', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}">
    @csrf
    <input type="hidden" name="form_mode" id="form_mode" value="{{ $existing_total_marks && $existing_total_marks->gc_marking_scheme_course_id ? 'update' : 'clone' }}">
    <input type="hidden" name="tran_gc_marking_scheme_id" value="{{ $tran_gc_marking_scheme_id }}">
    <div class="card flex-fill p-4 shadow-none">
      <div class="form-group mb-3">
        <label for="total_marks"><small>Total Marks</small></label>
        <input type="number" min=0 class="form-control" id="total_marks" name="total_marks" value="{{ isset($existing_total_marks->points) ? formatNumber($existing_total_marks->points) : '' }}">
        <small class="text-muted">Sum of Performance maximum marks can not be greater than total marks <span class="text-danger">*</span></small>
      </div>
      
      <div class="mb-3" id="evaluation-container">
        @if($existing_rubrics->count() > 0)
          @foreach($existing_rubrics as $index => $rubric)
          <div class="border rounded performance-block mb-3 p-3">
            <div class="row mb-2">
              <div class="col-md-12">
                <p class="text-end mb-0">
                  @if($index > 0)
                    <a href="javascript:void(0);" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-performance">
                      <i class="ti ti-x m-1"></i>
                    </a>
                  @endif

                </p>
              </div>
              <div class="col-md-6 mb-2">
                <label><small>{{ __('adminstaticword.Performance') }} {{ __('adminstaticword.Title') }}</small></label>
                <input type="hidden" name="rubric_id[]" value="{{ $rubric->rubric_id }}" />
                <input type="text" class="form-control" name="criterion_name[]" value="{{ $rubric->name }}" />
              </div>
              <div class="col-md-6 mb-2">
                <label><small>{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.Marks') }}</small></label>
                <input type="number" min=0 class="form-control" name="criterion_point[]" value="{{ isset($rubric->points) ? formatNumber($rubric->points) : '' }}" />
              </div>
            </div>
            <div class="col-md-12 mb-2">
              <label><small>{{ __('adminstaticword.Description') }}</small></label>
              <textarea class="form-control" name="criterion_description[]" rows="3">{{ $rubric->description }}</textarea>
            </div>
          </div>
          @endforeach
        @else
        <div class="border rounded performance-block mb-3 p-3">
          <div class="row mb-2">
            <div class="col-md-12">
              <p class="text-end mb-0">
                 {{-- @if($index > 0)
                    <a href="javascript:void(0);" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-performance">
                      <i class="ti ti-x m-1"></i>
                    </a>
                  @endif --}}

              </p>
            </div>
            <div class="col-md-6 mb-2">
              <label><small>{{ __('adminstaticword.Performance') }} {{ __('adminstaticword.Title') }}</small></label>
              <input type="hidden" name="rubric_id[]" value="" />
              <input type="text" class="form-control" name="criterion_name[]" value="" />
            </div>
            <div class="col-md-6 mb-2">
              <label><small>{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.Marks') }}</small></label>
              <input type="number" min=0 class="form-control" name="criterion_point[]" value="" />
            </div>
          </div>
          <div class="col-md-12 mb-2">
            <label><small>{{ __('adminstaticword.Description') }}</small></label>
            <textarea class="form-control" name="criterion_description[]" rows="3"></textarea>
          </div>
        </div>
        @endif
      </div>

      <button type="button" class="btn btn-label-primary btn-sm w-px-100" id="add-performance-row"><i class="ti ti-plus"></i> Add</button>

      <div class="d-flex justify-content-between gap-3 mt-3">
          <a href="{{ route('course.marking_scheme', ['id' => $mst_course_id]) }}" class="btn btn-label-primary text-left reset">
            <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
          </a>

        <button type="submit" id="save-button" class="btn btn-md btn-primary d-none">
          {{ __('adminstaticword.Save') }} <i class="fa fa-save" aria-hidden="true"></i>
        </button>

        <a href="{{ route('course.marking_scheme.performance_indicators', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}"
          id="next-button"
          class="btn btn-md btn-primary">
          {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

    </div>
  </form>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var performanceRow = "{{ route('course.marking_scheme.add_performance_row', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id]) }}";
</script>
<script src='{{asset(theme."assets/page/".$custom_js."?v=".time())}}'></script>
@endsection