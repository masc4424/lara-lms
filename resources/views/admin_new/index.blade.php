@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Dashboard'))
@section('body')


@php
use Carbon\Carbon;
@endphp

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
  <div class="@if(permissionCheck(['dashboard_teacher_activity','All Permission'])) col-md-9 col-sm-12 @else col-md-12 @endif">
    <div class="row g-3">
      @if(permissionCheck(['dashboard_student_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('student.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$student}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-primary rounded-pill">
                  <i class="ti-sm ti ti-users"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif
      @if(permissionCheck(['dashboard_teacher_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('adminteacher.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$teachers}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Teachers') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-primary rounded-pill">
                  <i class="ti-sm ti ti-users"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif
      @if(permissionCheck(['dashboard_staff_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('user.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$admin}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Staffs') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-primary rounded-pill">
                  <i class="ti-sm ti ti-users"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif
      @if(permissionCheck(['dashboard_program_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('universityprogram.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$active_programmes}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Programs') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-success rounded-pill">
                  <i class="ti-md ti ti-stack-2"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif
      @if(permissionCheck(['dashboard_course_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('course.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$active_courses}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Courses') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-danger rounded-pill">
                  <i class="ti-sm ti ti-book"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif
      @if(permissionCheck(['dashboard_term_widget','All Permission']))
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
        <div class="card">
          <div class="card-body">
            <a href="{{route('exam_setup')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
              <div>
                <h4 class="mb-2">{{$active_examination}}</h4>
                <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Exams') }}</p>
              </div>
              <span class="avatar">
                <span class="avatar-initial bg-label-primary rounded-pill">
                  <i class="ti-sm ti ti-calendar-plus"></i>
                </span>
              </span>
            </a>
          </div>
        </div>
      </div>
      @endif  
    </div>
    @if(permissionCheck(['dashboard_student_engagement','All Permission']))
    <!-- Line Chart -->
    <div class="col-12 mt-3">
      <div class="card card-daterangepickr">
        <div class="card-header d-flex justify-content-between">
          <div>
            <h5 class="card-title mb-0">{{ __('adminstaticword.Student_Engagement_in_LMS') }}</h5>
            <!-- <small class="text-muted">Commercial networks & enterprises</small> -->
          </div>
          <div class="d-sm-flex d-none align-items-center">
            <div class="col-md-12 col-12 mb-4">
              <input type="text" id="bs-rangepicker-basic" class="form-control daterangepickr bg-label-secondary">
            </div>
          </div>
        </div>
        <div class="card-body">
          <div id="lineChart"></div>
        </div>
      </div>
    </div>
    <!-- /Line Chart -->
    @endif
    @if(permissionCheck(['dashboard_announcement','All Permission']))
    <div class="row">
      <div class="col-12 mt-3">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h5 class="card-header">{{ __('adminstaticword.Announcement') }}</h5>
        </div>
      </div>
    </div>
    <div class="card mb-2">
      @if($announcement_list->isNotEmpty())
        <div class="card-datatable table-responsive">
            <table class="datatables-ajax table">
              <thead>
                <tr>
                  <th>{{ __('adminstaticword.Title') }}</th>
                  <!-- <th>{{ __('adminstaticword.CreatedBy') }}</th> -->
                  <th>{{ __('adminstaticword.Program') }}</th>
                  <th>{{ __('adminstaticword.Course') }}</th>
                  <th>{{ __('adminstaticword.Section') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th>{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody>

            @foreach($announcement_list as $key=>$value)
            <tr>
              <td>{{$value->name}}</td>
              <!-- <td>
              <div>{{$value->created_by}}</div>
              <small class="text-muted">Publish on 
              @if($value->publish_on)
              {{Carbon::createFromFormat('Y-m-d',$value->publish_on)->format('d-M-Y');}}
              @endif
              </small>
              </td> -->
              <td>{{$value->p_name ?? '-' }}</td>
              <td>{{$value->c_title ?? '-' }}</td>
              <td>{{ $value->section_name ?? '-' }}</td>
              <td>

                    @if($value->is_active == 'y')
                      <span id="status_{{$value->announcements_id}}" class="badge  bg-label-success">Active</span>
                    @else
                      <span id="status_{{$value->announcements_id}}" class="badge  bg-label-danger">Inactive</span>
                    @endif
                  </td>
                  <td class="text-center">


                    <div class="d-inline-block"> 
                      <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a> 
                      <div class="dropdown-menu dropdown-menu-end m-0"> 
                        @if(permissionCheck(['announcement_update','All Permission']))
                        
                          <a class="dropdown-item change-status" href="{{route('announcement.update',$value->announcements_id)}}">Edit</a>
                        
                        @endif
                        <div class="dropdown-divider"></div>
                        @if(permissionCheck(['admin_announcement_view','All Permission']))
                          <a class="dropdown-item change-status" href="{{route('announcement.view',$value->announcements_id)}}">View</a>
                        @endif
                          <div class="dropdown-divider"></div>
                        @if(permissionCheck(['admin_announcement_inactivate','All Permission']))
                          <a href="javascript:;" class="dropdown-item change-status status_dd_{{$value->announcements_id}}" data-id="{{$value->announcements_id}}" data-action="{{ route('announcement.change_status') }}" inverse-status="{{ ($value->is_active=='n' ? 'y' : 'n') }}">{{ ($value->is_active=='n' ? "Activate" : "Inactivate") }}</a>
                        @endif
                        </div> 
                    </div>


                  </td>
                  
                </tr>
                @endforeach
              </tbody>


            </table>
        </div>
      @else
          {{-- <div>No announcements found.</div> --}}
          <div class="card-body text-center">
            <img src="{{ url('/images/default/announcement_icon.png') }}" alt="Announcement icon" class="img-fluid w-45 mt-4">
            <h5 class="card-title">Ready to share an announcement?</h5>
            <p class="card-text">Inform the organization about anything. Click on the button below to create your first announcement.</p>
            <a href="{{url('/announcement/create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{url('/announcement/create')}}" data-title="New Announcement">
              <i class="ti ti-plus me-1"></i>Announcement
            </a>
          </div>
      @endif
    </div>
    @endif
  </div>
  @if(permissionCheck(['dashboard_teacher_activity','All Permission']))
  <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
    <div class="align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-4">
      <h6 class="card-header">Teacher Activity</h6>
      @if(count($today_list)>0)
        @foreach($today_list as $key=>$value)
        <div class="card mt-2">
          <div class="card-body">
            <div class="dropdown">
              <button class="btn p-0 show float-end card-close" type="button" id="salesByCountryTabs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                <i class="ti ti-x ti-sm text-muted"></i>
              </button>
            </div>
            <ul class="p-0 m-0">
              <li class="d-flex align-items-center align-items-md-stretch">
                @if(!empty($value->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$value->user_img))
                  <img src="{{AWS_PATH_SHOW}}/profile_img/{{$value->user_img}}" alt="{{$value->full_name}}" class="rounded-circle me-3" width="34" height="34">
                @else
                  <img src="{{ Avatar::create($value->full_name)->toBase64() }}" alt="{{$value->full_name}}" class="rounded-circle me-3" width="34" height="34">
                @endif
                <!-- <img src="{{asset(theme.'assets/img/avatars/1.png')}}" alt="User" class="rounded-circle me-3" width="34"> -->
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <div class="d-flex align-items-center">
                      <h6 class="mb-0 me-1">{{$value->full_name}}</h6>
                    </div>
                    <small class="text-muted">No. of class : {{$value->total_class}}</small>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
        @endforeach
      @else
        <div class="card mt-2 text-center"> 
          <div class="card-body">
            <h5 class="card-title">
              <img src="{{ url('/images/logo/Rectangle.png') }}" />
            </h5>
            <p class="card-text">Whoa! It seems that all the teachers are free today</p>
            @if(permissionCheck(['routine.create','All Permission']))
            <a href="{{route('routine.create')}}" class="btn btn-primary btn-sm waves-effect waves-light"><i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Add')}} {{ __('adminstaticword.Routine')}}</a>
            @endif
          </div>
        </div>
      @endif
    </div>
  </div>
  @endif
</div>

@endsection

@section('scripts')

<script>

  var page = "{{__('adminstaticword.Announcement')}}",
      ajaxUrl = "{{route('announcement.index')}}",
      ajaxUpdateStatusUrl = "",
      ajaxStudentEngagement = "{{route('admin.student_engagement')}}";
  /**
   * DataTables Basic
   */

   'use strict';

  // datatable (jquery)
  $(function () {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: "{{route('ajax.getFirstLoginAlert')}}",
      type:"get",
      dataType : "json",
      success: function (data) {
        if(data.success) {
          $('.modal[data-id="firstLoginModal"] .modal-body').html(data.html);
          $('.modal[data-id="firstLoginModal"]').modal('show');
        }
      }
    });

    var dt_multilingual_table = $('.datatables-ajax');

    // Multilingual DataTable
    // --------------------------------------------------------------------
    if (dt_multilingual_table.length) {
      var table_language = dt_multilingual_table.DataTable({
        order: [[ 1, 'desc' ]],
        columnDefs: [
          {
            // Actions
      /*      targets: -1,
            title: 'Actions',
            orderable: false,
            searchable: false,
            render: function (data, type, full, meta) {
              return (
                '<div class="d-inline-block">' +
                '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a>' +
                '<div class="dropdown-menu dropdown-menu-end m-0">' +
                '<a href="javascript:;" class="dropdown-item">Details</a>' +
                '<a href="javascript:;" class="dropdown-item">Archive</a>' +
                '<div class="dropdown-divider"></div>' +
                '<a href="javascript:;" class="dropdown-item text-danger delete-record">Delete</a>' +
                '</div>' +
                '</div>'
              );
            }*/
          }
        ],
        language: {
          searchPlaceholder: "Search announcement here"
        }
      });
    }

    // Filter form control to default size
    // ? setTimeout used for multilingual table initialization
    setTimeout(() => {
      $('.dataTables_filter .form-control').removeClass('form-control-sm');
      $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 300);
  });

  $(function () {
    loadDateRangePicker();
    let cardColor, headingColor, labelColor, borderColor, legendColor;
    if (isDarkStyle) {
      cardColor = config.colors_dark.cardColor;
      headingColor = config.colors_dark.headingColor;
      labelColor = config.colors_dark.textMuted;
      legendColor = config.colors_dark.bodyColor;
      borderColor = config.colors_dark.borderColor;
    } else {
      cardColor = config.colors.cardColor;
      headingColor = config.colors.headingColor;
      labelColor = config.colors.textMuted;
      legendColor = config.colors.bodyColor;
      borderColor = config.colors.borderColor;
    }

    // Color constant
    const chartColors = {
      column: {
        series1: '#826af9',
        series2: '#d2b0ff',
        bg: '#f8d3ff'
      },
      donut: {
        series1: '#fee802',
        series2: '#3fd0bd',
        series3: '#826bf8',
        series4: '#2b9bf4'
      },
      area: {
        series1: '#29dac7',
        series2: '#60f2ca',
        series3: '#a5f8cd'
      }
    };
    // Line Chart
    // --------------------------------------------------------------------
    const lineChartEl = document.querySelector('#lineChart');

    setTimeout(function() {
      callStudentEngagement(true);
    }, 500);
      
    $('#bs-rangepicker-basic').on('apply.daterangepicker', function(ev, picker) {
      callStudentEngagement(false);   
    });

    function callStudentEngagement(init)
    {
      var startDate = moment($('#bs-rangepicker-basic').data('daterangepicker').startDate).format('YYYY-MM-DD');
      var endDate = moment($('#bs-rangepicker-basic').data('daterangepicker').endDate).format('YYYY-MM-DD');
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxStudentEngagement,
        type:"get",
        data:{start_date:startDate,end_date:endDate},
        dataType : "json",
        success: function (response) {
          loadLineChart(response,init);
        },
        error: function (error) {
          console.log(error);
        }
      });
    }

    function loadLineChart(chartData,init)
    {
      var lineChartConfig = {
        chart: {
          height: 400,
          type: 'line',
          parentHeightOffset: 0,
          zoom: {
            enabled: false
          },
          toolbar: {
            show: false
          }
        },
        series: [
          {
            data: chartData.lineChart.series
          }
        ],
        markers: {
          strokeWidth: 7,
          strokeOpacity: 1,
          strokeColors: [cardColor],
          colors: [config.colors.warning]
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'straight'
        },
        colors: [config.colors.warning],
        grid: {
          borderColor: borderColor,
          xaxis: {
            lines: {
              show: true
            }
          },
          padding: {
            top: -20
          }
        },
        tooltip: {
          custom: function ({ series, seriesIndex, dataPointIndex, w }) {
            return '<div class="px-3 py-2">' + '<span>' + series[seriesIndex][dataPointIndex] + '%</span>' + '</div>';
          }
        },
        xaxis: {
          categories: chartData.lineChart.categories,
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            style: {
              colors: labelColor,
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: labelColor,
              fontSize: '13px'
            }
          }
        }
      };
      if (typeof lineChartEl !== undefined && lineChartEl !== null) {
        if (window.myChart)
          window.myChart.destroy();

        window.myChart = new ApexCharts(lineChartEl, lineChartConfig);
        window.myChart.render();
      }
    }

  })



 $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).attr('inverse-status');
    var ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
            //alert(status);
          } else { 
            toastr.success(response.success);
            // loadDT(dt_ajax_table, config);
            
            var status_button = '#status_' + id;
            var status_dd_button = '.status_dd_' + id;
            if(status == 'y')
            {
              $(status_button).removeClass();
              $(status_button).addClass('badge  bg-label-success');
              $(status_button).text("Active");             
              $(status_dd_button).text('Inactive');

             // $(status_dd_button).data('inverse-status').text('n');
              $(status_dd_button).attr('inverse-status','n');

            }
            else if(status == 'n')
            {
              $(status_button).removeClass();
              $(status_button).addClass('badge bg-label-danger');
              $(status_button).text("Inactive");
              $(status_dd_button).text('Active');

              $(status_dd_button).attr('inverse-status','y');
            }
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });
</script>
@endsection