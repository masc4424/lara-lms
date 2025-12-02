@extends(view_admin.'/layouts.master')
@section('title', 'Course Teachers')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Course Teachers</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.course_teachers')}}" enctype="multipart/form-data">
  
  
<div class="col-md-3 mb-2">
  <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}"  data-allow-clear="true" data-placeholder="Select Term" style="width:100%" >
    <option value="">Select Term</option>
    @foreach($terms as $key=>$value)
    <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
    @endforeach
  </select>
</div>
<div class="col-md-3 mb-2">
  <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select Semester" style="width:100%">
    <option value="">Select {{ __('adminstaticword.Semester') }}</option>
  </select>
</div>
  
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Course Name</th>
          <th>Assigned Teachers</th>
        </tr>
      </thead>
      <tbody>
        @foreach($report_data as $r_data)
        @php
        $assign_teachers = '';
        
        // Check if instructor_images exists and is not empty
        if(!empty($r_data->instructor_images)) {
          $instructor_array_all = explode(',',$r_data->instructor_images);
          $valid_instructors = false;
          
          $assign_teachers = '<div class="d-flex align-items-center avatar-group gap-1 user-name">';
          
          foreach($instructor_array_all as $instructor_image_withname) {
            $instructor_data = explode('|',$instructor_image_withname);
            if(isset($instructor_data[1]) && !empty(trim($instructor_data[0]))) {
              $valid_instructors = true;
              $assign_teachers .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="'.$instructor_data[0].'" data-bs-original-title="'.$instructor_data[0].'">';

              if(!empty($instructor_data[1]) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$instructor_data[1]))
              {
                $assign_teachers .= '<img src="'.App\Helpers\ImageHelper::file_get_path('profile_img/'.$instructor_data[1]).'" alt="'.$instructor_data[0].'" class="rounded-circle pull-up">';
              }
              else
              {
                $assign_teachers .= '<img src="'.Avatar::create(trim($instructor_data[0]))->toBase64().'" alt="'.$instructor_data[0].'" class="rounded-circle pull-up" id="uploadedAvatar">';
              }
              $assign_teachers .= '</div>';
            }
          }
          
          $assign_teachers .= '</div>';
          
          // If no valid instructors were found, set to dash
          if(!$valid_instructors) {
            $assign_teachers = '-';
          }
        } else {
          // If instructor_images is empty or null, set to dash
          $assign_teachers = '-';
        }
        @endphp
        <tr>
          <td>{{$r_data->title}} ({{$r_data->course_code}})</td>
          <td>
            {!!$assign_teachers!!}
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/report_course_teachers.js?v=".time())}}'></script>
@endsection