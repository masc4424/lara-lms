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

<section class="content-header">
  <h1>
    {{ __('adminstaticword.AcademicStructure') }}  {{ __('adminstaticword.Management') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('academic_structure.group.index')}}">{{ __('adminstaticword.AcademicStructure') }}</a></li>
    <li><a href="{{ URL::previous() }}">{{ __('adminstaticword.Level') }}</a></li>

    <li class="active">{{ __('adminstaticword.Management') }}</li>
  </ol>
</section>


<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-xs-12">
      @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <div class="box box-solid" >
        <div class="row">
          <div class="col-sm-12">
            <div class="nav-tabs-custom">
              <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item active">
                  <a class="nav-link" data-toggle="tab" href="#academic_structure_info" >{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Information')}}</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#allready_assign_user" >{{ __('adminstaticword.User') }}</a>
                </li>

               
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#assign_student" >{{ __('adminstaticword.Student') }}</a>
                </li>
               
               
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="academic_structure_info" role="tabpanel">
                  <div class="box box-custom">
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Group') }} <span class="redstar">*</span></label>
                            <select class="form-control js-example-basic-single" name="academic_group_id" id="academic_group_id" style="width: 100%;" required disabled="disabled">
                              <option value="">Please select a group</option>
                              @foreach($group_rows as $group_row)
                              <option value="{{$group_row->academic_group_id}}" {{($row->academic_group_id == $group_row->academic_group_id) ? 'selected' : ''}}>{{$group_row->name}}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>{{ __('adminstaticword.Parent') }} {{ __('adminstaticword.Structure') }}</label>
                            <input type="hidden" name="parent_academic_struct_id" id="parent_academic_struct_id" value="{{$row->parent_academic_struct_id}}">
                            <select class="form-control js-example-basic-single"  style="width: 100%;" disabled>
                              <option value="0">None</option>
                              @foreach($rows as $key => $row2)
                                @if($row2->academic_struct_id != $row->academic_struct_id)
                                <option value="{{$row2->academic_struct_id}}" {{($row2->academic_struct_id == $row->parent_academic_struct_id) ? 'selected' : ''}}>{{$row2->struct_name}}</option>
                                @endif
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                            <input type="text" name="name" class="form-control clear_txt" value="{{$row->name}}" required disabled="disabled">
                            <span class="help-block">{{$errors->first('name')}}</span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="">{{ __('adminstaticword.code') }}:<sup class="redstar">*</sup></label>
                            <input type="text" name="code" class="form-control clear_txt"  value="{{$row->code}}" readonly>
                            <span class="help-block">{{$errors->first('code')}}</span>
                          </div>
                        </div>
                      </div>
                      <div class="row mt-10">
                        <div class="col-md-3">
                          <div class="form-group">
                            <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                              <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                              <input class="tgl tgl-ios" id="is_active" type="checkbox" name="is_active" value="y" @if($row->is_active == 'y') checked @endif disabled>
                              <label class="tgl-btn" for="is_active"></label>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>  
                </div>

                <div class="tab-pane " id="allready_assign_user" role="tabpanel">
                  <form id="academic_level_update" method="post" action="{{ route('academic_structure.management.bulk_operation') }}" data-parsley-validate class="form-label-left">
                  {{ csrf_field() }}
                  <input type="hidden" name="id" id="academic_structure_id" value="{{$row->academic_struct_id}}">
                  <div class="box box-custom">
                    <!-- /.box-header -->
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-6"> 
                          <label for="role">{{ __('adminstaticword.Role') }}: <sup class="redstar">*</sup></label>
                          <select class="form-control js-example-basic-single is_change" name="role" id="role" required>
                            <option value="" selected > 
                              {{ __('adminstaticword.Select') }}
                            </option>

                            @foreach($role as $key=>$value)

                            <option value="{{$value->id}}">{{$value->name}}</option>

                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-6"> 
                          <label for="role">{{ __('adminstaticword.User') }}: </label>
                          <select class="form-control js-example-basic-single is_change" name="user_id" id="user_id">
                            <option value="" selected > 
                              {{ __('adminstaticword.Select') }}
                            </option>
                            @foreach($users as $key=>$value)

                            <option value="{{$value->id}}">{{$value->fname}} {{$value->mname}} {{$value->lname}}[{{$value->employee_id}}]</option>


                            @endforeach
                          </select>
                        </div>
                        



                      </div>


                      <br>
                      <div class="row">

                      

                      


                        <div class="col-md-6"> 
                          <label for="role">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Type') }}: <sup class="redstar">*</sup></label>
                          <select class="form-control js-example-basic-single" name="is_assign" id="is_assign" required>
                            <option value="assign">All Ready Assign</option>
                            <option value="not_assign">Not Assign</option>
                          </select>
                        </div>

                        
                      </div>

                      <br>


                  


                      

                    </div>
                    <div class="box-footer">
                      <center>
                        <input type="reset" class="btn btn-outline-primary" value="{{ __('adminstaticword.Clear') }}">
                        <button type="button" name="search" value="search" id="search" class="btn btn-success">{{ __('adminstaticword.Search') }}</button>
                      </center> 
                    </div>
                  </div>
                  <div class="table-responsive">

                      <div class="form-group input-group">
                        <input class="form-control master-search" type="text" data-id="#user_data" placeholder="{{ __('adminstaticword.Search') }}">
                        <span class="input-group-btn">
                          <button type="button" class="btn btn-primary academic_group_search_btn"><i class="fa fa-search"></i></button>
                        </span>
                      </div>

                      <div class="form-group pull-right">
                        <input type="submit" value="delete" id="bulk_delete" class="btn btn-warning" name="submit" value="Bulk Delete">
                        <input type="submit" id="bulk_add" class="btn btn-primary" name="submit" value="Bulk Add" style="display: none;">

                      </div>

                      <table id="user_data" class="table table-responsive table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>{{ __('adminstaticword.Name') }}</th>
                            <th>{{ __('adminstaticword.EmployeeId') }}</th>
                        
                            <th>{{__('adminstaticword.Role')}}</th>
                            <th class="text-center"> <input type="checkbox" class="globalCheckbox"> {{ __('adminstaticword.Action') }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          
                        </tbody>
                      </table>
                    </div>
                  </form>
                 
                </div>

                

                

                <div class="tab-pane " id="assign_student" role="tabpanel">
                  <div class="box box-solid">
                    <div class="table-responsive">

                      <div class="form-group input-group">
                        <input class="form-control master-search" type="text" data-id="#student_data" placeholder="{{ __('adminstaticword.Search') }}">
                        <span class="input-group-btn">
                          <button type="button" class="btn btn-primary academic_group_search_btn"><i class="fa fa-search"></i></button>
                        </span>
                      </div>
                      <table id="student_data" class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>{{ __('adminstaticword.Name') }}</th>
                            <th>{{ __('adminstaticword.Semester') }}</th>
                            <th>{{__('adminstaticword.Batch')}}</th>
                            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td>Satyajit Jana</td>
                            <td>Class -6</td>
                            <td>Section-A</td>
                            <td>Add</td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td>Avik Basak</td>
                            <td>Class-5</td>
                            <td>Section-A</td>
                            <td>Add</td>
                          </tr>
                          <tr>
                            <td>3</td>
                            <td>Soma Pal</td>
                            <td>Class-6</td>
                            <td>Section-B</td>
                            <td>Delete</td>
                          </tr>
                          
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




</section>

 
@endsection

@section('scripts')

<script>

$('.is_change').on('change',function(){
  $('#bulk_add').attr('disabled',true);
  $('#bulk_delete').attr('disabled',true);
})




var oTableInit = [];
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable('#student_data');
  
  });
})(jQuery);




