@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
@endsection
@section('title', __('adminstaticword.MarkingScheme'))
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


@if (isset($marking_schemes) && !empty($marking_schemes))

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">{{__('adminstaticword.MarkingScheme')}}</h4>
      <div class="col-md-2">
        
      </div>
      @if(permissionCheck(['marking_scheme_create','All Permission']))
        <div class="create-button2">
          <a href="{{route('grading-certificate.marking-scheme.create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('grading-certificate.marking-scheme.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.MarkingScheme') }}">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.create") }}
          </a>
        </div>
      @endif
    </div>
  </div>


@foreach ($marking_schemes as $key => $marking_scheme)
  @php
  if($marking_scheme->total_weightage == "100.00"){
    $class = "btn-label-success";
  } else {
    $class = "btn-label-warning";
  }
  @endphp

  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
            <span class="badge btn {{$class}} mb-2">{{ round($marking_scheme->total_weightage) }}% allotted</span>
          @else
            <span class="badge btn {{$class}} mb-2">{{ round($marking_scheme->total_weightage) }} allotted</span>
          @endif

          @if($marking_scheme->total_course < 1)
            <div class="d-flex justify-content-end gap-2">
              @if(permissionCheck(['marking_scheme_view','All Permission']))
              <a href="{{route('grading-certificate.marking-scheme.view', $marking_scheme->gc_marking_scheme_header_id) }}" class="text-muted"
                data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.view') }}">
                <i class="ti ti-eye"></i></a>
              @endif

              @if(permissionCheck(['marking_scheme_edit','All Permission']))
                <a href="{{route('grading-certificate.marking-scheme.create', $marking_scheme->gc_marking_scheme_header_id) }}" class="text-muted"
                  data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.edit') }}">
                  <i class="ti ti-pencil"></i></a>
              @endif
              @if(permissionCheck(['marking_scheme_delete','All Permission']))
                <a href="javascript:void(0);" data-title="{{$marking_scheme->name}}" class="text-muted delete_ms" data-action="{{route('grading-certificate.marking-scheme.delete_scheme')}}" data-id="{{$marking_scheme->gc_marking_scheme_header_id}}"
                data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.delete') }}">
                  <i class="ti ti-trash"></i></a>
              @endif
            </div>
          @else
            <div class="d-flex justify-content-end gap-2">
              <a href="{{route('grading-certificate.marking-scheme.view', $marking_scheme->gc_marking_scheme_header_id) }}" class="text-muted"
                data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.view') }}">
                <i class="ti ti-eye"></i></a>

              @if(permissionCheck(['marking_scheme_edit','All Permission']))
                <a href="javascript:void(0)" class="text-muted" id="edit_alredy_course"
                  data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.edit') }}">
                  <i class="ti ti-pencil"></i></a>
              @endif
              @if(permissionCheck(['marking_scheme_delete','All Permission']))
                <a href="javascript:void(0);" class="text-muted " 
                  data-bs-toggle="popover" data-bs-placement="top" data-bs-content="{{ __('adminstaticword.delete') }}">
                  <i class="ti ti-trash"></i></a>
              @endif
            </div>
          @endif

        </div>
        <h6 class="card-title">{{$marking_scheme->name}}</h6>
        <a href="#" class="text-muted mb-1"> <i class="ti ti-book mb-1"></i> {{$marking_scheme->total_course}}</a>
        <div class="mt-3">
          {{-- @if($marking_scheme->total_weightage < 100) <!-- As Discuss with Amit da-->
            @if(permissionCheck(['marking_scheme_view','All Permission']))

              <a href="{{route('grading-certificate.marking-scheme.create', $marking_scheme->gc_marking_scheme_header_id)}}" class="btn btn-primary btn-sm w-100">Go to Scheme <i class="ti ti-chevron-right me-1"></i></a>
            @endif
          @else --}}
            @if(permissionCheck(['marking_scheme_apply_to_course','All Permission']))

              <a href="{{route('grading-certificate.marking-scheme.course_apply', $marking_scheme->gc_marking_scheme_header_id)}}" class="btn btn-label-primary btn-sm w-100">Apply To Course <i class="ti ti-chevron-right me-1"></i></a>
            @endif
          {{-- @endif --}}
        </div>
      </div>      
    </div>
  </div>

  @endforeach

  @else
  <div class="card">
    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center vh-50">
      <h5>No Marking schemes found.</h5>
      <img src="{{ asset('images/default/marking_scheme.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
      @if(permissionCheck(['marking_scheme_create','All Permission']))
        <a href="{{route('grading-certificate.marking-scheme.create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('grading-certificate.marking-scheme.create')}}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.create") }}
        </a>
      @endif
    </div>
  </div>


  @endif


</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection

<script>
  const examData = @json([]);
</script>

@section('scripts')
<script src='{{asset(theme."assets/page/marking-scheme.js?v=".RELEASE_VERSION)}}'></script>
@endsection