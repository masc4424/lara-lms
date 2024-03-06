@extends('admin.layouts.master')
@section('title', 'Client')
@section('body')

<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.AccessModule') }} {{ __('adminstaticword.list') }}
        
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>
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
      <div class="box box-solid">
        <div class="box-body">
          <div class="sv-tab-panel">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" id="client_search" placeholder="Search E.g client, client Type, etc...">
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
                  <th >{{ __('adminstaticword.Name') }}</th>
                  <th >{{ __('adminstaticword.Description') }}</th>
         
                  <th >{{ __('adminstaticword.Status') }}</th>

                  <th >{{ __('adminstaticword.Action') }}</th>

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
          return "<div class='text-center d-flex'>" + data + "</div>";
        },targets: 4, orderable: false
      },
      
    ],
    /*
    columns: [
 
      { "width": "90%", "orderData": 1 },
  
    ],
    aoColumns: [
      { "sWidth": "10%" }, // 1st column width 
      { "sWidth": "40%" }, // 2nd column width 
      { "sWidth": "30%" }, // 2nd column width 
      { "sWidth": "20%" } // 3rd column width and so on 
    ],
    */

    fnDrawCallback: function (oSettings) {

     MathJax.Hub.Typeset();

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
