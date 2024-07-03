@extends(view_teacher.'/layouts.master')
@php
use Carbon\Carbon;
@endphp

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
<style type="text/css">
  .your-class-height {
  height: 423px;
}
.your-class-table-height {
  height: 330px;
}
</style>
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
    <h5 class="card-header mb-3">
       Welcome back {{Auth::User()['full_name']}}
    </h5>



    <div class="row g-3">
      <div class="col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('student.index')}}">
              <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                <div>
                  <h4 class="mb-2">{{$teacher_attendence}}%</h4>
                  <p class="mb-0 fw-medium text-body">Attendance</p>
                </div>
                <span class="badge bg-label-success rounded-circle p-2">
                  <i class="ti ti-school ti-sm"></i>
                </span>
              </div>
            </a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="@if($acive_course_count > 0) {{route('teacher.course.index')}} @else javascript:void(0); @endif">
              <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                <div>
                  <h4 class="mb-2">{{$acive_course_count}}</h4>
                  <p class="mb-0 fw-medium text-body">Active Courses</p>
                </div>
                <span class="badge bg-label-success rounded-circle p-2">
                  <i class="ti ti-book ti-sm"></i>
                </span>
              </div>
            </a>
          </div>
        </div>
      </div> 
    </div>
    <div class="row mt-2">
      <div class="col-12 col-xl-12 mb-4">
        <div class="card">
          @if(isset($today_class) && count($today_class) > 0)
          <div class="your-class-height">
              <h5 class="card-header">{{ __('adminstaticword.YourClasses') }}</h5>
              <div class="table-responsive text-nowrap your-class-table-height">
                <table class="table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.TITLE') }}</th>
                      <th>{{ __('adminstaticword.STATUS') }}</th>
                      <th>{{ __('adminstaticword.TIME') }}</th>
                      <th>{{ __('adminstaticword.SECTION') }}</th>
                      <th>{{ __('adminstaticword.Location') }}</th>
                      <th>{{ __('adminstaticword.ACTION') }}</th>
                    </tr>
                  </thead>
                  <tbody class="table-border-bottom-0">
                    @if(isset($today_class) && count($today_class) > 0)
                    @foreach($today_class as $key=>$value)
                    <tr>
                      <td>
                        <div>{{$value->title}}</div>
                        <small class="text-muted">{{$value->p_name}} - {{$value->t_name}}</small>
                      </td>
                      @php
                      $current_time = str_replace(':','',date("H:i:s"));
                      $start_time = str_replace(':','',$value->start_time);
                      $end_time = str_replace(':','',$value->end_time);
                      @endphp
                      
                      @if(($current_time > $start_time)&&($current_time < $end_time))

                      <td><span class="badge bg-label-danger me-1">Ongoing</span></td>

                      @elseif(($current_time > $end_time))

                      <td><span class="badge bg-label-success me-1">Finished</span></td>


                      @elseif(($current_time < $start_time))

                      <td><span class="badge bg-label-warning me-1">No Started</span></td>
                      @else
                      <td><span class="badge bg-label-info me-1">--</span></td>


                      @endif
                      <td>{{date("H:i A", strtotime($value->start_time))}} </td>
                      
                      <td>
                        <div>{{$value->se_name}}</div>
                       </td>
                       <td>
                      @if($value->location != "")
                        <div><small class="text-muted">{{$value->location}}</small></div>
                      @else
                        <div><span>--</span></div>
                      @endif
                      </td>
                   

                      @if(($current_time > $start_time)&&($current_time < $end_time))

                      <td>
                        @if($value->routine_type == 'off')
                         <a class="btn btn-primary btn-sm waves-effect waves-light " href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                        @else

                         <a class="btn btn-primary btn-sm waves-effect waves-light " href="{{route('teacher.routine.join_online_class',$value->routine_id)}}" style="float: right">Join here</a>

                        @endif
                      </td>

                      @elseif(($current_time > $end_time))

                      <td>
                        @if($value->routine_type == 'off')
                         <a class="btn btn-primary btn-sm waves-effect waves-light " href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                        @else

                         <a class="badge bg-label-primary me-1" href="javascript::void(0)" style="float: right">View Recording</a>

                         @endif
                      </td>


                      @elseif(($current_time < $start_time))

                      <td>
                        @if($value->routine_type == 'off')
                         <a class="btn btn-secondary waves-effect waves-light " href="javascript::void(0)" style="float: right">Mark Attendance</a>
                         @else
                         <a class="btn btn-primary waves-effect waves-light disabled" href="javascript::void(0)" style="float: right">Join here</a>

                         @endif
                      </td>
                      @else
                      <td>
                         <a class="btn btn-label-danger waves-effect waves-light " href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                      </td>


                      @endif
                   
                    </tr>
                    @endforeach
                    @else
                    <tr>
                    <td colspan="5"><p style="text-align: center;">No classes scheduled today.</p></td>
                    </tr>
                    @endif
                  </tbody>
                </table>
              </div>
          </div>
          @else
            <div class="empty-your-class text-center your-class-height">
              <div class="mt-4">
                <img class="mt-2 mb-4" src="../../images/default/teacher_dashboard_class.png">
              </div>
              <div>
                <p>No classes scheduled today</p>
              </div>
              <div>
                <h6>Meanwhile, you can go and add study material for your students.</h6>
              </div>

              <div class="mb-1">
                <a href="{{route('student.course.index')}}" class="btn btn-primary mt-2 mb-4 waves-effect">
                    Go to courses
                </a>
              </div>
              
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 mb-4">
    <label class="mb-2"><b>{{ __('adminstaticword.MyTasks') }} ({{count($upcoming_task)}})</b></label>
    <a href="" class="float-end">View all</a> 

    @if(isset($upcoming_task) && count($upcoming_task) > 0)
    @foreach($upcoming_task as $key=>$value)
    <div class="card mt-2">   <!--text-center -->
      <div class="card-body">
        <h5 class="card-title">{{$value->name}}</h5>
        <h6 class="card-subtitle text-muted mb-2">{{$value->title}}</h6>
        @if($value->start_time)
          <p>Due Date : {{Carbon::createFromFormat('Y-m-d H:m:d',$value->start_time)->format('M-d-Y')}}</p>
        @else
          <p>Due Date : </p>
        @endif
        <a class="pull-right mt-2" href="javascript:void(0);" style="float: right;">{{ __('adminstaticword.Check') }} </a>
      </div>
    </div>
    @endforeach
    @else
    <div class="card mt-2 text-center my-task-wow-background">
        <div class="card-body">
          <h5 class="card-title">{{ __('adminstaticword.WOW') }}</h5>
          <p class="card-text">{{ __('adminstaticword.nopendingtasks') }}</p>
        </div>
    </div>
    @endif
  </div>


