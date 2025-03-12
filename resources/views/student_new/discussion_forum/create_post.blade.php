@extends(view_student.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('student.discussion_forum.index') }}" class="text-black">Discussion Forum</a>
</li>
@endsection
@section('title', 'New')


@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />

@endsection

@section('body')
@if(Session::has('success') || Session::has('error'))
    @if(Session::has('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-success me-2">
                <i class="ti ti-check ti-sm"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-danger me-2">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif
<div class="mb-3">
    <span class="text-body d-flex">
        <a href="{{ route('student.discussion_forum.index') }}">
            <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-2">
        </a>
        <h5 class="mb-2">New Discussion Post</h5>
    </span>  
</div>

<form action="{{ route('student.discussion_forum.create') }}" id="validation-form" method="POST" entype="multipart/formdata">
  @csrf
  <div class="card mb-3" id="tab1Content">
      <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter here">
                                          
            </div>
            <div class="col-md-6 mb-3">
                <label for="topic" class="form-label">Topic(s) <span class="text-danger">*</span></label>
                <input type="text" name="topic" id="topic" class="form-control">
                                        
            </div>
            <div class="mb-3 col-md-6">
              <label class="form-label" for="detail">Description</label>
              <textarea class="form-control" id="description" name="description" rows="10" placeholder="Start writing here..."></textarea>
            </div>
            <div class="col-md-6 mt-3">
              <div class="dropzone needsclick p-0" id="dropzone-multi">
                <div class="dz-message needsclick text-black fs-5">Drop an image here or click to upload
                  <span class="note needsclick"></span>
                </div>
                <div class="fallback">
                  <input name="file" id="img" type="file"/>
                </div>
              </div> 
            </div>
          </div>
      </div>
  </div>
  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('student.discussion_forum.index') }}" class="btn bg-label-danger">Cancel</a>

      <button type="submit" class="btn btn-primary">Post</button>
  </div>
</form>

            
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.js")}}'></script>
 
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/student/discussion_forum.js?v=".time())}}'></script>
  <script>
        var likeRoute = "{{ route('student.discussion_forum.like') }}";
        var deleteRoute = "{{ route('student.discussion_forum.delete') }}";
   </script>
    <script>
      const input = document.querySelector('#topic');
      new Tagify(input);
      
    </script>
@endsection

