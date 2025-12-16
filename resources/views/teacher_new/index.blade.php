@extends(view_teacher.'/layouts.master')
@php
use Carbon\Carbon;
@endphp
@section('d_title', __('adminstaticword.Dashboard'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/css/teacher_dashboard.css?v=".RELEASE_VERSION)}}' />
@endsection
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
      <div class="col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="javascript:void();">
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
                    <th>{{ __('adminstaticword.Schedule') }}</th>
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
                    @foreach($today_class as $value)
                      @php
                        $start_time = new DateTime($value->start_time);
                        $end_time   = new DateTime($value->end_time);
                        $current_time = new DateTime(date('H:i:s'));

                        $is_live = ($current_time > $start_time && $current_time < $end_time);

                        $interval = $start_time->diff($end_time);
                        $minutes = ($interval->h * 60) + $interval->i;
                      @endphp

                      <tr>
                        <td>
                          <div>{{ $value->title }}</div>
                          <small class="text-muted">{{ $value->p_name }} &bull; {{$value->se_name}}</small>
                        </td>

                        <td>
                          @if($is_live)
                            <div class="d-flex align-items-center gap-2">
                              <div>
                                <span>{{ date('h:i A', strtotime($value->start_time)) }}</span>   
                                <div><small class="text-muted">{{ $minutes }} minutes</small></div>
                              </div>                          
                              <span class="badge bg-label-danger">Live</span>
                            </div>
                          @else
                            <div>
                              <span>{{ date('d-M-Y', strtotime($value->class_date ?? now())) }} at {{ date('h:i A', strtotime($value->start_time)) }}</span>
                              <div><small class="text-muted">{{ $minutes }} minutes</small></div>
                            </div>
                          @endif
                        </td>

                        @if(($current_time > $start_time)&&($current_time < $end_time))
                        <td>
                          {{--@if($value->routine_type == 'off')
                              @if($value->student_attendence_id)
                                <div class="d-flex gap-1 align-items-center">
                                  <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                </div>
                              @else
                                <div class="d-flex gap-1 align-items-center">
                                  <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                </div>
                              @endif
                          @else
                              <span class="d-flex gap-1 align-items-center">
                                <button class="btn btn-primary btn-sm waves-effect waves-light" href="" id="joinMeetZoom" data-routine_id = "{{ $value->routine_id }}" style="float: right">Join here</button>

                                  <!-- <a class="btn btn-primary btn-sm waves-effect waves-light me-2 align-content-center" href="{{route('teacher.routine.join_online_class',$value->routine_id)}}" style="float: right">Join here</a> -->
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              </span>
                              
                          @endif --}}
                          @if($value->routine_type == 'off')
                            @if($value->student_attendence_id)
                                <div class="d-flex gap-1 align-items-center">
                                    <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                                    @if($value->hasLessonPlan)
                                      <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                    @else
                                      <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                    @endif
                                </div>
                            @else
                                <div class="d-flex gap-1 align-items-center">
                                    <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                                    @if($value->hasLessonPlan)
                                        <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                    @else
                                        <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                    @endif
                                </div>
                            @endif
                          @else
                            <span class="d-flex gap-1 align-items-center">
                              @if($value->online_platform == 3)
                                <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.myclass.joinClassCustomLink', $value->routine_id)}}" data-routine_id = "{{ $value->routine_id }}" style="float: right">Join here</a>
                              @else
                                <button class="btn btn-primary btn-sm waves-effect waves-light" href="" id="joinMeetZoom" data-routine_id = "{{ $value->routine_id }}" style="float: right">Join here</button>
                              @endif

                              @if($value->hasLessonPlan)
                                <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @else
                                <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan_live', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @endif
                            </span>
                          @endif
                        </td>
                        @elseif(($current_time > $end_time))
                        <td>
                          @if($value->routine_type == 'off')
                            @if($value->student_attendence_id)
                              <div class="d-flex gap-2">
                                <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                                @if($value->hasLessonPlan)
                                  <a class="btn btn-sm waves-effect rounded-circle bg-label-success" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                  <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @endif
                              </div>
                            @else
                              <div class="d-flex gap-2">
                                <div class="d-flex gap-1 align-items-center">
                                  <a class="btn btn-primary btn-sm waves-effect waves-light my-1" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                                  @if($value->hasLessonPlan)
                                    <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.routine.completed_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                  @else
                                    <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                  @endif
                                </div>
                              </div>
                                
                              <!--Conflicted  -->
                              {{--  @else
                              <div class="d-flex gap-1 align-items-center">
                                <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{route('teacher.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                                <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.routine.completed_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              </div> --}}
                            @endif
                          @else
                            @if($value->is_conducted == 'y')
                              <div class="d-flex gap-2">
                                <a class="btn btn-primary btn-sm waves-effect waves-light" href="{{ route('teacher.myclass.completed.play_recording', $value->routine_id) }}" style="float: right">View Recording</a>
                                @if($value->hasLessonPlan)
                                    <a class="btn btn-sm waves-effect rounded-circle bg-label-primary" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                    <a class="btn btn-sm waves-effect rounded-circle bg-label-secondary disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @endif
                              </div>
                            @else
                              <div class="d-flex gap-1 align-items-center">
                                <span class="badge bg-label-secondary me-1">Not Conducted</span>
                                <a class="badge bg-label-secondary" href="javascript:void(0)" style="float: right">View Recording</a>
                                @if($value->hasLessonPlan)
                                  <a class="btn btn-sm waves-effect rounded-circle bg-label-primary" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                  <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect border-0 disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @endif
                              </div>
                              @endif
                              <!-- <div class="d-flex gap-1 align-items-center">
                                <a class="badge bg-label-primary me-1" href="javascript::void(0)" style="float: right">View Recording</a>
                                @if($value->hasLessonPlan)
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.routine.completed_lesson_plan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                  <a class="align-items-center bg-label-secondary btn d-flex rounded-circle waves-effect disabled" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @endif
                              </div> -->
                          @endif
                        </td>
                        @elseif(($current_time < $start_time))
                        <td>
                          <div class="d-flex gap-2">
                            @if($value->routine_type == 'off')
                                @if($value->student_attendence_id)
                                <div class="d-flex gap-1 align-items-center">
                                  <a class="btn btn-primary btn-sm waves-effect waves-light my-1" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                </div>
                                @else
                                <div class="d-flex gap-1 align-items-center">
                                  <a class="btn btn-secondary btn-sm waves-effect waves-light" href="javascript::void(0)" style="float: right">Mark Attendance</a>
                                  @if($value->hasLessonPlan)
                                    <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                  @else
                                    <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                  @endif
                                </div>
                                @endif
                            @else
                              <div class="d-flex gap-1 align-items-center">
                                <a class="btn btn-primary btn-sm waves-effect waves-light disabled" href="javascript::void(0)" style="float: right">Join here</a>
                                @if($value->hasLessonPlan)
                                  <a class="align-items-center bg-label-success btn d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @else
                                  <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                                @endif
                              </div>
                            @endif
                          </div>
                        </td>
                        @else
                        <td>
                          <div class="d-flex gap-2">
                            @if($value->student_attendence_id)
                            <div class="d-flex gap-1">
                              <a class="btn btn-primary btn-sm waves-effect waves-light my-1" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Edit Attendance</span>
                              @if($value->hasLessonPlan)
                                <a class="align-items-center bg-label-success btn btn-sm d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @else
                                <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @endif
                            </div>
                            @else
                            <div class="d-flex gap-1">
                              <a class="btn btn-label-danger waves-effect waves-light" href="{{route('teacher.routine.attandance',$value->routine_id)}}" style="float: right">Mark Attendance</a>
                              @if($value->hasLessonPlan)
                                <a class="align-items-center bg-label-success btn btn-sm d-flex rounded-circle waves-effect" href="{{route('teacher.myclass.lessonplan', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @else
                                <a class="align-items-center bg-label-primary btn d-flex rounded-circle waves-effect" href="{{route('teacher.lesson_plan.add_lesson', $value->routine_id)}}" style="float: right; width: 40px; height: 40px;"><i class="ti ti-subtask"></i></a>
                              @endif
                            </div>
                            @endif
                          </div>
                        </td>
                        @endif
                      </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="3" class="text-center text-muted py-4">
                        No classes scheduled today.
                      </td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>

          @else
            <div class="empty-your-class text-center your-class-height">
              <div class="mt-2">
                <img class="mt-3 mb-3" src="../../images/default/teacher_dashboard_class.png">
              </div>
              <div>
                <p class="mb-0">No classes scheduled today</p>
              </div>
              <div>
                <h6>Meanwhile, you can go and add study material for your students.</h6>
              </div>
              <div class="mb-0">
                <a href="{{route('teacher.course.index')}}" class="btn btn-primary mt-0 mb-2 waves-effect">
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
    <h5 class="card-header mb-3">{{ __('adminstaticword.MyTasks') }} 
      @if(isset($upcoming_task) && count($upcoming_task) > 0)
        ({{$upcoming_task_count}})
      @endif
    @if(isset($upcoming_task) && count($upcoming_task) > 0)
    <a href="{{route('teacher.mytask.index')}}" class="float-end link-info">View all</a> 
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
        $startAt6PM = new DateTime($value->start_time);
        // Current time
        $currentTime = new DateTime();
        // Check if the target time is in the past
        if ($startAt6PM < $currentTime) {
            $message = "Task already started.";
        } 
        else
        {
          // Calculate the remaining time
          $diff = $currentTime->diff($startAt6PM);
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
          @if($value->exam_type == 'e')
          <p>Due Date : {{date('d-m-Y',strtotime($value->end_time))}}  </p>
          @else
            <p>Due Date : {{date('d-m-Y',strtotime($value->end_date))}}</p>
          @endif
        @else
          <p>Due Date : </p>
        @endif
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
<div class="mb-4">
  <div class="card-header d-flex flex-wrap justify-content-between gap-3">
    <div class="card-title  mb-2 me-1">
      <h5 class="mb-4 mt-3">Ongoing Courses</h5>
    </div>
  </div>
  <div class="card-body">
    <div class="row gy-4 mb-4">
      @foreach($upcoming_course as $key=>$value)
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 shadow">
          <div class="rounded-2 text-center mb-3 h-px-180 course-img-height">
            <a href="{{route('teacher.course.content',$value->id)}}">
              @if(!empty($value->preview_image)  && App\Helpers\ImageHelper::file_exists_check('course/'.$value->preview_image))
              <img class="img-fluid h-100  rounded-top" src="{{App\Helpers\ImageHelper::file_get_path('course/'.$value->preview_image)}}" alt="{{$value->title}}"/>
              @else
              {!! default_course_image('img-fluid h-100 rounded-top rounded-0') !!}
              @endif
            </a>
          </div>
          <div class="card-body p-3 pb-0 pt-2">
            <a href="{{route('teacher.course.content',$value->id)}}" class="h6 mb-1"  style="width: 100%;display: block; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
              {{ str_limit($value->title, 170, '...') }}
            </a>
            <p class="h6 fs-tiny mb-4">{{$value->course_code}}</p>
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
    var zoomPage = "{{ route('teacher.myclass.showMeeting') }}";
    var zoomfstJoin = "{{ route('teacher.routine.join_online_class', ':routine_id') }}";
    var clearZoomSession = "{{ route('teacher.myclass.zoom.session') }}";

    $(document).on('click', '#joinMeetZoom', function() {
        let routineId = $(this).data('routine_id');
        var zoomJoinUrl = zoomfstJoin.replace(':routine_id', routineId);
        let $this = $(this);
        $this.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Joining...');

        $.ajax({
            url: zoomJoinUrl,
            type: "GET",
            success: function(response) {
              $this.prop('disabled', false).html('Join');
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
              console.log("Error creating Zoom meeting:", error.responseJSON);
            }
        });
    });
  </script>
@endsection