@extends('admin/layouts.master')
@section('title', __('adminstaticword.Holiday').' - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Holidays') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Holidays') }}</li>
  </ol>
</section>

<section class="content">
@include('admin.message')
<div class="row">
  <div class="col-xs-12">
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">List of all {{ __('adminstaticword.Holidays') }}</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row">
          <div class="col-md-10">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#holiday" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Holiday') }}">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary holiday_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
          </div>
          <div class="col-md-2">
            <a data-toggle="modal" data-target="#holiday_create_modal" class="btn btn-block btn-primary py-4" title="{{ __('adminstaticword.Add')}} {{ __('adminstaticword.Holiday')}}"><i class="fa fa-plus"></i> {{ __('adminstaticword.Add')}} {{ __('adminstaticword.Holiday')}}</a>
          </div>
        </div>
        <div class="table-responsive">
          <table id="holiday" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Name') }}</th>
                <th>{{ __('adminstaticword.Date') }}</th>
                <th>{{ __('adminstaticword.Semester') }}</th>
                <th class="text-center">{{ __('adminstaticword.Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Independence Day</td>
                <td>15-Aug-23</td>
                <td>All</td>
                <td class="action-column">
                  <a class="btn btn-primary" href="javascript:void(0);"><i class="glyphicon glyphicon-pencil"></i></a>
                  <form class="d-inline-flex" method="post" action="{{route('holiday.edit',1)}}
                    "data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button onclick="return confirm('Are you sure you want to delete?')"  type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                  </form>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>Diwali</td>
                <td>11-Nov-23 till 14-Nov-23</td>
                <td>Class 4 <a href="javascript:void(0);">+10 More</a></td>
                <td class="action-column">
                  <a class="btn btn-primary" href="javascript:void(0);"><i class="glyphicon glyphicon-pencil"></i></a>
                  <form class="d-inline-flex" method="post" action="{{route('holiday.edit',1)}}
                    "data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button onclick="return confirm('Are you sure you want to delete?')"  type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                  </form>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td>Christmas</td>
                <td>25-Dec-23 till 26-Dec-23</td>
                <td>Class 1 <a href="javascript:void(0);">+5 More</a></td>
                <td class="action-column">
                  <a class="btn btn-primary" href="javascript:void(0);"><i class="glyphicon glyphicon-pencil"></i></a>
                  <form class="d-inline-flex" method="post" action="{{route('holiday.edit',1)}}
                    "data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button onclick="return confirm('Are you sure you want to delete?')"  type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                  </form>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>	

<!--Create Model start-->
<div class="modal fade" id="holiday_create_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-id="#holiday_create_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Holiday') }} </h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="holiday_create" method="post" data-parsley-validate class="form-label-left">
              {{ csrf_field() }} 
              <div class="row">
                <div class="col-sm-12">
                  <!-- radio -->
                  <div class="form-group">
                    <label><input type="radio" name="repeat_every_year" class="minimal" value="n" checked> <span class="ml-5">General</span></label>
                    <label class="ml-5"><input type="radio" name="repeat_every_year" class="minimal" value="y"> <span class="ml-5">National Holiday</span></label>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Name') }}: <sup class="redstar">*</sup></label>
                    <input type="holiday_name" class="form-control" name="holiday_name" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Enter') }} the name of the holiday" value="" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}: <span class="redstar">*</span></label>
                    <select class="form-control js-example-basic-single" name="term_id">
                      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="exampleInputTit1e">Select Date:</label>
                    <div class="box box-custom">
                      <div class="box-header">
                        <label><input type="checkbox" id="has_multiple_dates" name="has_multiple_dates" class="minimal" value="y"> <span class="ml-5">Multiple Days</span></label>
                        <div class="box-tools pull-right">
                          <div class="badge bg-red" id="has_multiple_dates_msg" style="padding: 5px 12px;"></div>
                        </div>
                      </div>
                      <div class="box-body">
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="exampleInputTit1e">Holiday Starts From: <sup class="redstar">*</sup></label>
                              <div class="input-group">
                                <div class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control mt-0 datepickerModal pull-right" id="startDate" name="start_date" placeholder="MM/DD/YYYY" required>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="exampleInputTit1e">Holiday Ends On:</label>
                              <div class="input-group">
                                <div class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control mt-0 datepickerModal pull-right" id="endDate" name="end_date" placeholder="MM/DD/YYYY" disabled>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <div class="create-btn mt-8"><a href="javascript:void(0);" class="open-program">Choose Specific {{ __('adminstaticword.Semester') }}</a></div>
                            </div>
                          </div>
                          <div class="col-md-12">
                            <div class="custom-checkbox">
                              <label><input type="checkbox" class="minimal" checked>Class 1 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 2 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 3 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 1 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 2 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 3 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class 3 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class XI Physics Part-1 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class XI Physics Part-2 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class XII Physics Part-1 <a class="fa fa-times checkbox-remove"></a></label>
                              <label><input type="checkbox" class="minimal" checked>Class XII Physics Part-2 <a class="fa fa-times checkbox-remove"></a></label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="box-footer pl-0 text-center">
                <button type="submit" class="btn btn-primary btn-question-action">{{ __('adminstaticword.Save') }}</button>
                <button type="button" class="btn btn-outline-primary btn-question-action close-modal" data-id="#holiday_create_modal" aria-label="Close">{{ __('adminstaticword.Close') }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Create Model close -->

<!--Create Model start-->
<div class="modal fade" id="program_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-id="#holiday_create_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Choose Specific {{ __('adminstaticword.Semester') }}</h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-12">
                <div class="form-group">
                  <label><input type="checkbox" class="minimal"><span class="ml-5">Class 1</span></label>
                </div>
                <div class="form-group">
                  <label><input type="checkbox" class="minimal"><span class="ml-5">Class 2</span></label>
                </div>
                <div class="form-group">
                  <label><input type="checkbox" class="minimal"><span class="ml-5">Class 3</span></label>
                </div>
                <div class="form-group">
                  <label><input type="checkbox" class="minimal"><span class="ml-5">Class 4</span></label>
                </div>
              </div>
            </div>
            <div class="box-footer pl-0">
              <button type="button" class="btn btn-primary btn-question-action">{{ __('adminstaticword.Save') }}</button>
              <button type="button" class="btn btn-outline-primary btn-question-action">{{ __('adminstaticword.Clear') }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Create Model close -->

</section>



@endsection
@section('script')
<script>
var tableId = '#holiday';
const oTable = $(tableId);
const createBtn = '{!! $create_btn !!}';
const weekendBtn = '{!! $create_btn !!}';
var oTableInit;
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable(); 
    $('.datepickerModal').datepicker({
      autoclose: true,
      changeYear: true,
      dateFormat: 'mm/dd/yy',
      onSelect: function( selectedDate ) { 
        if(this.id == 'startDate') { 
          var dt = new Date(selectedDate);
          dt.setDate(dt.getDate() + 1);
          $("#endDate").datepicker("option", "minDate", dt);
        }
        dayCalculate();
      },
      beforeShow: function() {
        setTimeout(function(){
            $('.ui-datepicker').css('z-index', 99999999999999);
        }, 0);
      }
    })
  });
})(jQuery);

function initDataTable()
{
  oTableInit =  oTable.DataTable({
    paging      : true,
    lengthChange: true,
    searching   : true,
    ordering    : true,
    info        : true,
    autoWidth   : true,
    columnDefs: [
      { targets: 4 , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      if($(tableId+"_filter .create-btn").length == 0) {
        $(tableId+"_filter").append(weekendBtn);
      }
    }
  });
}
$(".master-search").on("keyup search input paste cut", function() {
  oTableInit.search($(this).val()).draw();
});

$('input[name="has_multiple_dates"]').on('ifChanged', function (e) {
  var has_multiple_dates = $('input[name="has_multiple_dates"]').prop('checked');
  if(has_multiple_dates){ 
    $('input[name="end_date"]').val('').removeAttr('disabled').attr('required',true);
    dayCalculate();
  } else {
    $('input[name="end_date"]').val('').attr('disabled',true).removeAttr('required');
    dayCalculate();
  }
});

$(".open-program").on("click", function() {
  $("#program_modal").modal()
})

function dayCalculate() {
  var msg_div = "#has_multiple_dates_msg";
  var has_multiple_dates = $('input[name="has_multiple_dates"]').prop('checked');
  var start = $('input[name="start_date"]').datepicker("getDate");
  var end = $('input[name="end_date"]').datepicker("getDate");
  $(msg_div).html('');
  if(has_multiple_dates){
    if(end) {
      var days = (end- start) / (1000 * 60 * 60 * 24);
      $(msg_div).removeClass('bg-red').addClass('bg-green').html(Math.round(days+1)+' Days');
    } 
    else if(start) $(msg_div).removeClass('bg-green').addClass('bg-red').html('Please select an end date');
  } else {
    $('input[name="end_date"]').val('').attr('disabled',true).removeAttr('required');
    if(start) $(msg_div).removeClass('bg-red').addClass('bg-green').html('1 Day');
  }
}
</script>
@endsection
  