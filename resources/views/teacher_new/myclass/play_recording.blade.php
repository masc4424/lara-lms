@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.myclass.completed.index') }}" class="text-black">{{ __('adminstaticword.myclass')}}</a>
</li>
@endsection

@section('title', 'Class Recording')

@section('body')
<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="d-flex justify-content-between">
      <h5><a href="{{ route('teacher.myclass.completed.index') }}"><i class="fas fa-arrow-left"></i></a> Concrete & Raw Materials</h5>
    </div>
    <div class="d-flex justify-content-between">
      <h6>12 July, 2024 &bull; 40 mins &bull; By You</h6>
    </div>
    <div class="card academy-content shadow-none border p-2">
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
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <span class="h5 mb-1">Other Classes</span>
            <p class="text-muted mb-0">Concrete & Other Raw Materials</p>
        </div>
        <i class="fas fa-plus"></i>
      </div>
      <div class="">
        <div class=" border-top py-0" >
          <div class="position-absolute content-navigation-border" style="height:90px; color:#007bff"></div>
          <div class="d-flex align-items-center paddd-left py-3 ms-2 px-4" style="background-color:#F8F6FF;">   <span class="ti ti-video me-2 text-primary"></span>
            <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 12 July, 2024
              <br>
              <p class="text-muted">5 mins &bull; By You</p>
            </div>
          </div>
                                            
          <div class="position-absolute " ></div>
          <div class="d-flex align-items-center paddd-left py-3 ms-2 px-4" >   <span class="ti ti-video me-2 text-black"></span>
            <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 13 July, 2024
              <br>
              <p class="text-muted">5 mins &bull; By You</p>
            </div>          
          </div>

          <div class="position-absolute " ></div>

          <div class="d-flex justify-content-between paddd-left py-3 ms-2 px-4" >   
            <span class="ti ti-video me-2 text-black mb-3"></span>
            <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 14 July, 2024
              <br>
              <p class="text-muted">5 mins &bull; By You</p>
            </div>
          </div>

          <div class="position-absolute " ></div>

          <div class="d-flex align-items-center paddd-left py-3 ms-2 px-4" >   <span class="ti ti-video me-2 text-black"></span>
            <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 15 July, 2024
              <br>
              <p class="text-muted">5 mins &bull; By You</p>
            </div>
          </div>

          <div class="position-absolute " ></div>

          <div class="d-flex align-items-center paddd-left py-3 ms-2 px-4" >   <span class="ti ti-video me-2 text-black"></span>
            <div class="mb-0 h6 text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="" style="width: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"> 16 July, 2024
              <br>
              <p class="text-muted">5 mins &bull; By You</p>
            </div>
          </div>
        </div>  
      </div>    
    </div>
  </div>
</div>
@endsection