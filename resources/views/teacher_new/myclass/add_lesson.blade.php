@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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

<div class="d-block align-items-center mb-2">
  <span class="d-flex">
    <a href="{{ route('teacher.myclass.lessonplan') }}" class="text-dark me-2">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h5 class="mb-0">12th Feb, 2025 at 2:30PM</h5>
  </span>
  <span class="ms-3">
    <small>Concrete & Raw Materials</small> &bull; <small class="ms-2">Offline</small> &bull; 
    <small class="waves-light mt-2" data-bs-toggle="tooltip" data-bs-placement="right" title="2 section Section A Section B">2 sections</small>
</div>

<div class="row">
  <div class="col-md-6">
      <h6 class="mb-2">Choose a lesson plan</h6>
  </div>
  <div class="col-md-6 text-end mb-2">
      
  </div>
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <a href="#" class="text-muted mb-1"> 2 Topics still left to be covered ...</a>
                <div class="mt-3 d-flex justify-content-between">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd" class="btn bg-label-primary me-2 side_modal_open">
                      <small class="fs-tiny">View Details</small>
                    </a>
                    <a href="javascript:void(0)" class="btn btn-primary">
                      <small  class="fs-tiny">Add this lesson</small>
                    </a>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <span href="#" class="text-muted mb-1">
                  <img src="{{ asset('images/default/user.png') }}" class="avatar rounded-circle img-fluid">

                   2 Topics still left to be ...
                </span>
                <div class="mt-3 d-flex justify-content-between">
                    <a href="javascript:void(0)" aria-controls="offcanvasEnd"  data-action="{{route('teacher.course.add_lesson_modal')}}" class="btn bg-label-warning me-2 side_modal_open">
                      <small class="fs-tiny">View Details</small>
                    </a>

                    <a href="javascript:void(0)" class="btn btn-primary">
                      <small  class="fs-tiny">Add this lesson</small>
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/myclass_add_lesson.js")}}'></script>

@endsection
