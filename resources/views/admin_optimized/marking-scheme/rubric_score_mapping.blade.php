@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('grading-certificate.marking-scheme') }}" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.view'))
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

<div class="bg-white rounded p-3 d-flex flex-wrap gap-4 align-items-center mb-4">
 
  <div>
    <span class="text-muted fw-normal">Rubric For</span> 
    <span class="fw-semibold text-dark">{{ $marking_scheme->custom_name }}</span>
  </div>
  <div>
    <span class="text-muted fw-normal">Weightage</span> 
    <span class="fw-semibold text-dark">{{ $marking_scheme->weightage ?? 0 }}%</span>
  </div>
</div>


<div class="d-flex flex-md-row flex-column gap-1">
  @include('admin_optimized.marking-scheme.sidebar')
  <form class="col">
    <div class="card p-5 shadow-none">
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>Rubric</th>
              <th>Poor</th>
              <th>Unsatisfactory<br><small> < 50%</small></th>
              <th>Satisfactory<br><small>(50–60%)</small></th>
              <th>Almost Proper<br><small>(60–80%)</small></th>
              <th>Proper<br><small>(80–100%)</small></th>
            </tr>
          </thead>
          <tbody>
            
            <tr>
              <td class="text-start">
                Idea
                <i class="ti ti-info-circle text-muted" data-bs-toggle="tooltip" title=""></i>
              </td>
              <td>0</td>
              <td><input type="number" class="form-control form-control-sm text-center" /></td>
              <td><input type="number" class="form-control form-control-sm text-center" /></td>
              <td><input type="number" class="form-control form-control-sm text-center" /></td>
              <td><input type="number" class="form-control form-control-sm text-center" /></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between gap-3 mt-3">
        <a href="{{route('marking_scheme.performance_indicators', ['tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id])}}" class="btn btn-label-primary text-left reset">
          <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
        </a>
        <a href="{{route('marking_scheme.review_save', ['tran_gc_marking_scheme_id' => $tran_gc_marking_scheme_id])}}"class="btn btn-md btn-primary btn-question-action" name="submit" value="submit">
          {{ __('adminstaticword.Next') }}  <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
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

<script src='{{asset(theme."assets/page/marking-scheme-apply-course.js?v=".RELEASE_VERSION)}}'></script>
@endsection