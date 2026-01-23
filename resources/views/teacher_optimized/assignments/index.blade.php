@extends(theme_teacher.'/layouts.master')
@section('title', __('adminstaticword.Assignments'))
@section('stylesheets')
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Assignment')}}</h5>
      <div class="col-md-6"></div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
 <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item active">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
             <div class="col-md-3 mb-3">
                <div class="form-group">
                  <select id="term_id" data-id="id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
                    <option value="">Term</option>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
               <div class="col-md-3 mb-3">
                <div class="form-group">
                  <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Course">
                    <option value="">Course</option>
                    @foreach($courses as $course)
                    <option value="{{$course->id}}" {{($course->id==$course_id) ? 'selected' : ''}}>{{$course->title}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="form-group">
                  <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Section">
                    <option value="">Section</option>
                  </select>
                </div>
              </div>
            <div class="col-md-3">
              <select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                <option value="">Sort By</option>
                <option value="id_desc">Relevance</option>
                <option value="date_asc">Date (Old to Recent)</option>
                <option value="date_desc">Date (Recent to Old)</option>
              </select>
            </div>
            <div class="col-md-3">
              <select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
                <option value="">All Statuses</option>
                <option value="on">Published</option>
                <option value="off">Draft</option>
              </select>
            </div>
            <!-- <div class="col-md-3">
              <select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
                <option value="">All Statuses</option>
                <option value="c">Published</option>
                <option value="i">Unpublished</option>
                <option value="p">In Progress</option>
              </select>
            </div> -->
            <div class="col-md-3 mb-3">
              <input type="text" name="exam_name" id="exam_name" value="" placeholder="Assignment Name" class="form-control">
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

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('teacher.assignments')}}" data-page="{{ __('adminstaticword.Assignment') }}">
    <table class="datatables-ajax table display nowrap">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Exam') }}</th>
          <th>{{ __('adminstaticword.Schedule') }}</th>
          <th>{{ __('adminstaticword.Due') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Submitted') }}</th>
          <th>{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Submitted') }}</th>
          <th>{{ __('adminstaticword.reviewed') }}</th>
          <th>{{ __('adminstaticword.Pending') }} {{ __('adminstaticword.review') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Result') }}</th>
          <th>{{ __('adminstaticword.Marks') }}</th>
          <th >{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
@endsection

@section('scripts')
  <script src='{{asset(theme."assets/page/teacher/assignments.js?v=".time())}}'></script>
@endsection