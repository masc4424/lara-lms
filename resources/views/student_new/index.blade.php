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
  .course-height-user-name {
    height: 25px;
  }
  .course-img-height {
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
                    <p class="mb-0 fw-medium text-body">Courses</p>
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
                        <th>{{ __('adminstaticword.ACTION') }}</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @if(isset($today_class) && count($today_class) > 0)
                        @php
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
                              <small class="text-muted">
                                @if($value->routine_type == 'on')
                                  {{ __('Online') }}
                                @elseif($value->routine_type == 'off')
                                  {{ __('Offline') }}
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
                              <td><span class="badge bg-label-warning me-1">{{ __('adminstaticword.NoStarted') }}</span></td>
                            @else
                              <td><span class="badge bg-label-info me-1">--</span></td>
                            @endif

                            <td>
                              <div>{{date('d-m-Y', strtotime($value->date))}}</div>
                              <small class="text-muted">{{date("h:i A", strtotime($value->start_time))}} - {{date("h:i A", strtotime($value->end_time))}}</small>
                            </td>

                            @if($value->attendence_type == 1)
                              <td>
                                <span class="text-info">{{ __('adminstaticword.Present') }}</span>
                              </td>
                            @elseif($value->attendence_type == null)
                              @if(($current_time > $start_time) && ($current_time < $end_time) && ($value->routine_type == 'on'))
                                <td>
                                  <div class="d-flex gap-2">
                                    @if($value->online_platform == 3)
                                      <a class="btn {{ $value->is_conducted == 'y' ? 'btn-primary' : 'btn-secondary disabled' }} waves-effect waves-light" href="{{ $value->class_joining_link }}" data-routine_id="{{ $value->routine_id }}">{{ __('adminstaticword.Joinhere') }}</a>
                                    @else
                                      <button class="btn {{ $value->is_conducted == 'y' ? 'btn-primary' : 'btn-secondary disabled' }} waves-effect waves-light" href="" id="joinMeetingZoom" data-routine_id="{{ $value->routine_id }}">{{ __('adminstaticword.Joinhere') }}</button>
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
                                  @if($value->routine_type == 'on')
                                    @php
                                      $current_time = str_replace(':', '', date("H:i:s"));
                                      $start_time = str_replace(':', '', $value->start_time);
                                      $end_time = str_replace(':', '', $value->end_time);
                                    @endphp

                                    @if(Carbon::parse($value->date)->isToday())
                                      @if(($current_time > $start_time)&&($current_time < $end_time))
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
                          <td colspan="6"><p style="text-align: center;">{{ __('adminstaticword.Noclassesscheduledtoday') }}</p></td>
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
          <div class="card mt-2">
            <div class="card-body">
              <h5 class="card-title truncate-task">{{$value->name}}</h5>
              <h6 class="card-subtitle text-muted mb-3">{{$value->title}}</h6>

              @if($value->start_time)
                @php
                  $start_time = new DateTime($value->start_time);
                  $currentTime = new DateTime();

                  if ($start_time < $currentTime) {
                    $message = "Task already started.";
                  } else {
                    $diff = $currentTime->diff($start_time);
                    $totalRemainingMinutes = $diff->h * 60 + $diff->i;
                    $hours = floor($totalRemainingMinutes / 60);
                    $minutes = $totalRemainingMinutes % 60;

                    $message = "Task starts in: ";
                    if ($hours > 0) {
                      $message .= "$hours hours and ";
                    }
                    $message .= "$minutes minutes";
                  }
                @endphp
                <p>Due Date : {{date('d-m-Y',strtotime($value->end_at))}}</p>
              @else
                <p>Due Date :</p>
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
  @endif
</div>

@if(isset($upcoming_course) && count($upcoming_course)>0)
  @php
    $cardLayout = $student_course_card_layout ?? 'list';

    if ($cardLayout === 'grid-3') {
      $cardColClass = 'col-xl-4 col-lg-4 col-md-6 col-sm-12';
      $isListView = false;
    } elseif ($cardLayout === 'grid-4') {
      $cardColClass = 'col-xl-3 col-lg-4 col-md-6 col-sm-12';
      $isListView = false;
    } elseif ($cardLayout === 'grid-5') {
      $cardColClass = 'col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12';
      $isListView = false;
    } elseif ($cardLayout === 'grid-6') {
      $cardColClass = 'col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12';
      $isListView = false;
    } else {
      $cardColClass = 'col-lg-8 col-md-10 col-sm-12';
      $isListView = true;
    }
  @endphp

  <div class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
      <h5 class="mb-0">{{ __('adminstaticword.My') }} {{ __('adminstaticword.Courses') }}</h5>

      @if($student_course_filter_enable == 'y')
        <div class="d-flex align-items-center gap-2">
          <input type="text"
                 id="courseSearch"
                 class="form-control form-control-sm border-0 shadow-none"
                 placeholder="Search..."
                 style="width: 160px;">

          <select id="courseFilter"
                  class="form-select form-select-sm border-0 shadow-none select2"
                  style="width: 140px;">
            <option value="all">All</option>
            <option value="inprogress">In Progress</option>
            <option value="completed">Completed</option>
          </select>
        </div>
      @endif
    </div>

    <div class="card-body pt-2 px-0">
      <div class="row gy-2">

        @php
          $sortLogic = $student_course_arrangement_logic ?? 'display_order';

          $sortedUpcomingCourse = collect($upcoming_course);

          if ($sortLogic === 'display_order') {
              $sortedUpcomingCourse = $sortedUpcomingCourse
                  ->sortBy(function ($course) {
                      return (int) (optional($course->course_info)->course_display_order ?? 999999);
                  })
                  ->values();
          } elseif ($sortLogic === 'due_date') {
              $sortedUpcomingCourse = $sortedUpcomingCourse
                  ->sortBy(function ($course) {
                      $progress = round($course->total_red_performance_percentage);

                      if ($progress >= 100) {
                          return '9999-12-31';
                      }

                      $dueDate = optional($course->course_info)->course_due_date;

                      return $dueDate
                          ? \Carbon\Carbon::parse($dueDate)->format('Y-m-d')
                          : '9999-12-31';
                  })
                  ->values();
          } else {
              $sortedUpcomingCourse = $sortedUpcomingCourse->values();
          }
        @endphp

        @foreach($sortedUpcomingCourse as $key => $value)
          @php
            $per = round($value->total_red_performance_percentage);
            if($per <= 30) {
              $bar = 'bg-danger';
            } elseif($per <= 50) {
              $bar = 'bg-warning';
            } elseif($per <= 75) {
              $bar = 'bg-info';
            } else {
              $bar = 'bg-success';
            }
          @endphp

          <div class="{{ $cardColClass }} course-item"
               data-title="{{ strtolower($value->title) }}"
               data-progress="{{ $per }}">

            @if($isListView)
              <div class="card shadow-sm mb-2">
                <div class="d-flex align-items-center">

                  @if($student_course_show_image == 'y')
                    <div class="flex-shrink-0" style="width: 140px; height: 140px;">
                      <a href="{{ route('student.course.content', $value->id) }}">
                        @if(!empty($value->preview_image) && App\Helpers\ImageHelper::file_exists_check('course/'.$value->preview_image))
                          <img src="{{ App\Helpers\ImageHelper::file_get_path('course/'.$value->preview_image) }}"
                               class="w-100 h-100 rounded"
                               alt="{{ $value->title }}">
                        @else
                          {!! default_course_image('w-100 h-100 rounded') !!}
                        @endif
                      </a>
                    </div>
                  @endif

                  <div class="flex-grow-1 p-3 {{ $student_course_show_image == 'n' ? 'w-100' : '' }}">
                    <a href="{{ route('student.course.content', $value->id) }}"
                       class="fw-semibold d-block text-truncate">
                      {{ str_limit($value->title, 100, '...') }}
                    </a>

                    <p class="text-muted small mb-1 text-break">
                      {{ $value->detail }}
                    </p>

                    <div class="d-flex justify-content-between small text-muted mt-2">
                      @if(optional($value->course_info)->course_duration)
                        <span>
                          ⏱ {{ $value->course_info->course_duration }} min
                        </span>
                      @endif

                      @if(optional($value->course_info)->course_due_date)
                        <span>
                          📅 {{ \Carbon\Carbon::parse($value->course_info->course_due_date)->format('d M') }}
                        </span>
                      @endif
                    </div>

                    @php
                      $buttonClass = 'btn-primary';

                      $buttonColorEnabled = ($student_course_button_color_enable ?? 'n') === 'y';
                      $buttonColorLogic = $student_course_button_color_logic ?? 'no_color';

                      if ($buttonColorEnabled) {
                          if ($buttonColorLogic === 'due_date') {
                              if ($per >= 100) {
                                  $buttonClass = 'btn-success';
                              } elseif (optional($value->course_info)->course_due_date) {

                                  $today = \Carbon\Carbon::today();
                                  $due = \Carbon\Carbon::parse($value->course_info->course_due_date);
                                  $monthsLeft = $today->diffInMonths($due, false);
                                  if ($monthsLeft <= 1) {
                                      $buttonClass = 'btn-danger';
                                  } elseif ($monthsLeft <= 6) {
                                      $buttonClass = 'btn-warning';
                                  } elseif ($monthsLeft <= 12) {
                                      $buttonClass = 'btn-secondary';
                                  } else {
                                      $buttonClass = 'btn-dark';
                                  }
                              }
                          } elseif ($buttonColorLogic === 'progress') {
                              if ($per >= 100) {
                                  $buttonClass = 'btn-success';
                              } elseif ($per > 0) {
                                  $buttonClass = 'btn-warning';
                              } else {
                                  $buttonClass = 'btn-primary';
                              }
                          } else {
                              $buttonClass = 'btn-primary';
                          }
                      }
                    @endphp

                    <div class="mt-4">
                      <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2 align-items-center">
                          <span class="text-muted small">Progress</span>
                          <span class="text-muted small">{{ $per }}%</span>
                        </div>
                        @if($per == 0)
                          <a href="{{ route('student.course.content', $value->id) }}"
                            class="btn btn-sm {{ $buttonClass ?? 'btn-primary' }}">
                            Start
                          </a>
                        @elseif($per > 0 && $per < 100)
                          <a href="{{ route('student.course.content', $value->id) }}"
                            class="btn btn-sm {{ $buttonClass ?? 'btn-primary' }}">
                            Resume
                          </a>
                        @elseif($per >= 100)
                          @php
                            $cert = $course_certificate_map[$value->id] ?? null;
                          @endphp

                          @if($cert && !empty($cert['view_url']))
                            <a href="{{ $cert['view_url'] }}"
                              target="_blank"
                              class="btn btn-sm btn-success">
                              Certificate
                            </a>
                          @else
                            <button class="btn btn-sm btn-secondary disabled">
                              Certificate
                            </button>
                          @endif
                        @endif
                      </div>

                      <div class="progress mt-1" style="height:5px;">
                        <div class="progress-bar {{ $bar }}" style="width: {{ $per }}%;"></div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            @else
              @php
                $showBorder = ($student_course_display_border ?? 'y') === 'y';
                $logic = $student_course_border_color_logic ?? 'due_date';

                $progress = round($value->total_red_performance_percentage);
                $dueDate = optional($value->course_info)->course_due_date;

                $borderClass = 'border-dark';

                if ($showBorder) {

                    if ($logic === 'due_date') {

                        if ($progress >= 100) {
                            $borderClass = 'border-success';
                        } elseif ($dueDate) {
                            $today = \Carbon\Carbon::today();
                            $due = \Carbon\Carbon::parse($dueDate);
                            $monthsLeft = $today->diffInMonths($due, false);

                            if ($monthsLeft <= 1) {
                                $borderClass = 'border-danger';
                            } elseif ($monthsLeft <= 6) {
                                $borderClass = 'border-warning';
                            } elseif ($monthsLeft <= 12) {
                                $borderClass = 'border-secondary';
                            }
                        }

                    } else {

                        // Progress logic
                        if ($progress >= 100) {
                            $borderClass = 'border-success';
                        } elseif ($progress > 0) {
                            $borderClass = 'border-warning';
                        }
                    }

                } else {
                    $borderClass = ''; // no border
                }
              @endphp

              <div class="card shadow-none h-100 {{ $borderClass }}"
                  style="{{ $showBorder ? 'border-left-width: 4px;' : '' }}">
                @if($student_course_show_image == 'y')
                  <div class="position-relative">
                    <a href="{{ route('student.course.content', $value->id) }}">
                      @if(!empty($value->preview_image) && App\Helpers\ImageHelper::file_exists_check('course/'.$value->preview_image))
                        <img src="{{ App\Helpers\ImageHelper::file_get_path('course/'.$value->preview_image) }}"
                             class="w-100 rounded-top"
                             alt="{{ $value->title }}"
                             style="height: 180px; object-fit: cover;">
                      @else
                        {!! default_course_image('w-100 rounded-top') !!}
                      @endif
                    </a>
                  </div>
                @endif

                <div class="card-body d-flex flex-column">
                  <a href="{{ route('student.course.content', $value->id) }}"
                     class="fw-semibold d-block text-truncate mb-2">
                    {{ str_limit($value->title, 80, '...') }}
                  </a>

                  <p class="text-muted small text-break mb-3">
                    {{ str_limit(strip_tags($value->detail), 50, '...') }}
                  </p>

                  <div class="small text-muted mb-2">
                    @php
                      $dueDate = optional($value->course_info)->course_due_date;
                    @endphp
                    @if($dueDate)
                      <div class="mb-2">
                        📅 Due {{ \Carbon\Carbon::parse($dueDate)->format('d F, Y') }}
                      </div>
                    @endif
                    @if(optional($value->course_info)->course_duration)
                      <div>
                        ⏱ {{ $value->course_info->course_duration }} min
                      </div>
                    @endif
                  </div>

                  <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="d-flex gap-2 align-items-center">
                        <span class="text-muted small">Progress</span>
                        <span class="text-muted small">{{ $per }}%</span>
                      </div>
                    </div>

                    <div class="progress mt-1" style="height:5px;">
                      <div class="progress-bar {{ $bar }}" style="width: {{ $per }}%;"></div>
                    </div>

                    @php
                      $buttonClass = 'btn-primary';

                      $buttonColorEnabled = ($student_course_button_color_enable ?? 'n') === 'y';
                      $buttonColorLogic = $student_course_button_color_logic ?? 'no_color';

                      if ($buttonColorEnabled) {
                          if ($buttonColorLogic === 'due_date') {
                              if ($per >= 100) {
                                  $buttonClass = 'btn-success';
                              } elseif (optional($value->course_info)->course_due_date) {

                                  $today = \Carbon\Carbon::today();
                                  $due = \Carbon\Carbon::parse($value->course_info->course_due_date);
                                  $monthsLeft = $today->diffInMonths($due, false);
                                  if ($monthsLeft <= 1) {
                                      $buttonClass = 'btn-danger';
                                  } elseif ($monthsLeft <= 6) {
                                      $buttonClass = 'btn-warning';
                                  } elseif ($monthsLeft <= 12) {
                                      $buttonClass = 'btn-secondary';
                                  } else {
                                      $buttonClass = 'btn-dark';
                                  }
                              }
                          } elseif ($buttonColorLogic === 'progress') {
                              if ($per >= 100) {
                                  $buttonClass = 'btn-success';
                              } elseif ($per > 0) {
                                  $buttonClass = 'btn-warning';
                              } else {
                                  $buttonClass = 'btn-primary';
                              }
                          } else {
                              $buttonClass = 'btn-primary';
                          }
                      }
                    @endphp

                    <div class="text-center mt-2">
                      @if($per == 0)
                        <a href="{{ route('student.course.content', $value->id) }}"
                          class="btn btn-sm {{ $buttonClass ?? 'btn-primary' }}">
                          Start
                        </a>
                      @elseif($per > 0 && $per < 100)
                        <a href="{{ route('student.course.content', $value->id) }}"
                          class="btn btn-sm {{ $buttonClass ?? 'btn-primary' }}">
                          Resume
                        </a>
                      @elseif($per >= 100)
                        @php
                          $cert = $course_certificate_map[$value->id] ?? null;
                        @endphp

                        @if($cert && !empty($cert['view_url']))
                          <a href="{{ $cert['view_url'] }}"
                            target="_blank"
                            class="btn btn-sm btn-success">
                            Certificate
                          </a>
                        @else
                          <button class="btn btn-sm btn-secondary disabled">
                            Certificate
                          </button>
                        @endif
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endif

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
      type: "get",
      url: ajaxFormUrl,
      dataType: "json",
      beforeSend: function() {
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button').hide();
        $('.modal[data-id="commonModal"] .modal-footer button.okay-button').show();
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function(data) {
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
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

  document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("courseSearch");
    const filterSelect = document.getElementById("courseFilter");

    function filterCourses() {
      const searchValue = searchInput ? searchInput.value.toLowerCase() : '';
      const filterValue = filterSelect ? filterSelect.value : 'all';

      document.querySelectorAll(".course-item").forEach(card => {
        const title = card.getAttribute("data-title") || '';
        const progress = parseInt(card.getAttribute("data-progress") || '0');

        let matchSearch = title.includes(searchValue);
        let matchFilter = true;

        if (filterValue === "inprogress") {
          matchFilter = (progress > 0 && progress < 100);
        } else if (filterValue === "completed") {
          matchFilter = (progress === 100);
        }

        card.style.display = (matchSearch && matchFilter) ? "" : "none";
      });
    }

    if (searchInput) {
      searchInput.addEventListener("input", filterCourses);
    }

    if (filterSelect) {
      filterSelect.addEventListener("change", filterCourses);
    }
  });
</script>
@endsection