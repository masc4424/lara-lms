@extends('admin.layouts.master')
@section('title', __('adminstaticword.RolesAndPermissions'))
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.RolesAndPermissions') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.RolesAndPermissions') }}</li>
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
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Roles') }}</h3>
        </div>
        <div class="box-body">
          <div class="sv-tab-panel">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" id="client_search" placeholder="Search {{__('adminstaticword.Role')}}">
              <span class="input-group-btn">
              <button type="button" class="btn btn-primary client_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
            
          </div>  
           
          <div class="table-responsive">
            <table id="client_table" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

              <thead>
                <tr>
                  <th class="text-center">#</th>
                  <th >{{ __('adminstaticword.Role') }} {{ __('adminstaticword.Name') }}</th>
              
                  <th >{{ __('adminstaticword.Status') }}</th>

                  <th class="text-center" >{{ __('adminstaticword.Action') }}</th>

                </tr>
              </thead>

              <tbody id="tbody">
            
                      
              </tbody>
            </table>
          </div>

        </div>
      
        <!-- /.box-body -->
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


  $('#search').on('click', function() { 
   
    oTable.on('preXhr.dt', function( e, settings, data ){

      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
      data.topic_id = $('#topic_id').val();
    
      data.subject_id = $('#subject_id').val();
      data.client_difficulty_id = $('#client_difficulty_id').val();
      data.client_type_id = $('#client_type_id').val();
      data.course_id = $('#course_id').val();
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });
  });

  const oTable = $('#client_table');
  var oTable_init = [];
  const examTypeButton = '{!! $create_assignment_btn !!}';
  const examTypeButton_new = '{!! $create_assignment_btn_new !!}'; 


  setTimeout( function() {

  oTable_init['client_table'] = oTable.DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax: '{!! $dt_ajax_url !!}',
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Client created Yet !</p><center>"+examTypeButton_new+"</center>"
    },
    scrollY: 600,
    scrollX: true,
    scrollCollapse: true,
    paging: true,
    columnDefs: [
      {
        render: function (data, type, full, meta) {
          return "<div class='text-wrap text-center'>" + data + "</div>";
        },
        targets: 0, orderable: false
      },
      {
        render: function (data, type, full, meta) {
          return "<div class='action-column'>" + data + "</div>";
        },targets: 3, orderable: false
      },
      
    ],
  

    fnDrawCallback: function (oSettings) {


      if($("#client_table").find('.dataTables_empty').length==0 && $("#client_table_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
        $("#client_table_length").parent().next('.col-sm-6').html(examTypeButton);
      }

      
    },

  });

  }, 1000);    

  $('.client_search_btn').on('click', function() { 
    oTable.on('preXhr.dt', function( e, settings, data ){ 
      data.custom_search = $('#client_search').val();
    });
    oTable.DataTable().draw();
  });

</script>

@endsection  
