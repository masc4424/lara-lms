@extends("admin/layouts.master")
@section('title','Question')
@section("body")

@section('stylesheets')
<style type="text/css">
  .box1{
    position: relative;
    border-radius: 3px;
    background: #ffffff;

    margin-bottom: 20px;
    width: 100%;
    box-shadow: 0 1px 1px rgb(0 0 0 / 10%);
  }
</style>



@endsection


<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Examination') }}

      <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Assign') }} : <sapn style="color: #3dcd19fa">{{$per_info->name}}</sapn></small>  
        
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

       <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('exam_setup')}}">{{ __('adminstaticword.Back') }} </a></li>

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



<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-xs-12">
      <div class="box1 box-primary" >

        <div class="row">
          <div class="col-sm-12">
            <div class="vertical-tabs">
              <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item active">
                  <a class="nav-link" data-toggle="tab" href="#already_assign" role="tab" aria-controls="profile">{{ __('adminstaticword.Already') }} {{ __('adminstaticword.Assign')}}</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#new_assign" role="tab" aria-controls="home" data-tab="assign">{{ __('adminstaticword.New') }} {{ __('adminstaticword.Assign') }}</a>
                </li>
               
               
              </ul>
              <div class="tab-content">
               
                <div class="tab-pane active" id="already_assign" role="tabpanel">
                  <div class="box-body">
                    <div class="row">
                   
                      <!-- ./col -->
                      <div class="col-lg-4 col-xs-6">
                        <!-- small box -->
                        <div class="small-box bg-aqua">
                          <div style="padding-left: 5px;">
                            <div class="row">
                               <div class="col-xs-6"><p>Exam Name</p></div>
                               <div class="col-xs-6 pull-right"><p>{{$per_info->name}}</p></div>
                            </div>
                            <br>
                            <div class="row">
                               <div class="col-xs-6"><p>Exam Schedule ID</p></div>
                               <div class="col-xs-6 pull-right"><p>{{$per_info->schedule_id}}</p></div>
                            </div>
                          </div>
                        </div>
                      </div>

              
                      <!-- ./col -->
                      <div class="col-lg-4 col-xs-6">
                        <!-- small box -->
                        <div class="small-box bg-green">
                          <div style="padding-left: 5px;">
                            <div class="row">
                               <div class="col-xs-6"><p>Start Data & Time</p></div>
                               <div class="col-xs-6 pull-right"><p>{{$per_info->start_time}}</p></div>
                            </div>
                            <br>
                           <div class="row">
                              <div class="col-xs-6"><p>Expiry Data & Time</p></div>
                              <div class="col-xs-6 pull-right"><p>{{$per_info->end_at}}</p></div>
                            </div>
                          </div>
                        </div>
                      </div>


                      <!-- ./col -->
                      <div class="col-lg-4 col-xs-6">
                        <!-- small box -->
                        <div class="small-box bg-yellow">
                          <div style="padding-left: 5px;">
                            <div class="row">
                               <div class="col-xs-6"><p>Count Of Student</p></div>
                               <div class="col-xs-6 pull-right"><p></p></div>
                            </div>
                            <br>
                            <div class="row">
                               <div class="col-xs-6"><p>{{$count_student}}</p></div>
                               <div class="col-xs-6 pull-right"></div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    
                    <div class="box">
                      <h3 class="box-title">Assigned Teacher to this Examinamtion</h3>

                      <br>

                      <div class="box">
                        <br>
                      
                          <h4 class="box-title">How do you prefer to assign student to the teacher ? </h4>
                          <br>

                          <div class="form-group">
                            <div class="col-sm-12">
                              <label class="radio-inline"> <input type="radio" class="calculate_process" name="season" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Automatic"> Automatic </label>
                              <label class="radio-inline"> <input type="radio" class="calculate_process" name="season" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Manually"> Manually </label>
      
                            </div>
                          </div>
                          <br>
                          <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignExamTeacherStudent',$per_info->examination_id)}}">
                          {{csrf_field()}}
                          <div class="table-responsive">
                            <div class="pull-right" style="    margin-bottom: 10px;">

                              <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;

                              <button  type="submit" name="submit" value="submit" class="btn btn-success add_qustion" title=""><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Integrated') }} {{__('adminstaticword.Teacher')}}  & {{__('adminstaticword.Student')}}</button>
                             

                            </div>
                            

                            <table  class="table table-bordered table-striped table-responsive display nowrap" width="100%">

                             
                              <tbody>
                                @foreach($teacher_info as $key=>$value)
                                <tr>
                                  <td>{{$value->fname}} {{$value->lname}} : [{{$value->id}}] <br>
                                    <small>{{$value->email}}</small>
                                  </td>
                                  <td>Assigned Student</td>
                                  <td><input type="text" name="assigned_teacher_student[{{$value->assign_exam_teacher_id}}]"  value="{{$value->student_count}}" class="assigned_student_amount"></td>
                                  <td>
                                    <a  href="{{route('exam_setup.assignTeacherExamDelete',$value->assign_exam_teacher_id)}}"  class="btn btn-danger"><i class="fa fa-fw fa-trash-o"></i>
                                    </a>

                                    <a class="btn btn-primary  teacher_student_details" data-toggle="modal" data-target="#myModalJ" href="#" model-data="{{$value->assign_exam_teacher_id}}"><i class="fa fa-eye"></i>
                                    </a>
                                  </td>
                                </tr>
                                @endforeach

                              
                                      
                              </tbody>
                            </table>

                              
                          </div>
                        </form>

                      </div>
                  
                    </div>




                  </div>
                  <!-- /.box-body -->
                </div>

                <div class="tab-pane " id="new_assign" role="tabpanel">
                  <div class="box-body">
                    <div class="box box-primary">
                      <br>
                      <b>Note : </b> In order to fetch the list of student, please select the course and the respective group
                      <br>
                      <div class="box-header ">

                        

                        <div class="box-tools pull-right">
                          <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                          </button>
                         
                        </div>
                      </div>
                      <!-- /.box-header -->
                      <div class="box-body">

                        <br>
                        <div class="row">
                          <div class="col-md-6"> 
                            <label for="role">{{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                            <select class="form-control js-example-basic-single" name="" id="" required>
                              <option value="" selected > 
                               {{ __('adminstaticword.Select') }}
                              </option>
                            </select>
                          </div>
                          <div class="col-md-6"> 
                            <label for="role">{{ __('adminstaticword.Group') }}: <sup class="redstar">*</sup></label>
                            <select class="form-control js-example-basic-single" name="" id="" required>
                              <option value="" selected > 
                               {{ __('adminstaticword.Select') }}
                              </option>
                            </select>
                          </div>
                        </div>

                        <br>

                       

                      </div>
                      <div class="box-footer">
                        <center>
                          <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}" class="btn btn-warning">{{ __('adminstaticword.Clear') }}</a>&nbsp;
                         <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Search') }}</button>

                              
                        </center> 
                      </div>
                    </div>

                      
                    <div class="table-responsive">

                      <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}">
                      {{csrf_field()}}

                      <div class="pull-right">
                      
                      <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;

                      <button name="submit" value="submit" class="btn btn-info add_qustion" >{{ __('adminstaticword.Assign') }}</button>
                      </div>
                   
                        <table id="assignTeacherDataTable" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

                          <thead>
                           <tr>
                              <th>#</th>
                             
                              <th>{{ __('adminstaticword.UserId') }}</th>
                              <th>{{ __('adminstaticword.Name') }}</th>
                              <th>{{ __('adminstaticword.EmailId') }} </th>
                              <th>{{ __('adminstaticword.Action') }}</th>
                            </tr>
                          </thead>

                          <tbody>
                                  
                          </tbody>
                        </table>
                      </form>
                    </div>
                  </div>
                  <!-- /.box-body -->
                 
                </div>


              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



    <!--Model start-->
  <div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

      </div>
    </div>
  </div>
  <!--Model close --> 

