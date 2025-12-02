@extends(theme_student.'/layouts.master')
@section('title', __('adminstaticword.Certificate'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
  <strong>Whoops!</strong> There were some problems.<br><br>
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

@if($certificate == 0)
<div class="card d-flex align-items-center justify-content-center mb-5">
  <h5 class="text-center mb-2 mt-4">
    No Certificates Generated Yet.
  </h5>
  <div class="text-center mb-1 mt-2 mb-5">      
    <img class="w-75" src="{{ asset('images/default/certification_template.png') }}" alt="">
  </div>
</div>
@else
  <div class="row">
    @foreach($certificates as $key=>$value)
    <div class="col-md-3 mb-4">
      <div class="card">
        @if(!empty($value->preview_image)  && App\Helpers\ImageHelper::file_exists_check('course/'.$value->preview_image))
        <img class="img-fluid h-100" src="{{App\Helpers\ImageHelper::file_get_path('course/'.$value->preview_image)}}" alt="{{$value->title}}"/>
        @else
        {!! default_course_image('img-fluid h-100') !!}
        @endif

        <div class="card-body p-3 pb-0 pt-2">
          <p class="mb-1">{{ $value->title }} ({{ $value->course_code }})</p>
          <p class="mb-0">{{ $value->certificate_no }}</p>
          <div class="d-flex justify-content-between py-3">
            <a href="{{ route('student.certificate.view', $value->ind_student_certification_id) }}" class="btn btn-outline-primary">View</a>
            {{-- <a href="{{ route('student.certificate.course_certificate_preview', ['ind_student_certification_id' => $value->ind_student_certification_id]) }}" class="btn btn-label-primary"><i class="ti ti-download"></i></a> --}}
          </div>
        </div>
      </div> 
    </div>
    @endforeach
  </div>
@endif
@endsection