@extends(view_admin.'/layouts.master')
@section('title', 'Examinations Report')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('reports.examinations')}}">Reports & Analytics</a>
</li>
@endsection
@section('body')

<div class="accordion stick-top accordion-bordered" id="courseContent">
  <div class="accordion-item mb-1 {{request()->_token ? 'Active' : ''}}">
    <div class="accordion-header" id="headingTwo">
      <button
        type="button"
        class="bg-lighter rounded-0 accordion-button {{request()->_token ? 'collapsed' : ''}}"
        data-bs-toggle="collapse"
        data-bs-target="#chapterTwo"
        aria-expanded="{{request()->_token ? 'true' : 'false'}}"
        aria-controls="chapterTwo">
        <span class="d-flex flex-column">
          <span class="h5 mb-1">Advance Search</span>
        </span>
      </button>
    </div>
    <div id="chapterTwo" class="accordion-collapse {{request()->_token ? 'collapsed show' : 'collapse'}} m-2" data-bs-parent="#courseContent">
      <form action="{{ route('reports.exam.attendence',$examination_id) }}" method="GET" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="row">
          <div class="col-12">
            <div>
              <div class="row m-2">
                <div class="col-md-4">
                  <input type="text" id="mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="15"  value="{{request()->mobile }}"/>
                </div>
                <div class="col-md-4">
                  <input type="text" id="name" class="form-control" placeholder="Enter Name" name="name" value="{{ request()->name }}" />
                </div>
                <div class="col-md-4">
                  <select id="status" class="form-control select2" name="status">
                    <option value="">Select Status</option>
                    <option value="a" {{ request()->status == 'a' ? 'selected' : '' }}>Absent</option>
                    <option value="c" {{ request()->status == 'c' ? 'selected' : '' }}>Present</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <a href="{{ route('reports.exam.attendence',$examination_id) }}" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Student ID</th>
          <th>Student Name</th>
          <th>Email</th>
          <th>Program</th>
          <th>Semester</th>
          <th>Exam Name</th>
          @if($exam_type != 'a' && $exam_type != 'q')
          <th>Duration</th>
          @endif
          <th>Exam Schedule From</th>
          <th>Exam Schedule End</th>
          <th>Student Start Time</th>
          <th>Student End Time</th>
          <th>Upload Answer Sheet</th>
          <th>Attempt Status</th>
          @if($exam_type != 'a' && $exam_type != 'q')
          <th>Invigilator Name</th>
          <th>Invigilator Email</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{ $value->{'Student ID'} }}</td>
          <td>{{ $value->{'Student Name'} }}</td>
          <td>{{ $value->{'Email'} }}</td>
          <td>{{ $value->program }}</td>
          <td>{{ $value->semester }}</td>
          <td>{{ $value->{'Exam Name'} }}</td>
          @if($exam_type != 'a' && $exam_type != 'q')
          <td>{{ $value->{'Duration'} }} mins</td>
          @endif
          <td>{{ $value->{'Exam Shedule From'} ? date('Y-m-d H:i:s', strtotime($value->{'Exam Shedule From'})) : '--' }}</td>
          <td>{{ $value->{'Exam Shedule End At'} ? date('Y-m-d H:i:s', strtotime($value->{'Exam Shedule End At'})) : '--' }}</td>
          <td>{{ $value->{'Student Start'} ? date('Y-m-d H:i:s', strtotime($value->{'Student Start'})) : '--' }}</td>
          <td>{{ $value->{'Student End Time'} ? date('Y-m-d H:i:s', strtotime($value->{'Student End Time'})) : '--' }}</td>
          <td>
            <span class="badge {{ $value->{'Upload Answer Sheet'} == 'Yes' ? 'bg-label-success' : 'bg-label-warning' }}" 
                  data-export-value="{{ $value->{'Upload Answer Sheet'} }}">
              {{ $value->{'Upload Answer Sheet'} }}
            </span>
            <!-- Hidden span for export -->
            <span class="d-none export-text">{{ $value->{'Upload Answer Sheet'} }}</span>
          </td>
          <td>
            <span class="badge {{ $value->{'Attemp Exam'} == 'Present' ? 'bg-label-success' : 'bg-label-danger' }}" 
                  data-export-value="{{ $value->{'Attemp Exam'} }}">
              {{ $value->{'Attemp Exam'} }}
            </span>
            <!-- Hidden span for export -->
            <span class="d-none export-text">{{ $value->{'Attemp Exam'} }}</span>
          </td>
          @if($exam_type != 'a' && $exam_type != 'q')
          <td>{{ $value->{'Invigilator Name'} }}</td>
          <td>{{ $value->{'Invigilator Email'} }}</td>
          @endif
        </tr>
        @endforeach 
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script>
  var title = '{{$title}}';
  var columns = [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection