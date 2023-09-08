@extends('admin.layouts.master')
@section('title', 'Dashboard - Teacher')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Dashboard') }}
    <small>{{ __('adminstaticword.Teacher') }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> {{ __('adminstaticword.Home') }}</a></li>
    <li><a href="#">{{ __('adminstaticword.Teacher') }}</a></li>
    <li class="active">{{ __('adminstaticword.Dashboard') }}</li>
  </ol>
</section>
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
                  <div class="filter-exam">
                    <form class="form-papers" name="form_alloted_papers" method="post" action="{{Route('teacher.searchpapers')}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="search_for" value="alloted_papers">
                      <div class="row">
                        <div class="col-md-12 col-sm-12">
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Course</label>
                                <select class="form-control select2" name="course" style="width: 100%;">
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
                                <select class="form-control select2" name="subjective_exam" style="width: 100%;">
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
                                <select class="form-control select2" name="exam_status" style="width: 100%;">
                                  <option value="">Choose the status of the exam</option>
                                  <option value="p">Pending</option>
                                  <option value="c">Completed</option>
                                  <option value="nas">Not Attempted by the Student</option>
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
                          <div class="row">
                            <div class="col-sm-4 col-xs-12 pull-right">
                              <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">Search Exam <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="subjective-exam-list" id="alloted_papers_list_container">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="table-responsive">
                          <table id="alloted_papers_list" class="table table-bordered table-striped">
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
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="completed-papers" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are completed by you</h4></div>
                  </div>
                  <div class="filter-exam">
                    <form class="form-papers" name="form_completed_papers" method="post" action="{{Route('teacher.searchpapers')}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="search_for" value="completed_papers">
                      <div class="row">
                        <div class="col-md-10 col-sm-12">
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Course</label>
                                <select class="form-control select2" name="course" style="width: 100%;">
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
                                <select class="form-control select2" name="subjective_exam" style="width: 100%;">
                                  <option value="">Select the subjective exam</option>
                                  <option value="">Test Exam - 1</option>
                                  <option value="">Test Exam - 2</option>
                                  <option value="">Test Exam - 3</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Status</label>
                                <select class="form-control select2" name="exam_status" style="width: 100%;">
                                  <option value="">Choose the status of the exam</option>
                                  <option value="1">Saved</option>
                                  <option value="2">Yet to Start</option>
                                  <option value="3">Completed</option>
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
                          <div class="row">
                            <div class="col-sm-4 col-xs-12 pull-right">
                              <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">Search Exam <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="subjective-exam-list" id="completed_papers_list_container">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="table-responsive">
                          <table id="completed_papers_list" class="table table-bordered table-striped">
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
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="pending-papers" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are pending for you</h4></div>
                  </div>
                  <div class="filter-exam">
                    <form class="form-papers" name="form_pending_papers" method="post" action="{{Route('teacher.searchpapers')}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="search_for" value="pending_papers">
                      <div class="row">
                        <div class="col-md-10 col-sm-12">
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Course</label>
                                <select class="form-control select2" name="course" style="width: 100%;">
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
                                <select class="form-control select2" name="subjective_exam" style="width: 100%;">
                                  <option value="">Select the subjective exam</option>
                                  <option value="">Test Exam - 1</option>
                                  <option value="">Test Exam - 2</option>
                                  <option value="">Test Exam - 3</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Status</label>
                                <select class="form-control select2" name="exam_status" style="width: 100%;">
                                  <option value="">Choose the status of the exam</option>
                                  <option value="1">Saved</option>
                                  <option value="2">Yet to Start</option>
                                  <option value="3">Completed</option>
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
                          <div class="row">
                            <div class="col-sm-4 col-xs-12 pull-right">
                              <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">Search Exam <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="subjective-exam-list" id="pending_papers_list_container">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="table-responsive">
                          <table id="pending_papers_list" class="table table-bordered table-striped">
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
  initExamLists('#completed_papers_list');
  initExamLists('#pending_papers_list');
  $(".datetimepicker").datetimepicker({
    format: 'DD-MM-YYYY H:m:s',
  });
});
$(".form-papers").on('submit',function( event ) {
  event.preventDefault();
  var searchFor = $(this).find('input[name="search_for"]').val();
  var listContainer = $('#'+searchFor+'_list_container');;
  var listTable = '#'+searchFor+'_list';
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: $(this).attr('action'), 
    type: "POST",
    data: $(this).serialize(),
    success: function (result) {
      if(result.success == true)
      {
        listContainer.html(result.html);
        initExamLists(listTable);
      }
      // when call is sucessfull
    },
    error: function (err) {
    // check the err for error details
    }
  }); // ajax call closing
});


function initExamLists(listTable)
{
  var type = listTable.replace("_papers_list", "").replace("#", "").toLowerCase().replace(/\b[a-z]/g, function(letter) {
                return letter.toUpperCase();
              });
  $(listTable).DataTable({
    'paging'      : true,
    'lengthChange': false,
    'searching'   : true,
    'ordering'    : true,
    'info'        : true,
    'autoWidth'   : true,
    "language": {
      "emptyTable": "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Exams "+type+" Yet !</p>"
    }
  })
}
</script>
@endsection