@extends(view_admin.'/layouts.master')


@section('parent_title', 'Online ' . __('adminstaticword.Examination') . ' ' . __('adminstaticword.Centre'))
@section('parent_url', $parent_url)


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
@if(Session::has('error'))
<div class="alert alert-danger">
    {{Session::get('error')}}
</div>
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-center justify-content-start flex-md-row flex-column gap-1 mb-3">
      <a href="{{ route('exam_setup') }}"><i class="fas fa-arrow-left text-muted"></i></a>
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>


<div class="row g-2 mb-2">
        <!-- <div class="col-md-2 mb-2">
          <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
            <i class="ti ti-eye me-1"></i>Show Report
          </button>
        </div> -->
        <div class="accordion mt-2" id="accordionExample">
          <div class="card accordion-item">
            <h2 class="accordion-header" id="headingTwo">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo"
                aria-expanded="true"
                aria-controls="accordionTwo">
                Advance Search
              </button>
            </h2>
            <div
              id="accordionTwo"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo"
              data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <div class="row justify-content-center1">

                
                  <div class="col-md-3">
                    <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select School Type" style="width:100%">
                      <option value="">Select School Type</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-3">
                    <select id="section_id2" name="section_id2" class="form-select select2 " data-allow-clear="true" data-placeholder="Select Section" style="width:100%">
                    
                      <option value="">Select Section</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-3">
                    <select id="section_id3" name="section_id3" class="form-select select2 " data-allow-clear="true" data-placeholder="Select Stream" style="width:100%">
                    
                      <option value="">Select Stream</option>
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" >{{$section->name}}</option>
                      @endforeach
                    </select>
                  </div>

              

                                  
                 
               
                 
                </div>
                <div class="justify-content-center mt-3 text-center">
                  <a href="" class="btn btn-label-primary waves-effect">
                    Reset
                  </a>
                  <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<form id="validation-form" method="post" action="{{route('exam_setup.RemoveAttendanceInCenterNew',$examination_id)}}" enctype="multipart/form-data" novalidate="novalidate">
@csrf
<div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
            <div class="card-datatable table-responsive">
              <table class="datatables-ajax table">
                <thead>
                  <tr>
                    <th></th>
                    <th></th>
                    <th>{{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Email') }}</th>
                    <th>Action</th>
                  </tr>
                </thead>
                
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="justify-content-right mt-4">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        Cancel
                      </button>
                    </div>
</form>

@endsection
@section('scripts')

<script>
var page = "Student",
    ajaxUrl = "{{route('exam_setup.RemoveAttendanceInCenterNew',$examination_id)}}";
   
</script>
<script src='{{asset(theme."assets/page/exam_student_already_attendance_in_center.js?v=".time())}}'></script>
@endsection  



  

