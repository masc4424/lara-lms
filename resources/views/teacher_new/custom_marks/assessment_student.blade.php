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
<div>
  <div class="d-flex justify-content-between gap-4 mb-3">
    <div>
      <div class="d-flex justify-content-start gap-2">
        <a href="{{route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid])}}">
          <i class="fa fa-arrow-left my-2 text-muted"></i> 
        </a>
        <div class="">
          <h4 class="mb-0">{{ $custom_name }}</h4>
          <small class="text-muted">{{$course_title}}</small>
        </div>
      </div>
    </div>
    <div class="d-flex gap-3">
      @if(permissionCheck(['under_development','All Permission']))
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
      @endif
      @if(permissionCheck(['teacher_custom_marks_bulk_upload','All Permission']))
        <a href="javascript:(0)" class="btn btn-primary waves-effect waves-light h-75"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} upload marks</a>
      @endif
    </div>
  </div>
</div>
<form id="validation-form" method="post" action="{{route('teacher.custom-marks.individualMarksUpdate')}}" enctype="multipart/form-data">
  {{ csrf_field() }} 
  <input type="hidden" name="course_id" value="{{$cid}}">
  <input type="hidden" name="gc_marking_scheme_header_id" value="{{$mshid}}">
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th class="w-50">Student</th>          
          <th class="w-20">Enter Marks</th>
        </tr>
      </thead>
      <tbody>
        @if(isset($gd_student_list) && !empty($gd_student_list))
          @foreach ($gd_student_list as $students)
            <tr>
              @foreach ($students as $value)
                @if ($value->nevigate_type == 'stu')
                  @php
                    $studen_info = explode('|', $value->igd_get_score);
                  @endphp
                  <td>{{$studen_info[0]}}</td>
                @endif

                @if($value->nevigate_type == 'c' && $value->tran_gc_marking_scheme_id == $marking_scheme->tran_gc_marking_scheme_id)
                <td>

                  <div class="input-group" >
                    <input type="number" name="custom_score[{{$value->user_id}}][{{$value->tran_gc_marking_scheme_id}}][]" class="form-control" value="{{$value->igd_get_score}}" placeholder="0"  min="0" max="{{$value->weightage}}" oninput="this.value = this.value.replace(/^0+/, '0').replace(/[^0-9]/g, '');" required/>
                    <span class="input-group-text">/{{$value->weightage}}</span> 
                  </div>
                  
                </td>
                @endif


              @endforeach
              
            </tr>
          @endforeach
        @endif
      </tbody>
    </table>
  </div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4">
  <a href="{{ route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid]) }}" class="btn btn-label-danger">Cancel</a>
  @if(permissionCheck(['teacher_custom_marks_update','All Permission']))
    <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light">Save</button>
  @endif
</div>
</form>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/assessment_student.js")}}'></script>
@endsection