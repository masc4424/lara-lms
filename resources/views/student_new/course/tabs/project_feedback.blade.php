@extends(view_student.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Projects')}}</a>
</li>
@endsection

@section('title', __('adminstaticword.Upload'))

@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{ Session::get('success') }}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">{{ Session::get('success_details') }}</p>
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


<div class="row">
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-header d-flex">
        <a href="{{ route('student.course.projects', $row->id) }}" class="waves-effect waves-light text-muted"><i class="fa-solid fa-arrow-left"></i></a> 
        <span class="ms-2">Metempshycosis</span>
      </h5>
      <button class="btn btn-sm btn-label-primary" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">Members <i class="ti ti-chevron-right me-1"></i></button>
    </div>
    <p class="mx-4 mt-xxl-n3 text-black"><i>Last Updated by You</i></p>
  </div>
</div>

<div class="col-xl-12 mb-2">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{ route('student.course.projects.project_upload', $row->id) }}" 
           class="nav-link {{ Request::segment(5) === 'project_upload' ? 'active' : '' }}" 
           role="tab">
            Upload
        </a>
      </li>
      <li class="nav-item">
          <a href="{{ route('student.course.projects.project_feedback', $row->id) }}" 
            class="nav-link {{ Request::segment(5) === 'project_feedback' ? 'active' : '' }}" 
            role="tab">
            Feedbacks
          </a>
      </li>
    
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>  
    </ul>
  </div>
</div>
<div class="card text-center mb-3" id="slot-empty">
  <div class="card-body">
    <div class="d-flex flex-column align-items-center justify-content-center vh-50">
      <h5 class="card-text">No Feedbacks Yet !</h5>
      <img src="{{ asset('images/default/feedback.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
    </div>  
    <a href="{{ route('student.course.projects.project_upload', $row->id) }}" class="btn btn-primary waves-effect waves-light"> 
      Upload Project <i class="ti ti-chevron-right me-1"></i>
    </a>
  </div>
</div>
<div class="row invoice-preview mt-3">
  <div class="col-md-4 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="d-flex">
            <div>Detail</div>
          </div>
          <div class="d-flex">
            <a href="javascript:void(0);" class="btn rounded-pill btn-icon btn-outline-secondary d-inline-flex waves-effect">
              <span class="ti ti-chevron-left"></span>
            </a> 
            <p class="mt-2 mx-2 text-black">1/3</p>
            <a href="" class="btn rounded-pill btn-icon btn-outline-primary d-inline-flex waves-effect">
              <span class="ti ti-chevron-right"></span>
            </a>
          </div>
        </div>
        <div class="p-2">
          <div class="alert-primary card shadow-none">
            <span><h6 class="alert-heading mt-2 ms-3">Remember the points mentioned in the class and then design the project.</h6></span>
            <div class="d-flex flex-md-row justify-content-md-between">
              <div class="ms-3 mb-2">1 d ago</div>
            </div>       
          </div>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
          <a href="{{ route('student.course.projects.project_upload', $row->id) }}" class="btn btn-primary waves-effect waves-light"> 
            Upload Again <i class="ti ti-chevron-right me-1"></i>
          </a>
        </div>      
      </div>
    </div>
  </div>
  <div class="col-md-8 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="gap-1 d-flex mb-2">
          <button class="btn btn-primary rounded-pill">project.pdf</button>
          <button class="btn btn-label-primary rounded-pill">project.xls</button>
          <button class="btn btn-label-primary rounded-pill">project.jpg</button>
          <button class="btn btn-label-primary rounded-pill">project.doc</button>
          <button class="btn btn-label-primary rounded-pill">project.png</button>
        </div>
        <div class="d-flex justify-content-between">   
          <div class="d-flex">
            <div>project.pdf</div>
          </div>
          <div class="d-flex">
            <a href="javascript:void(0);" class="btn rounded-pill btn-icon btn-outline-secondary me-2 d-inline-flex waves-effect">
              <span class="ti ti-chevron-left"></span>
            </a> 
            <a href="" class="btn rounded-pill btn-icon btn-outline-primary d-inline-flex waves-effect">
              <span class="ti ti-chevron-right"></span>
            </a>
          </div>
        </div>
        <div class="p-2">
          <div class="alert-primary card shadow-none">
            <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Theresa Webb" 
                class="rounded-circle me-3" 
                style="object-fit: cover;">       
          </div>
        </div>    
      </div>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h4 id="offcanvasEndLabel" class="offcanvas-title">Metempshycosis</h4>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <p class="fw-light mb-1 mt-xxl-n4 mx-4">6 Group Members</p>

  <div class="offcanvas-body mx-0 flex-grow-0">        
    <div class="card-datatable table-responsive" data-ajax-url="">
      <table class="datatables-ajax border table display nowrap">
        <thead>
          <tr>
            <th class="w-60">Student Name</th>
            <th>Email</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Theresa Webb" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Theresa Webb</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">theresa.webb@organization.com</td>
          </tr>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Leslie Alexander" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Leslie Alexander</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">
              leslie.alexander@organization.com
            </td>
          </tr>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Eleanor Pena" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Eleanor Pena</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">eleanor.pena@organization.com</td>
          </tr>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Marvin McKinney" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Marvin McKinney</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">marvin.mckinney@organization.com</td>
          </tr>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Floyd Miles" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Floyd Miles</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">
              floyd.miled@organization.com
            </td>
          </tr>
          <tr>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="Kristin Watson" 
                class="rounded-circle me-3" 
                style="width: 20px; height: 20px; object-fit: cover;">
              <div>
                <div>Kristin Watson</div>
                <small class="text-muted">KHD7S6</small>
              </div>
            </td>
            <td class="text-primary">kristin.watson@organization.com</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/project_upload.js?v=".time())}}'></script>
@endsection
