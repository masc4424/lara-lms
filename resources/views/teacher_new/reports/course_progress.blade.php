@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.CourseProgress'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')



@if(Session::has('success'))

<input type="text" name="satyajit" value="{{$arravar}}">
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
      <h5 class="card-header">{{__('adminstaticword.Student')}} {{__('adminstaticword.CourseProgress')}}</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.course_progress')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" data-id="id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course">
        <option value="">Course</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>

@php
$arravar = [0,1,2,3,4,5];
@endphp
@if(!empty($per_formance))



<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>

          @php
          $sl=1;
          @endphp
          @foreach($per_formance[0] as $key=>$value)

          @if($sl < 4)

            <th>{{$value}}</th>
            @php
            $sl = $sl+1;
            @endphp
          @else

            <th>{{$value}} (%)</th>
          
          @endif  


          @endforeach
          
      
        </tr>
      </thead>
      <tbody>

        @php
        array_splice($per_formance, 0, 1);
        @endphp

        
          @foreach($per_formance as $key=>$value)
          <tr>
            @foreach($value as $key1=>$value1)
            
              <td>{{$value1}}</td>

           
            @endforeach  

          </tr>  

          @endforeach
          
      
      


      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No Course Progress report lined up!</h5>
    <p class="card-text">Please select a Term & Course to view your course progress reports !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>

  var columns_array = '{{ json_encode($arravar) }}';
  var columns = jQuery.parseJSON( columns_array );
  console.log(columns);
  console.log(columns_array);

</script>
<script src='{{asset(theme."assets/page/teacher/report_course_progress.js?v=".time())}}'></script>
@endsection