function initDataTable(tableId)
{
  oTableInit[tableId] =  $(tableId).DataTable({
    paging      : true,
    lengthChange: true,
    searching   : true,
    ordering    : true,
    info        : true,
    autoWidth   : true,
    language: {
      emptyTable: ""
    },
    columnDefs: [
      { targets: [4] , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      
    }
  });
}

$(".master-search").on("keyup search input paste cut", function() {
  var tableId = $(this).data('id');
  oTableInit[tableId].search($(this).val()).draw();
});





  $('#search').on('click', function() { 



    $('#bulk_add').attr('disabled',false);
    $('#bulk_delete').attr('disabled',false);


    

    if($('#is_assign').val() == 'assign')
    {

      $('#bulk_delete').show()
      $('#bulk_add').hide();
      $('#role').attr('required',false);
      

    }
    else
    {
      $('#bulk_delete').hide()
      $('#bulk_add').show();
      $('#role').attr('required',true);
      
        
    }


   
    oTable.one('preXhr.dt', function( e, settings, data ){

     
      data.academic_structure = $('#id').val();
      data.role = $('#role').val();
      data.user_id = $('#user_id').val();
      data.is_assign = $('#is_assign').val();
     

     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });
  });



const oTable = $('#user_data');
var oTable_init = [];
const examTypeButton = '';
const examTypeButton_new = '';

setTimeout( function() {




  var academic_structure_id = $('#academic_structure_id').val();
  var is_assign = $('#is_assign').val();



  oTable_init['question_table'] = oTable.DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax: '{!! $dt_ajax_url !!}'+'? academic_structure_id='+academic_structure_id+'&is_assign='+is_assign,
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Question created Yet !</p><center>"+examTypeButton_new+"</center>"
    },
    scrollCollapse: true,
    paging: true,
    columnDefs: [
      { targets: 0, orderable: false },
      { targets: 4, orderable: false }
    
    ],
    

    fnDrawCallback: function (oSettings) {

     MathJax.Hub.Typeset();

      if($("#question_table").find('.dataTables_empty').length==0 && $("#question_table_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
        $("#question_table_length").parent().next('.col-sm-6').html(examTypeButton);
      }

      
    },

  });

}, 1000);  



</script>

@endsection 



  

