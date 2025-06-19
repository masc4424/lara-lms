@extends(view_teacher.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="{{ route('teacher.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
        <span class="mt-3">
            @if(permissionCheck(['teacher_view_exit_survey_response','All Permission'])) 
                <a href="" class="bg-label-success p-2 rounded-2 me-3">
                    <i class="ti ti-hand-move me-1"></i><small>View Responses</small>
                </a>
            @endif
            @if(permissionCheck(['teacher_view_exit_survey_download_response','All Permission'])) 
                <a href="" class="bg-label-primary p-2 rounded-2 me-3">
                    <i class="ti ti-download me-1"></i><small>Download</small>
                </a>
            @endif
            @if(permissionCheck(['teacher_create_exit_survey','All Permission'])) 
                <a href="" class="bg-label-primary p-2 rounded-2">
                    <i class="ti ti-pencil me-1"></i><small>Edit</small>
                </a>
            @endif
        </span>
        
       
    </span>  
    <p class="px-3 ms-4">Media & Communication  &bull;  <small>Expiring in 3 days</small> </p>
</div>

<div class="card border-1 rounded-3">
    <table class="table text-center align-middle">
        <thead>
            <tr>
                <th class="text-start">QUESTION</th>
                <th>UNSURE (1)</th>
                <th>VERY WEAK (2)</th>
                <th>WEAK (3)</th>
                <th>STRONG (4)</th>
                <th>VERY STRONG (5)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-start">Did you enjoy the course ?</td>
                @for ($i = 1; $i <= 5; $i++)
                    <td><input type="radio" name="q1" value="{{ $i }}"></td>
                @endfor
            </tr>
            <tr>
                <td class="text-start">Did this course impact your understanding of the subject overall ?</td>
                @for ($i = 1; $i <= 5; $i++)
                    <td><input type="radio" name="q2" value="{{ $i }}"></td>
                @endfor
            </tr>
            <tr>
                <td class="text-start">Did the course content connect with your goals, interests, or prior knowledge?</td>
                @for ($i = 1; $i <= 5; $i++)
                    <td><input type="radio" name="q3" value="{{ $i }}"></td>
                @endfor
            </tr>
            <tr>
                <td class="text-start">Will you recommend this course to a friend ?</td>
                @for ($i = 1; $i <= 5; $i++)
                    <td><input type="radio" name="q4" value="{{ $i }}"></td>
                @endfor
            </tr>
        </tbody>
    </table>
</div>




@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/exit_survey_setting.js")}}'></script>
@endsection
