@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.assignments')}}" class="text-black">{{ __('adminstaticword.Assignment')}}</a>
</li>
@endsection
@section('title',$exam_details->name)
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
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div>
        <h5 class="card-header">{{$exam_details->name}}</h5>
        <p class="text-muted mt-1">{{$exam_details->title}} <i class="ti ti-point-filled fs-6"></i> {{(int)$exam_details->total_marks}} Marks <i class="ti ti-point-filled fs-6"></i> Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}</p>
      </div>
      
      <div><span class="badge bg-label-warning">{{$result_details->total_student_result_publish}}/{{$exam_details->total_student}} Marked</span></div>
      @if($exam_details->result_process_status != 'c' && now() > $exam_details->end_at && $exam_details->total_student_give_exam > 0 && $result_details->total_student_result_publish == $exam_details->total_student_give_exam)
      <div>
        <form method="post" action="{{route('teacher.assignments.publish_result')}}">
          {{csrf_field()}}
          <input type="hidden" name="examination_id" value="{{$exam_details->examination_id}}"/>
          <button type="submit" class="btn btn-success">Publish result</button>
        </form>
      </div>
      @elseif($exam_details->result_process_status != 'c')
      
      <div><button class="btn btn-secondary"><i class="ti ti-info-circle ti-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Ummarked assignments found" data-bs-original-title="Ummarked assignments found"></i> Publish result</button></div>
      @endif
    </div>
  </div>
</div>

<div class="row justify-content-center1">
  <div class="col-md-2 mb-4">
    <select id="sort_by" name="sort_by" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Sort By">
      <option value="">Sort By</option>
      <option value="name_asc">Name -- A to Z</option>
      <option value="name_desc">Name -- Z to A</option>
      <option value="score_asc">Score -- Low to High</option>
      <option value="score_desc">Score -- High to Low</option>
    </select>
  </div>
  <div class="col-md-2 mb-4">
    <select id="section" name="section" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Section (All)">
      <option value="">Section (All)</option>
      @foreach($sections as $section)
      <option value="{{$section->section_id}}">{{$section->name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2 mb-4">
    <select id="status" name="status" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Status">
      <option value="">Status</option>
      <option value="m">Marked</option>
      <option value="um">Unmarked</option>
      <option value="im">In Progress</option>
      <option value="ns">Not Submitted</option>
    </select>
  </div>
</div>

<div class="d-inline-flex bg-light rounded overflow-hidden mb-3">
  <button type="button" class="btn-sm px-4 py-2 text-white border-none rounded-0 active" id="list-view">
    <i class="tf-icons ti ti-list"></i>
  </button>

  <button type="button" class="btn-sm px-4 py-2 text-primary bg-white border-none rounded-0" id="stack-view">
    <img src="{{ asset('images/icons/13.png') }}" alt="certificate" class="img-fluid w-100">
  </button>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th class="w-px-150">{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Total') }}</th>
          <th>{{ __('adminstaticword.Calculated') }}</th>
          <th>
            <a href="javascript:void(0);" class="form-open" data-action="{{route('teacher.assignments.question_view')}}" data-title="Question 1">
              Q1
            </a>
          </th>
          <th><a href="javascript:void(0)">Q2</a></th>
          <th><a href="javascript:void(0)">Q3</a></th>
          <th><a href="javascript:void(0)">Q4</a></th>
          <th><a href="javascript:void(0)">Q5</a></th>
          <th><a href="javascript:void(0)">Q6</a></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <div class="d-flex align-items-center w-px-150">
              <img src="{{ asset('images/default/user.png') }}" alt="Avatar" class="rounded-circle me-2" width="32" height="32">
              <div>
                <strong>Aman Verma</strong><br>
                <small class="text-muted">ATC001</small>
              </div>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>0/80</td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
          <td>
            <div class="input-group w-px-100">
              <input type="text" class="form-control form-control-sm" placeholder="0">
              <span class="input-group-text">/15</span>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Score') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/edit_assignment_student.js?v=".time())}}'></script>
@endsection