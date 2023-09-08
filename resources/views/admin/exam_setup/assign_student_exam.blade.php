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

      <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assign') }} : <sapn style="color: #3dcd19fa">{{$per_info->name}}</sapn></small>  
        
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
                  <a class="nav-link" data-toggle="tab" href="#already_assign" role="tab" aria-controls="profile" data-tab="already_assigned">{{ __('adminstaticword.Already') }} {{ __('adminstaticword.Assign')}}</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#new_assign" role="tab" aria-controls="home" data-tab="assign">{{ __('adminstaticword.New') }} {{ __('adminstaticword.Assign') }}</a>
                </li>
               
               
              </ul>
              <div class="tab-content">
               
                <div class="tab-pane active" id="already_assign" role="tabpanel">
                  <div class="box-body">
                    <div class="box box-primary">
                      <br>
                      <b>Note : </b> In order to fetch {{ __('adminstaticword.Already') }} {{ __('adminstaticword.Assign')}} the list of student, please select the course and the respective group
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
                            <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                            <select class="form-control js-example-basic-single" name="course_id" id="course_id" required>
                              <option value="" selected > 
                               {{ __('adminstaticword.Select') }}
                              </option>

                              @foreach($course_list as $key=>$value)
                              <option value="{{$value->id}}">{{$value->title}}</option>

                              @endforeach
                             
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
                          <a href="" class="btn btn-warning">{{ __('adminstaticword.Clear') }}</a>&nbsp;
                         <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Search') }}</button>

                              
                        </center> 
                      </div>
                    </div>

                    <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">
                      {{csrf_field()}}
                    <div class="table-responsive">

                      

                        <div class="pull-right">
                          <a href="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;
                          <button name="submit" value="delete" class="btn btn-danger add_qustion" ><i class="fa fa-fw fa-trash-o" aria-hidden="true"></i> {{ __('adminstaticword.Delete') }}</button>
                        </div>
                   
                        <table id="AlreadyAssignStudentDataTable" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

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
                    </div>
                  </form>
                   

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
                            <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                            <select class="form-control js-example-basic-single" name="course_id" id="course_id" required>
                              <option value="" selected > 
                               {{ __('adminstaticword.Select') }}
                              </option>

                              @foreach($course_list as $key=>$value)
                              <option value="{{$value->id}}">{{$value->title}}</option>

                              @endforeach
                             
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
                          <a href="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}" class="btn btn-warning">{{ __('adminstaticword.Clear') }}</a>&nbsp;
                         <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Search') }}</button>

                              
                        </center> 
                      </div>
                    </div>

                      
                    <div class="table-responsive">

                      <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">
                      {{csrf_field()}}

                      <div class="pull-right">
                      <a href="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;

                      <button name="submit" value="submit" class="btn btn-info add_qustion" ><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Assign') }}</button>
                      </div>
                   
                        <table id="assignStudentDataTable" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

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

</section>

 
@endsection

@section('scripts')

<script>
const oTable_already = $('#AlreadyAssignStudentDataTable');
const oTable = $('#assignStudentDataTable');

setTimeout( function() {
  initAlreadyAssignStudentDataTable();
}, 1000);

function initAlreadyAssignStudentDataTable()
{
  oTable_already.DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax: '{!! $dt_ajax_url !!}',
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

function initAssignStudentDataTable()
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
    if ($.fn.DataTable.isDataTable('#assignStudentDataTable')) {
      oTable.DataTable().clear().destroy();
    }
    initAssignStudentDataTable();
  } else {
    if ($.fn.DataTable.isDataTable('#AlreadyAssignStudentDataTable')) {
      oTable_already.DataTable().clear().destroy();
    }
    initAlreadyAssignStudentDataTable();
  }
});

</script>

@endsection  



  

