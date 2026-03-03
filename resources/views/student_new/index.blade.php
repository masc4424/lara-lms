@extends(view_student.'/layouts.master')
@php
use Carbon\Carbon;
@endphp
@section('d_title', __('adminstaticword.Dashboard'))
@section('body')
@section('stylesheets')
<style type="text">
  .today-class {
    font-size: 12px;
}

</style>
@endsection
<style type="text/css">
  .your-class-height {
  height: 360px;
}
.your-class-table-height {
  height: 284px;
}
.course-height-user-name
{
  height: 25px;
}
.course-img-height
{
  height: 140px !important;
}
.truncate-task {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 250px;
}
</style>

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
       Welcome Back, {{Auth::User()['full_name']}} !
    </h5>


    <div class="row g-3">
      @if(permissionCheck(['student_attendance_report_list','All Permission']))
        <div class="col-md-6 col-sm-6 col-xs-12 mb-1">
          <div class="card">
            <div class="card-body">
              <a href="{{route('student.reports.attendance')}}">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">{{$attendance}}%</h4>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Attendance') }}</p>
                  </div>
                  <span class="badge bg-label-success rounded-circle p-2">
                    <i class="ti ti-school ti-sm"></i>
                  </span>
                </div>
              </a>
            </div>
          </div>
        </div>
      @endif
      @if(permissionCheck(['student_dashboard_course_list','All Permission']))
        <div class="col-md-6 col-sm-6 col-xs-12 mb-1">
          <div class="card">
            <div class="card-body">
              <a href="{{route('student.course.index')}}">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">{{$acive_course_count}}</h4>
                    <p class="mb-0 fw-medium text-body">Courses </p>
                  </div>
                  <span class="badge bg-label-primary rounded-circle p-2">
                    <i class="ti ti-sm ti-calendar-plus"></i>
                  </span>
                </div>
              </a>
            </div>
          </div>
        </div> 
      @endif
    </div>
      <div class="row mt-2">
        <div class="col-12 col-xl-12 mb-3">
        @if(permissionCheck(['student_dashboard_routine_list','All Permission']))

          <div class="card">

            @if(isset($today_class) && count($today_class) > 0)
              <div class="your-class-height">
                <h5 class="card-header">{{ __('adminstaticword.YourClasses') }}</h5>
              <div class="table-responsive text-nowrap fs-6 your-class-table-height">
                @if ($errors->has('errorTeacherJoin'))
                <div class="card-body">
                    <div class="alert alert-warning">
                        {{ $errors->first('errorTeacherJoin') }}
                    </div>
                </div>
                @endif
                <table class="table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.TITLE') }}</th>
                      <th>{{ __('adminstaticword.STATUS') }}</th>
                      <th>{{ __('adminstaticword.Schedule') }}</th>
                      <!--<th>{{ __('adminstaticword.SECTION') }}</th>
                      <th>{{ __('adminstaticword.Location') }}</th> -->
                      <th>{{ __('adminstaticword.ACTION') }}</th>                    
                    </tr>
                  </thead>
                  <tbody class="table-border-bottom-0">
                    @if(isset($today_class) && count($today_class) > 0)
                    @php
                      // Sort the $today_class collection based on status in the desired order
                      $today_class = collect($today_class)->sortBy(function ($class) {
                          $current_time = str_replace(':', '', date("H:i:s"));
                          $start_time = str_replace(':', '', $class->start_time);
                          $end_time = str_replace(':', '', $class->end_time);

                          if (($current_time > $start_time) && ($current_time < $end_time)) {
                              return 1;
                          } elseif ($current_time < $start_time) {
                              return 2;
                          } else {
                              return 3;
                          }
                      })->values();
                    @endphp
                    
                    @foreach($today_class as $key=>$value)
                    <tr>
                      <td>
                        <div>
                          {{$value->title}}@if(!empty($value->course_code))({{$value->course_code}})@endif
                        </div>
                        <!-- <small class="text-muted">{{$value->p_name}} - {{$value->t_name}}</small> -->
                        <small class="text-muted">
                          @if($value->routine_type == 'on')
                            {{ __('Online') }}
                          @elseif($value->routine_type == 'off')
                            {{ __('Offline') }}
                          @else
                          @endif
                        </small>
                      </td>
                      @php
                        $current_time = str_replace(':','',date("H:i:s"));
                        $start_time = str_replace(':','',$value->start_time);
                        $end_time = str_replace(':','',$value->end_time);
                        @endphp
                        @if(($current_time > $start_time)&&($current_time < $end_time))
                        <td><span class="badge bg-label-danger me-1">{{ __('adminstaticword.Ongoing') }}</span></td>
                        @elseif(($current_time > $end_time))
                        <td><span class="badge bg-label-success me-1">{{ __('adminstaticword.Finished') }}</span></td>
                        @elseif(($current_time < $start_time))
                        <td><span class="badge bg-label-warning me-1">{{ __('adminstaticword.NoStarted') }}</span></t9d>
                        @else
                        <td><span class="badge bg-label-info me-1">--</span></td>
                      @endif
                      <!-- <td>{{date("h:i A", strtotime($value->start_time))}}</td> -->
                      <td>
                        <div>{{date('d-m-Y', strtotime($value->date))}}</div>
                        <small class="text-muted">{{date("h:i A", strtotime($value->start_time))}} - {{date("h:i A", strtotime($value->end_time))}}</small>
                      </td>

                      <!-- <td><div>{{$value->se_name}}</div><small class="text-muted">{{ __('adminstaticword.Teacher') }} : {{$value->instructor_full_name}}</small></td> -->
                      <!-- <td>
                        @if($value->location != "")
                          {{$value->location}}
                        @else
                          <span>--</span>
                        @endif
                      </td> -->

                      @if($value->attendence_type == 1)                     
                        
                      <td>
                        <span class="text-info">{{ __('adminstaticword.Present') }}</span>
                      </td>
                      @elseif($value->attendence_type == null)
                      @if(($current_time > $start_time) && ($current_time < $end_time) && ($value->routine_type == 'on'))
                        <td>
                          <div class="d-flex gap-2">
                            @if($value->online_platform == 3)
                            <a class="btn {{ $value->is_conducted == 'y' ? 'btn-primary' : 'btn-secondary disabled' }} waves-effect waves-light " href="{{ $value->class_joining_link }}" data-routine_id = "{{ $value->routine_id }}" >{{ __('adminstaticword.Joinhere') }}</a>
                            @else
                            <button class="btn {{ $value->is_conducted == 'y' ? 'btn-primary' : 'btn-secondary disabled' }} waves-effect waves-light " href="" id="joinMeetingZoom" data-routine_id = "{{ $value->routine_id }}" >{{ __('adminstaticword.Joinhere') }}</button>
                            @endif

                            @if($value->hasLessonPlan)
                              <a class="align-items-center bg-label-primary btn btn-sm d-flex rounded-circle waves-effect" href="{{route('student.routine.pre_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                            @else
                              <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>     
                            @endif
                          </div>
                        </td>

                        @elseif(($current_time > $end_time) && ($value->routine_type == 'on') && ($value->is_conducted == 'y'))
                        <td>
                            <a class="btn btn-primary waves-effect waves-light"
                                href="{{ route('student.myclass.completed.play_recording', ['routine_id' => $value->routine_id]) }}" 
                                id="viewRecording" 
                                data-routine_id="{{ $value->routine_id }}">
                                View Recording
                            </a>
                        </td>

                        @else

                      <td>
                        

                        <!-- -------- -->
                        @if($value->routine_type == 'on')
                          @php
                            $current_time = str_replace(':', '', date("H:i:s"));
                            $start_time = str_replace(':', '', $value->start_time);
                            $end_time = str_replace(':', '', $value->end_time);
                          @endphp

                            @if(Carbon::parse($value->date)->isToday())

                              @if(($current_time > $start_time)&&($current_time < $end_time) )
                                <a href="{{route('student.routine.join_online_class', $value->routine_id)}}" class="btn btn-danger">
                                    Join Here
                                </a>
                              @else
                              <div class="d-flex gap-2">
                                <span class="btn btn-secondary waves-effect waves-light disabled">{{ __('adminstaticword.JoinNow') }}</span>
                                @if($value->hasLessonPlan)
                                  <a class="align-items-center bg-label-primary btn btn-sm d-flex rounded-circle waves-effect" href="{{route('student.routine.pre_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                  <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>     
                                @endif
                              </div>
                              @endif

                            @else
                            <span class="btn btn-secondary waves-effect waves-light disabled">{{ __('adminstaticword.JoinNow') }}</span>
                            @endif

                        @else
                        <div class="d-flex gap-2">
                          <a class="btn btn-primary waves-effect waves-light form-open" 
                            href="javascript:void(0);"
                            data-action="{{ route('student.myclass.completed.view_location', ['routine_header_id' => $value->routine_header_id, 'routine_id' => $value->routine_id]) }}">
                            {{ __('adminstaticword.View') }} {{ __('adminstaticword.Location') }}
                          </a>
                          
                          @if($value->hasLessonPlan)
                            <a class="align-items-center bg-label-primary btn btn-sm d-flex rounded-circle waves-effect" href="{{route('student.routine.live_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                          @else
                            <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>     
                          @endif
                        </div>
                        @endif





                        </td>
                      @endif

                      
                      @else

                      <!-- <td>
                        <span class="text-danger">{{ __('adminstaticword.Absent') }}</span>
                      </td> -->

                      <a class="btn btn-primary waves-effect waves-light form-open" 
                        href="javascript:void(0);"
                        data-action="{{ route('student.myclass.completed.view_location', ['routine_header_id' => $value->routine_header_id, 'routine_id' => $value->routine_id]) }}">
                        {{ __('adminstaticword.View') }} {{ __('adminstaticword.Location') }}
                      </a>
                      
                      @endif



                    </tr>
                    @endforeach
                    @else
                    <tr>
                    <td colspan="6"><p style="text-align: center;">{{ __('adminstaticword.Noclassesscheduledtoday') }}</td></p>
                    </tr>
                    @endif
                  </tbody>
                </table>
              </div>
              </div>
            @else
              <div class="empty-your-class text-center your-class-height">
                <div class="mt-0">
                  <img class="mt-1 mb-1" src="../../images/default/student_dashboard_class.png">
                </div>
                <div>
                  <p class="mb-0">No classes scheduled today</p>
                </div>
                <div>
                  <h6>Meanwhile, you can go and complete your courses.</h6>
                </div>

                <div class="mb-0">
                  <a href="{{route('student.course.index')}}" class="btn btn-primary mt-0 mb-2 waves-effect">
                      Go to courses
                  </a>
                </div>
                
              </div>
            @endif
          </div>
          @endif


        </div>
      </div>
  </div>
  
  @if(permissionCheck(['dashboard_my_task_list','All Permission']))

    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 mb-4">
      <h5 class="card-header mb-3">{{ __('adminstaticword.MyTasks') }} 
        @if(isset($upcoming_task) && count($upcoming_task) > 0)
        ({{$upcoming_task_count}})

        @endif

        @if(isset($upcoming_task) && count($upcoming_task) > 0)
        <a href="{{ route('student.mytask.index') }}" class="float-end link-info">View all</a>
        @endif
      </h5>

      

      @if(isset($upcoming_task) && count($upcoming_task) > 0)
      @foreach($upcoming_task as $key=>$value)
      <div class="card mt-2">   <!--text-center -->
        <div class="card-body">
          <h5 class="card-title truncate-task">{{$value->name}}</h5>
          <h6 class="card-subtitle text-muted mb-3">{{$value->title}}</h6>
          @if($value->start_time)

            @php
              $start_time = new DateTime($value->start_time);

              // Current time
              $currentTime = new DateTime();

              // Check if the target time is in the past
              if ($start_time < $currentTime) {
                  $message = "Task already started.";
              } 
              else
              {
                // Calculate the remaining time
                $diff = $currentTime->diff($start_time);

                // Calculate total remaining minutes
                $totalRemainingMinutes = $diff->h * 60 + $diff->i;

                // Convert total remaining minutes to hours and minutes
                $hours = floor($totalRemainingMinutes / 60);
                $minutes = $totalRemainingMinutes % 60;

                // Format the remaining time message
                $message = "Task starts in: ";
                if ($hours > 0) {
                    $message .= "$hours hours and ";
                }
                $message .= "$minutes minutes";
              }
              @endphp
              <p>Due Date : {{date('d-m-Y',strtotime($value->end_at))}}</p>
          @else
            <p>Due Date : </p>
          @endif
      {{--   <a class="pull-right mt-2" href="javascript:void(0);" style="float: right;">{{ __('adminstaticword.Check') }} </a>  !--}}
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
  @endif


