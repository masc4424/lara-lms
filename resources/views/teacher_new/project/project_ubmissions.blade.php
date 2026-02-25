@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">{{$row->title}}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">Projects</a>
</li>
@endsection
@section('title', 'Submissions')
@section('stylesheets')
<style>
.fs-tiny {
  font-size: 30% !important;
}
</style>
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

<div class="row">
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-header d-flex">
        <a href="{{ route('teacher.course.projects', $row->id) }}" class="waves-effect waves-light text-muted"><i class="fa-solid fa-arrow-left"></i></a> 
        <span class="ms-2">Group Project I</span>
      </h5>
    </div>
  </div>
</div>

<div class="col-xl-12 mb-2">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{ route('teacher.course.project_submissions', $row->id) }}" 
           class="nav-link {{ Request::segment(5) === 'project_submissions' ? 'active' : '' }}" 
           role="tab">
            You
        </a>
      </li>
      <li class="nav-item">
          <a href="{{ route('teacher.course.project_submissions_mentor', $row->id) }}" 
            class="nav-link {{ Request::segment(5) === 'project_submissions_mentor' ? 'active' : '' }}" 
            role="tab">
              Mentor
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

<div class="row">
  <div class="col-md mb-4 mb-md-2">
    <div class="accordion mb-3" id="accordionExample">
      @for($j=1; $j<=4; $j++)
      <div class="card accordion-item @if($j==1) active @endif">
        <h2 class="accordion-header" id="heading{{$j}}">
          <button
            type="button"
            class="accordion-button d-flex align-items-center"
            data-bs-toggle="collapse"
            data-bs-target="#accordion{{$j}}"
            aria-expanded="true"
            aria-controls="accordion{{$j}}">
            <span class="me-2">Section {{NUMTOALPHACAP[$j]}}</span> <i class="ti ti-circle-filled fs-tiny"></i> <span class="ms-2">8 Groups of 6 students</span>
          </button>
        </h2>
        <div id="accordion{{$j}}"
          class="accordion-collapse collapse  @if($j==1) show @endif"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
              <div class="accordion">
                <div class="d-flex mb-2">                
                  <div>
                    <div class="d-flex col-md-3 border border-label-light mt-2 rounded-3 border-3 w-px-200 bg-white">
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
                  </div>

                  
                  <div class="text-end w-100">
                    <a href="" class="btn btn-primary btn-sm">Send to mentor <i class="ti ti-chevron-right"></i></a>
                  </div>
                </div>
                @for($i=1; $i<=8; $i++)
                <div class="accordion-item border card">
                  <div class="accordion-header d-flex justify-content-md-between py-2 me-3">
                    <div>
                      <input type="checkbox" name="groups[]" value="Group " class="form-check-input ms-3" id="group">
                      <a href="#" class="ms-1"><span>Group {{$i}}</span></a>
                      <i class="ti ti-circle-filled fs-tiny ms-1"></i>
                      @if($i==1 ||$i==2 || $i==5 || $i==6)
                        <span class="badge bg-label-warning ms-2">Unchecked</span>
                      @elseif($i==3 || $i==8)
                        <span class="badge bg-label-success ms-2">Checked</span>
                      @else
                        <span class="badge bg-label-danger ms-2">Not Submitted</span>
                      @endif
                    </div>
                    <div>
                    @if($i==1 || $i==5)
                      <a href="{{route('teacher.course.projects.evaluation', $row->id)}}" class="btn btn-primary btn-sm waves-effect">Check</a>
                    @elseif($i==2 || $i==6)
                      <i class="fa-solid fa-circle-exclamation text-warning me-1"></i><a href="{{route('teacher.course.projects.evaluation', $row->id)}}" class="btn btn-primary btn-sm waves-effect">Check</a>
                    @elseif($i==3 || $i==8)
                      <a href="{{route('teacher.course.projects.evaluation', $row->id)}}" class="btn btn-label-primary btn-sm waves-effect">Re-check</a>
                    @else
                      <button type="button" class="btn btn-secondary btn-sm waves-effect">Check</button>
                    @endif
                      
                    </div>
                  </div>
                </div>
                @endfor
              </div>
          </div>
        </div>
      </div>
      @endfor
    </div>
  </div>
</div>
@endsection

@section('scripts')

@endsection