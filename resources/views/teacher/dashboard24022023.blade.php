@extends('admin.layouts.master')
@section('title', 'Dashboard - Teacher')
@section('body')
<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Dashboard') }} {{ __('adminstaticword.Teacher') }}
        
    </h3>

    <ol class="breadcrumb">
      <li><a href="/"><i class="fa fa-dashboard"></i> {{ __('adminstaticword.Home') }}</a></li>
      
    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>
<section class="content teacher-dashboard">
  <!-- Main row -->
  <div class="row">
    <div class="col-sm-12">
      <div class="box box-solid">
        <div class="box-body">
          <div class="vertical-tabs">
            <ul class="nav nav-tabs mb-2 text-center" role="tablist">
              <li class="nav-item active">
                <a class="nav-link" data-toggle="tab" href="#alloted-papers" role="tab" aria-controls="Alloted Papers">Alloted Papers - {{$alloted_papers}}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#completed-papers" role="tab" aria-controls="Completed Papers">Completed Papers - {{$complete_papers}}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#pending-papers" role="tab" aria-controls="Pending Papers">Pending Papers - {{$not_complete_papers}}</a>
              </li>
            </ul>
            <div class="tab-content">
              <div class="tab-pane active" id="alloted-papers" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are assigned to you</h4></div>
                  </div>

                  <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <form id="exam_e" name="examination_list">
                        <input type="hidden" name="exam_type" value="e">
                        <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Course</label>
                                  <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                                    <option value="">Select a course</option>
                                    @foreach($course_list as $course)
                                    <option value="{{$course->id}}">{{$course->title}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Exam</label>
                                  <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                                    <option value="">Select the subjective exam</option>
                                    @foreach($examination_list as $value)
                                    <option value="{{$value->examination_id}}">{{$value->name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Status</label>
                                  <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                                    <option value="">Choose the status of the exam</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Completed</option>
                                    <option value="3">Not Attempted by the</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="row">
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Start Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Expiry Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                      </form>
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>


                  <div class="box box-solid" id="alloted_papers_list_container">
                    <div class="box-body">
                      <div class="table-responsive">
                        <table id="alloted_papers_list" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                          <thead>
                            <tr>
                              <th>Exam Name</th>
                              <th>Course</th>
                              <th>Student Name</th>
                              <th>Deadline</th>
                              <th>Status</th>
                              <th>Actions</th> 
                            </tr>
                          </thead>
                          <tbody>       
                          </tbody>
                        </table>
                      </div>
                      </div>
                    <!-- /.box-body -->
                  </div>


                </div>
              </div>
              <div class="tab-pane" id="completed-papers" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are completed by you</h4></div>
                  </div>
                   <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <form id="exam_e" name="examination_list">
                        <input type="hidden" name="exam_type" value="e">
                        <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Course</label>
                                  <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                                    <option value="">Select a course</option>
                                    @foreach($course_list as $course)
                                    <option value="{{$course->id}}">{{$course->title}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Exam</label>
                                  <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                                    <option value="">Select the subjective exam</option>
                                    @foreach($examination_list as $value)
                                    <option value="{{$value->examination_id}}">{{$value->name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Status</label>
                                  <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                                    <option value="">Choose the status of the exam</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Completed</option>
                                    <option value="3">Not Attempted by the</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="row">
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Start Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Expiry Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                      </form>
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>
                  <div class="box box-solid" id="completed_papers_list_container">
                    <div class="box-body">
                      
                      <div class="table-responsive">
                        <table id="completed_papers_list" class="table table-bordered table-striped">
                          <thead>
                            <tr>
                              <th>Exam Name</th>
                              <th>Course</th>
                              <th>Student Name</th>
                            <!--   <th>Deadline</th>
                              <th>Status</th>
                              <th>Actions</th>  -->
                            </tr>
                          </thead>
                          <tbody>
                          </tbody>
                        </table>
                      </div>
                      
                    </div>
                  </div>
                </div>
              </div>


              <div class="tab-pane" id="pending-papers" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are pending for you</h4></div>
                  </div>
                  <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <form id="exam_e" name="examination_list">
                        <input type="hidden" name="exam_type" value="e">
                        <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Course</label>
                                  <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                                    <option value="">Select a course</option>
                                    @foreach($course_list as $course)
                                    <option value="{{$course->id}}">{{$course->title}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Exam</label>
                                  <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                                    <option value="">Select the subjective exam</option>
                                    @foreach($examination_list as $value)
                                    <option value="{{$value->examination_id}}">{{$value->name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Status</label>
                                  <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                                    <option value="">Choose the status of the exam</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Completed</option>
                                    <option value="3">Not Attempted by the</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="row">
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Start Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-xs-6">
                                    <div class="form-group">
                                      <label>Exam Expiry Date</label>
                                      <div class="input-group date">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                      </form>
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>
                  <div class="box box-solid" id="pending_papers_list_container">
                    <div class="box-body">
                    
                      <div class="table-responsive">
                        <table id="pending_papers_list" class="table table-bordered table-striped">
                         <thead>
                            <tr>
                              <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Name') }}</th>
                              <th>{{ __('adminstaticword.Status') }}</th>
                              <th>{{ __('adminstaticword.Duration') }} </th>
                              <th>{{ __('adminstaticword.Schedule') }}</th>
                              <th>{{ __('adminstaticword.Teachers') }} {{ __('adminstaticword.Assigned') }}</th>
                              <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assigned') }}</th>
                              <th >{{ __('adminstaticword.Action') }}</th>
                            </tr>
                          </thead>
                          <tbody>
                          </tbody>
                        </table>
                      </div>
                    
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</section>

@endsection

@section('scripts')
<script type="text/javascript">

$( document ).ready(function() {
  initExamLists('#alloted_papers_list');
  // initExamLists('#completed_papers_list');
  // initExamLists('#pending_papers_list');
  $(".datetimepicker").datetimepicker({
    format: 'DD-MM-YYYY H:m:s',
  });
});

function initExamLists(listTable)
{
  var type = listTable.replace("_papers_list", "").replace("#", "").toLowerCase().replace(/\b[a-z]/g, function(letter) {
  return letter.toUpperCase();
  });
  $(listTable).DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax: '{!! $dt_ajax_url !!}',
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Question created Yet !</p><center>hgjhghjg</center>"
    },
    scrollY: 600,
    scrollX: true,
    scrollCollapse: true,
    paging: true,
    columnDefs: [
      {
        render: function (data, type, full, meta) {
          return "<div class='text-wrap'>" + data + "</div>";
        },
        targets: 0
      },
      {
        orderable: false, targets: 1
      },
      
    ],
    columns: [
 
      { "width": "90%", "orderData": 1 },
  
    ],
    aoColumns: [
      { "sWidth": "10%" }, // 1st column width 
      { "sWidth": "70%" }, // 2nd column width 
      { "sWidth": "20%" } // 3rd column width and so on 
    ],

    fnDrawCallback: function (oSettings) {

     MathJax.Hub.Typeset();

      if($("#combination_table").find('.dataTables_empty').length==0 && $("#combination_table_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
        $("#combination_table_length").parent().next('.col-sm-6').html(examTypeButton);
      }
    },

    @php if(isset($dt_fixed_columns) && $dt_fixed_columns > 0) { @endphp
    fixedColumns:   {
            leftColumns: {{ $dt_fixed_columns }}
    },
    @php } @endphp
    ordering: {{$dt_ordering}},
    @php 
            if( isset($columnSort) && $columnSort > 0) { 
    @endphp
    columns: [
            @foreach( $columnSort as $column )
    { targets: {{ $column['targets'] }} , orderable:  {{ $column['orderable'] }} },
            @endforeach
    ],
    @php 
      }
    @endphp 

  });
}
</script>
@endsection