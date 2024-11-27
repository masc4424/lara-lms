@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('student.myclass.completed.index') }}" class="text-black">{{ __('adminstaticword.myclass')}}</a>
</li>
@endsection
@section('title', 'Class Recording')
@section('body')
@php
use Carbon\Carbon;
@endphp

<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="d-flex justify-content-between">
      <h5><a href="{{ route('student.myclass.completed.index') }}"><i class="fas fa-arrow-left"></i></a> {{$title}}</h5>
    </div>
    <div class="d-flex justify-content-between">
      <h6>{{$date}} &bull; {{$time}} mins
    </div>
    <div class="card academy-content shadow-none">
      @php
        $url = "https://youtu.be/LfaMVlDaQ24?si=xH4S3zbom9x96TCM"; // Example YouTube URL
        $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($url);
      @endphp 
        <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
    </div>
    <div class="card academy-content shadow-none border p-2 mt-2">
      <p>Routine Description here (if any).</p>
    </div>
  </div>
  <div class="col-3">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
      <div class="accordion">
        <div class="accordion-item mb-0 active">
          <div class="accordion-header" id="headingOne">
            <button type="button" class="accordion-button bg-lighter rounded-0 " data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="#collapse9">
              <span class="d-flex flex-column padd-left" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 90%;">
                <span class="h5 mb-1">Other Classes</span><span class="fw-normal">{{$title}}</span>       </span>
            </button>
          </div>
          <div id="collapse9" class="accordion-collapse collapse show" data-bs-parent="#collapse0" style="">
            <div class="accordion-body1 border-top py-0" id="course_structure9"><a href="http://127.0.0.1:8000/student/course/contents/view/3/189">
              <div class="position-absolute " ></div>
                <div class="d-flex align-items-center paddd-left py-3 " >  
                  <span class="ti ti-video me-2 text-black"></span>
                  <div class="mb-0 h6 text-black" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Jane Austen: Pride and Prejudice" style="width: 99%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 
                    Jane Austen: Pride and Prejudice
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>      
</div>
@endsection