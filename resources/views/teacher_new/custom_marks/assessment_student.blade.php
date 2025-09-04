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
                <a href="{{route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid, 'sid' => $sid, 'up_id' => $up_id])}}">
                    <i class="fa fa-arrow-left my-2 text-muted"></i>
                </a>
                <div class="">
                    <h4 class="mb-0">{{ $custom_name }}</h4>
                    <small class="text-muted">{{$course_title}}</small>
                </div>
            </div>
        </div>
        <div class="d-flex gap-3">
            <div>
                @if(!empty($active_section->section_id))
                <select id="course_section" class="form-select select2" data-allow-clear="false" data-placeholder="">
                    @foreach($course_sections as $key => $course_user)
                    <option 
                        value="{{route('teacher.custom-marks.assesment_student', [$cid, $mshid, $msid, $course_user->section_id, $course_user->university_program_id])}}" 
                        @if($active_section->section_id == $course_user->section_id && $active_section->university_program_id == $course_user->university_program_id) 
                            selected      
                        @endif>
                        {{$course_user->name}} - {{$course_user->section_name}} ({{(int)$course_user->total_student}})
                    </option>
                    @endforeach
                </select>
                @endif
            </div>
            {{-- @if(permissionCheck(['teacher_custom_marks_bulk_upload','All Permission']))
            <a href="javascript:(0)" class="btn btn-primary waves-effect waves-light h-75">
                <i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} upload marks
            </a>
            @endif --}}
        </div>
    </div>
</div>

<form id="validation-form" method="post" action="{{route('teacher.custom-marks.individualMarksUpdate')}}" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="course_id" value="{{$cid}}">
    <input type="hidden" name="gc_marking_scheme_header_id" value="{{$mshid}}">
    <input type="hidden" name="section_id" value="{{$sid}}">
    <input type="hidden" name="university_program_id" value="{{$up_id}}">
    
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
                        @foreach ($gd_student_list as $student)
                        <tr>
                            <td>{{$student->student_name}}</td>
                            <td>
                                <div class="input-group">
                                    <input type="number"
                                        name="custom_score[{{$student->id}}][{{$marking_scheme->tran_gc_marking_scheme_id}}][]"
                                        class="form-control"
                                        value="{{$student->get_score ?? 0}}"
                                        placeholder="0"
                                        min="0"
                                        max="{{$marking_scheme->weightage}}"
                                        oninput="this.value = this.value.replace(/^0+/, '0').replace(/[^0-9]/g, '');"
                                    />
                                    <span class="input-group-text">/{{$marking_scheme->weightage}}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2" class="text-center">No students found for this section and program.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid, 'sid' => $sid, 'up_id' => $up_id]) }}" class="btn btn-label-danger">Cancel</a>
        @if(permissionCheck(['teacher_custom_marks_update','All Permission']))
        <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light">Save</button>
        @endif
    </div>
</form>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/assessment_student.js")}}'></script>
@endsection