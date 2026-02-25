@extends(view_admin.'/layouts.master')

@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))

@section('title',__('adminstaticword.assign').' '. __('adminstaticword.student'))
@section('body')



<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.assign') }} {{ __('adminstaticword.student') }}</h5>

    </div>
  </div>
</div>



<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.name') }}</th>
          <th>{{ __('adminstaticword.program') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.assign') }} {{ __('adminstaticword.student') }}</th>
          <th class="text-center">Student to be added</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.student_registration')}}",
    ajaxUrl = "{{route('student-registration.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}",
    temp_register_url = "{{route('student-registration.temp_student_registration')}}"
    ;
   
</script>
<script src='{{asset(theme."assets/page/final_assign_student_course.js?v=".time())}}'></script>
@endsection