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
            class="nav-link {{ Request::segment(5) === 'project_feedbck' ? 'active' : '' }}" 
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
<h6 class="mt-3">PROJECT BRIEF</h6>
<div class="card mb-4">
  <div class="card-body">
    <p>Metempsychosis, or the transmigration of souls, explores the philosophical and spiritual concept of the soul's journey through successive lives or forms. This project delves into its interpretations across cultures, examining its impact on literature, religion, and ethical perspectives. The study aims to provide insights into how this belief shapes identity and morality over time. 
      The submission includes a detailed analysis, cultural case studies, and reflections on the impact of this concept on modern philosophical discourse.</p>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="d-flex gap-2">
      <i class="ti ti-file-plus"></i>
      <h6>FILE</h6>
    </div>
    <div class="card mb-4">
      <div class="card-body">
        <div class="col-12">
          <div class="dropzone needsclick" id="dropzone-multi">
            <div class="dz-message needsclick text-black fs-5">Drop files here or click to upload
              <span class="note needsclick">Only 1 file allowed</span>
            </div>
            <div class="fallback">
              <input name="file" type="file"/>
            </div>
          </div> 
        </div>

        
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="d-flex gap-2">
      <i class="ti ti-link"></i>
      <h6>FILE LINK</h6>
    </div>
    <div class="card mb-4">
      <div class="card-body">
        <div class="col-12">
          <div class="col-md-12">
            <label for="title" class="form-label">Display name</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Enter here" value="">
          </div>
          <div class="col-md-12 mt-2">
            <label for="title" class="form-label">link</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Paste a file url here" value="">
            <small class="text-muted">This can be a google drive or any other link of your project.</small>
          </div>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="d-flex justify-content-end">
  <button type="reset" class="btn btn-label-danger me-2">Cancel</button>
  <a href="{{route('student.course.projects',$row->id)}}" type="submit" class="btn btn-primary">Submit</a>
</div>

<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h4 id="offcanvasEndLabel" class="offcanvas-title">Metempshycosis</h4>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <p class="fw-light mb-1 mt-xxl-n4 mx-4">6 Group Members</p>

  <div class="offcanvas-body mx-0 flex-grow-0">   
    <div class="d-flex col-md-3 border border-label-light mt-2 rounded-3 border-3 w-px-200 bg-white mb-2">
      <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="avatar mt-1">  
          @php
            $instructorName = 'Ananya Srivastava';
            $shortName = strtoupper(substr($instructorName, 0, 1));
            $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
          @endphp
          <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
              {!! $imagePath !!}
          </div>     
        </div>
      </a>
      <div class="mt-1">
        <small class="text-muted">MENTORED BY</small>                    
        <p class="mb-0">{{ $instructorName }}</p>
      </div>
    </div>     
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
