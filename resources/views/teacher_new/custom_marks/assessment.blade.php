@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.custommarks'))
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
<div class="row g-2 mb-2">
  <div class="d-flex justify-content-between">
      <div class="d-flex justify-content-start gap-2">
        <a href="{{route('teacher.custom-marks.index')}}">
          <i class="fa fa-arrow-left my-2 text-muted"></i> 
        </a>
        <h4>{{$course_title}}</h4>
      </div>

      <div>
        <select id="section_id" name="section_id" class="form-select select2 filter_data" 
                data-allow-clear="true" 
                data-placeholder="Select a section" 
                data-next-url="{{route('ajax.getStudentBySection')}}" 
                data-next-id="student_id">
            <option value="">Select a section</option>
            @foreach($sections as $section)
                <option value="{{$section->section_id}}" {{ $selectedSectionId == $section->section_id ? 'selected' : '' }}>
                    {{$section->name}}
                </option>
            @endforeach
        </select>
      </div>
  </div>
  
</div>
<div>
<div class="d-flex justify-content-between gap-4 mb-3">

      
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{ route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid]) }}" data-page="{{__('adminstaticword.course')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>Assessment</th>
          <th>Status</th>
         {{-- <th>Marks Submission</th> --}}
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var marksSubmit = "{{ route('teacher.custom-marks.submit_marks') }}";
</script>
<script src='{{asset(theme."assets/page/teacher/custom_marks_assessments.js")}}'></script>
@endsection