</div>

@if(isset($upcoming_course) && count($upcoming_course)>0)
  <div class="mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between gap-3">
      <div class="card-title mb-2 me-1">
        <h5 class="mb-4 mt-3">{{ __('adminstaticword.My') }} {{ __('adminstaticword.Courses') }}</h5>
      </div>
    </div>
    <div class="card-body">
      <div class="row gy-4 mb-4">
        @foreach($upcoming_course as $key=>$value)
        @php
            $layout = $student_course_card_layout ?? 'vertical';
        @endphp

        <div class="{{ $layout == 'horizontal' ? 'col-sm-6 col-lg-3' : 'col-12' }}">
          <div class="card shadow {{ $layout == 'vertical' ? 'mb-3 d-flex flex-row w-75' : 'h-100' }}">
            <div class="{{ $layout == 'vertical' ? 'flex-shrink-0 overflow-hidden' : 'course-img-height h-px-180 mb-3' }} 
                position-relative rounded-2 text-center"
                style="{{ $layout == 'vertical' ? 'width: 220px; min-width: 220px; height: 230px;' : '' }}">
                <a href="{{route('student.course.content',$value->id)}}">
                  @if(!empty($value->preview_image)  && App\Helpers\ImageHelper::file_exists_check('course/'.$value->preview_image))
                    <img class="img-fluid w-100 h-100 rounded-top" 
                      
                        src="{{App\Helpers\ImageHelper::file_get_path('course/'.$value->preview_image)}}" 
                        alt="{{$value->title}}"/>  
                  @else
                

                  {!! default_course_image('img-fluid w-100 h-100 rounded-top rounded-0') !!}

                  @endif
                </a>
                @php
                  $certId = $published_certificates_map[$value->id] ?? null;
                @endphp

                @if($certId)
                  @if(permissionCheck(['student_course_certificate_preview','All Permission']))
                    <div class="bottom-0 end-0 me-2 my-2 position-absolute">
                      <a href="{{ route('student.certificate.course_certificate_preview', ['ind_student_certification_id' => $certId]) }}"
                        class="btn btn-sm btn-success">
                        Certificate Available
                      </a>  
                    </div>
                  @endif
                @endif

            </div>
            
            
            <div class="card-body p-3 {{ $layout == 'vertical' ? 'w-100' : 'pb-0 pt-2' }}">
              <a href="{{route('student.course.content',$value->id)}}" class="h6 mb-1 fw-bold" style="width: 100%;display: block; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">

                {{ str_limit($value->title, 170, '...') }}


              </a>
              <p class="h6 fs-6 mb-0 mt-3">{{$value->detail}}</p>

              @php
              $new_array = array();
    if(isset($value->instructors)) { 
    $new_array = explode(',',$value->instructors);
    }

              @endphp

                {{-- @if(count($new_array) > 1)
                <div class="h-px-25">
                  <div class="dropdown h-25">
                  <small class="mb-1">By - {{ str_limit($new_array[0], 16, '..') }} </small>
                
                  <small type="button" class="text-primary" 
                                    id="dropdownLabelOne"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    & {{ count($new_array)-1 }} More
                                  </small>
                                  <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne">
                                  @if (is_array($new_array) && count($new_array) > 0)
                                    @foreach($new_array as $info)
                                    <a class="dropdown-item" href="javascript:void(0)">
                                      <i class="badge badge-dot bg-success me-1"></i>
                                      <span class="align-middle">{{$info}}</span>
                                    </a>
                                    @endforeach
                                  @endif
                                  </div>
                  
                  </div>
                </div>
                @elseif(count($new_array) == 1)
                <div class="h-px-25"><small class="mb-1">By - {{ str_limit($new_array[0], 15, '...') }} </small></div>
                @else
                <div class="h-px-25 course-height-user-name"><small class="mb-1"></small></div>
                @endif --}}


              <div class="container-progress-bar mb-3 mt-5 pt-3"> 

              @php
              $per = round($value->total_red_performance_percentage);
              if($per == 0)
              {
                $progress_bar_class = '';
              }
              elseif(($per >= 1) && ($per <= 30))
              {
                $progress_bar_class = 'progress-bar  bg-danger';
              }
              elseif(($per >= 31) && ($per <= 50))
              {
                $progress_bar_class = 'progress-bar  bg-warning';
              }
              elseif(($per >= 51) && ($per <= 75))
              {
                $progress_bar_class = 'progress-bar  bg-info';
              }
              elseif(($per > 75))
              {
                $progress_bar_class = 'progress-bar  bg-success';
              }
              else
              {
                $progress_bar_class = 'progress-bar';
              }
              @endphp
              <p class="mb-1 float-end">{{round($value->total_red_performance_percentage)}}% </p>
              <div class="clearfix"></div>
              <div class="progress mb-1" style="height: 8px">
                <div style="width: {{$per}}%;" 
                  class="{{$progress_bar_class}} w-{{$per}}"
                  role="progressbar"
                  aria-valuenow="25"
                  aria-valuemin="0"
                  aria-valuemax="100"></div>
              </div>

            </div>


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
    $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-footer button').hide();
        $('.modal[data-id="commonModal"] .modal-footer button.okay-button').show();
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  var getMeetingDetails = "{{ route('student.myclass.getMeetingDetails') }}";
  var zoomPage = "{{ route('student.myclass.showMeeting') }}";
  var clearZoomSession = "{{ route('teacher.myclass.zoom.session') }}";

  $(document).on('click', '#joinMeetingZoom', function() {
    let routineId = $(this).data('routine_id');

    $.ajax({
        url: getMeetingDetails,
        type: "GET",
        data: { routine_id: routineId },
        success: function(response) {
          console.log("Meeting details stored in session");
          window.open(zoomPage, "_blank");
          setTimeout(function() {
            $.ajax({
                url: clearZoomSession,
                type: "GET",
                success: function() {
                    console.log("Zoom session cleared");
                }
            });
          }, 2 * 60 * 1000);
        },
        error: function(error) {
            console.log("Error:", error.responseJSON);
        }
    });
  });
</script>
@endsection