</div>

<!-- Earning Reports Tabs-->

@if(isset($upcoming_course) && count($upcoming_course)>0)
<div class="card mb-4">
  <div class="card-header d-flex flex-wrap justify-content-between gap-3">
    <div class="card-title mb-0 me-1">
      <h5 class="mb-1">Ongoing Courses</h5>
    {{--  <p class="text-muted mb-0">You have total {{count($upcoming_course)}} courses</p> !--}}
    </div>
  </div>
  <div class="card-body">
    <div class="row gy-4 mb-4">
      @foreach($upcoming_course as $key=>$value)
      <div class="col-sm-6 col-lg-3">
        <div class="card p-2 h-100 shadow-none border">
          <div class="rounded-2 text-center mb-3 h-px-180">
            <a href="{{route('teacher.course.content',$value->id)}}">
              @if(!empty($value->preview_image)  && file_exists(AWS_PATH.'/course/'.$value->preview_image))
              <img class="img-fluid h-100 w-100 rounded" src="{{AWS_PATH_SHOW}}/course/{{$value->preview_image}}" alt="{{$value->title}}"/>
              @else
             {{-- <img class="img-fluid h-100 w-100" src="{{ Avatar::create($value->title)->toBase64() }}" alt="{{$value->title}}"/>

              <img class="img-fluid h-100 w-100" src="{{AWS_PATH_SHOW}}/course_default_image/default_cover_image.png" alt="course default image">  !--}}


              {!! default_course_image('img-fluid h-100 w-100 rounded') !!}

              @endif
            </a>
          </div>
          <div class="card-body p-3 pt-2">
            <a href="{{route('teacher.course.content',$value->id)}}" class="h6">
              {{ str_limit($value->title, 17, '...') }}
            </a>
            <p class="mt-2 h6 fs-tiny">{{$value->course_code}}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif

@endsection

@section('scripts')
<script>



</script>
@endsection