</section>

 
@endsection

@section('scripts')

<script>

const oTable = $('#assignTeacherDataTable');





function initAssignTeacherDataTable()
{
  oTable.DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax: '{!! $dt_ajax_url_new !!}',
    scrollY: 450,
    scrollX: true,
    scrollCollapse: true,
    paging: true,
    columnDefs: [
    { "width": 50, "targets": 1 },
   
    ],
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

$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
  if($(this).attr('data-tab') == 'assign') {
    if ($.fn.DataTable.isDataTable('#assignTeacherDataTable')) {
      oTable.DataTable().clear().destroy();
    }
    initAssignTeacherDataTable();
  } 
});

$('.calculate_process').on('change',function(){
  var calculate_process = $(this).val();
  $('.assigned_student_amount').val('');

  if(calculate_process == 'Automatic')
  {

    var student_count = Number($(this).attr('mata-student'));
    var teacher_count = Number($(this).attr('mata-teacher'));
    var remainder = student_count % teacher_count;
    var devided_val = parseInt(student_count / teacher_count);
    var lastRecode = devided_val + remainder;
    var ch = 0;
    $('.assigned_student_amount').each(function($i){
      if(ch == 0)
      {
        $(this).val(lastRecode);
      }
      else
      {
        $(this).val(devided_val);
      }
      
      $ch = 1;
    });


  }
  
  //console.log(calculate_process,',',student_count,',',teacher_count);

});


$('.teacher_student_details').on('click',function(){


  $('.modal-content').html('');
  var urlLike = "{{route('exam_setup.assignTeacherExamDetails','@@@')}}";
  var assign_exam_teacher_id = $(this).attr('model-data');
  urlLike = urlLike.replace('@@@',assign_exam_teacher_id);
  //console.log(question_id);

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,


    data: {assign_exam_teacher_id: assign_exam_teacher_id},
    success:function(data){   
      $('.modal-content').append(data);
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

</script>

@endsection 



  

