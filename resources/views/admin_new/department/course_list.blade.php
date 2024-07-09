@extends(view_admin.'/layouts.master')
{{-- @section('grandparent_title','Department')
@section('grandparent_url', route('department.index'))
@section('parent_title',__('adminstaticword.university_program'))
@section('parent_url', route('universityprogram.index')) --}}
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Account Management</a>
</li>
<li class="breadcrumb-item">
  <a href={{route('department.index')}}>Department</a>
</li>
<li class="breadcrumb-item">
  <a href={{route('universityprogram.index')}}>{{__('adminstaticword.university_program')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Courses'))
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
      <h5 class="card-header">{{__('adminstaticword.Courses')}}

        {{$program_name}}

      </h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

         <a href="{{route('department.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light" 
           
          data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
            <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.assigned') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} 
          </a>
              
      </div>
    </div>
  </div>
</div>


  <div class="col-md">
    <!-- <small class="text-light fw-medium">Accordion With Border</small> -->

    @if(!empty($course_list))
    @php $i = 1; @endphp
    @foreach($course_list as $key => $value)
     @php $j = 1; 
     $total_credit = array_sum(array_column(json_decode(json_encode($value), true), 'course_credits'));
    @endphp
    <div class="accordion mt-3 accordion-bordered" id="accordionStyle<?=$i?>">      
      <div class="accordion-item card active">
        <h2 class="accordion-header">
          <button type="button" class="accordion-button " data-bs-toggle="collapse" data-bs-target="#accordionStyle<?=$i?>-<?=$i?>" aria-expanded="false" data-total-credit="{{ $total_credit }}"> <!-- collapsed -->
            {{$key}}
          </button>
        </h2>

        <div id="accordionStyle<?=$i?>-<?=$i?>" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle<?=$i?>" style="">
          <div class="accordion-body">

            <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
              <tbody>
                <tr>
                  <td width="10%" class="text-center" rowspan="2"><b>SI No</b></td>
                  <td width="15%" class="text-center" rowspan="2"><b>Category Index</b></td>
                  <td width="15%" class="text-center" rowspan="2"><b>Paper code</b></td>
                  <td width="30%" class="text-center" rowspan="2"><b>Name of the paper</b></td>
                  <td class="text-center" colspan="4"><b>Periods per week</b></td>
                  <td width="10%" class="text-center" rowspan="2"><b>Credit</b></td>
                  <td width="10%" class="text-center" rowspan="2"><b>Action</b></td>
                </tr>
                <tr>
                  <td class="text-center"><b>L</b></td>
                  <td class="text-center"><b>T</b></td>
                  <td class="text-center"><b>P</b></td>
                  <td class="text-center"><b>Total</b></td>
                </tr>
                @php
                $t=0;
                $ct=0;

                @endphp




                @foreach($value as $course)
                <tr>
                  <td class="text-center">{{$j}}</td>
                  <td class="text-center">{{$course->course_type_name}}</td>
                  <td class="text-center">{{$course->course_code}}</td>
                  <td class="text-center">{{$course->course_name}}</td>
                  <td class="text-center">{{ intval($course->l) }}</td>
                  <td class="text-center">{{ intval($course->p) }}</td>
                  <td class="text-center">{{ intval($course->t) }}</td>

                  @php
                  $t = $t+$course->l+$course->p+$course->t;
                  $ct = $ct+$course->course_credits;
                  @endphp
                  <td class="text-center">{{ intval($course->l+$course->p+$course->t) }}</td>
                  <td class="text-center">{{ intval($course->course_credits) }}</td>
                  <td class="text-center">
                      <form class="form-delete-assign-course" id="form_delete_{{$course->university_program_course_id}}" data-title="{{$course->course_name}}" action="{{route('universityprogram.AssignCourseDelete', $course->university_program_course_id)}}" method="post">
                          {!! csrf_field() !!}
                        <small>
                          <button type="submit" class="btn btn-label-danger m-1 waves-effect delete-button"><i class="ti ti-trash me-1"></i></button>
                        </small>
                      </form>
                  </td>
                </tr>
                <?php $j++ ?>
                @endforeach

                         



                <tr>
                  <td class="text-center"  colspan="7"><b>TOTAL</b></td>
                  <td class="text-center"><b>{{intval($t)}}</b></td>
                  <td class="text-center"><b>{{intval($ct)}}</b></td>
                </tr> 
              </tbody>
            </table>




          {{--
          @foreach($value as $course)
            <div class="demo-inline-spacing mt-3">
              <div class="list-group">
                <a href="javascript:void(0);" class="list-group-item list-group-item-action d-flex justify-content-between">
                  <div class="li-wrapper d-flex justify-content-start align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <span class="avatar-initial rounded-circle bg-label-success">{{$j}}</span>
                    </div>
                    <div class="list-content">
                      <h6 class="mb-1">{{$course}}</h6>
                      <!-- <small class="text-muted">Donec id elit non mi porta.</small> -->
                    </div>
                  </div>
                  <!-- <small>3 days ago</small> -->
                </a>
              </div>
            </div>
            <?php //$j++ ?>
          @endforeach
          !--}}  

          </div>
        </div>
      </div>
    </div>
    <?php $i++; ?>
    @endforeach

    @else
    <div class="accordion mt-3 accordion-bordered">      
      Curses are not added yet!
    </div>

    @endif

  </div>



@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/department_program.js?v=".time())}}'></script>
@endsection