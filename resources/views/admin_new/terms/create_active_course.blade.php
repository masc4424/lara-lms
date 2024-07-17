@extends(view_admin.'/layouts.master')

{{-- @section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))

@section('title',__('adminstaticword.student_registration')) --}}
@section('body')


@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="d-flex gap-2">
        <a class="btn btn-label-secondary waves-effect waves-light"><i class="ti ti-arrow-left me-1"></i></a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
        <div class="d-flex gap-2">        
            <h5 class="card-header">{{__('adminstaticword.create')}} {{__('adminstaticword.active_course')}} </h5>        
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
        <div class="d-flex gap-2">   
            <h6 class="card-header">{{$term_details->term_name}} | {{date('d-m-Y',strtotime($term_details->start_date))}} - {{date('d-m-Y',strtotime($term_details->end_date))}}</h6>
        </div>
    </div>
  </div>
</div>

<!-- <div class="row">
    <div class="col-12">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-12">
            <div class="d-flex align-items-center bg-label-warning mb-0" role="">
                <span class="alert-icon text-warning me-2 bg-label-light px-2 pb-2 rounded-2">
                <i class="ti ti-bell ti-xs mt-1"></i>
                </span>
                Confirm that you have access to johndoe@gmail.com in sender email settings.
            </div>
        </div>
    </div>
</div> -->

<div class="card mb-12">
<!-- <h5 class="card-header">Float label</h5> -->
<div class="card-body">
    <div class="form-floating">    
    <div id="floatingInputHelp" class="form-text">
        <i class="fa-solid fa-circle-info"></i> Only selected semester courses will become active courses for their respective program. 
    </div>
    </div>
</div>
</div>



<form method="post" action="{{route('terms.createTermActiveCourse', $term_id)}}" enctype="multipart/form-data">    

{{ csrf_field() }}
<input type="hidden" name="term_id" value="{{$term_id}}">


@if ($programs)
@php $i = 1;  @endphp
@foreach ($programs as $value)


<div class="accordion mt-2" id="accordionExample{{$i}}">
  <div class="card accordion-item">
   

    <div class="accordion-header d-flex align-items-center" id="headingTwo">
        <div class="form-check ms-3">
            <input class="form-check-input content-checkbox" type="checkbox" name="multi_content_id[]" value="1" id="content_checkbox_1">
        </div>
        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo{{$i}}" aria-expanded="true" aria-controls="accordionTwo{{$i}}"> {{$value['program_name']}}
        </button>
    </div>

    <hr/>


    <div id="accordionTwo{{$i}}" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample{{$i}}">
      <div class="accordion-body">        
            
            <div class="row">



                @foreach ( $value['semesters'] as $semester_val )                
                                    
                    
                    <div class="mb-3 col-md-2">
                        <label class="form-check m-0">
                            <input type="checkbox" class="form-check-input" name="multi_id[{{$value['program_id']}}][]" value="{{$semester_val['sem_id']}}" {{$semester_val['is_checked']}}>
                            <span class="form-check-label">{{$semester_val['name']}}</span>
                        </label>
                    </div>

                @endforeach

                
            </div>
      </div>
    </div>


  </div>
</div>



@php $i++;  @endphp
@endforeach

@endif
<!-- 
<div class="accordion mt-2" id="accordionExample2">
  <div class="card accordion-item">

    <div class="accordion-header d-flex align-items-center" id="headingTwo">
        <div class="form-check ms-3">
            <input class="form-check-input content-checkbox" type="checkbox" name="multi_content_id[]" value="1" id="content_checkbox_1">
            </div>
        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo2" aria-expanded="true" aria-controls="accordionTwo2"> B.Tech Mechanical Engineering | Semester 5
        </button>
    </div>

    <hr/>
    <div id="accordionTwo2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample2">
      <div class="accordion-body">        
            
            <div class="row">
                <div class="mb-3 col-md-2">
                    <label class="form-check m-0">
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label">Remember me</span>
                    </label>
                </div>

                <div class="mb-3 col-md-2">
                    <label class="form-check m-0">
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label">Remember me</span>
                    </label>
                </div>

                <div class="mb-3 col-md-2">
                    <label class="form-check m-0">
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label">Remember me</span>
                    </label>
                </div>


                <div class="mb-3 col-md-2">
                    <label class="form-check m-0">
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label">Remember me</span>
                    </label>
                </div>

                <div class="mb-3 col-md-2">
                    <label class="form-check m-0">
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label">Remember me</span>
                    </label>
                </div>
            </div>
      </div>
    </div>
  </div>
</div> -->




<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

     <h5 class="card-header"></h5>

      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2 m-3">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect waves-light" >
              Cancel
            </a>

            <button type="submit" class="btn btn-primary waves-effect waves-light"  data-title="">
              Submit
            </button>
        </div>

    </div>
  </div>
</div>

</form>








@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('course.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
    
</script>
<script src='{{asset(theme."assets/page/create_active_course_term.js?v=".time())}}'></script>
@endsection