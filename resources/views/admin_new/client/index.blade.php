@extends(view_admin.'/layouts.master')
@section('title', 'Client')
@section('body')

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Client')}}</h5>
     

    @if(permissionCheck(['client.create','All Permission']))
      <a href="{{route('client.create')}}" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('client.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Client') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Client") }}
      </a>
    @endif


    </div>
  </div>
</div>


<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('client.index')}}" data-page="{{__('adminstaticword.Client')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
        {{--<th class="text-center">#</th>--}}
        <th >{{ __('adminstaticword.Client') }}</th>
        <th >{{ __('adminstaticword.Code') }}</th>
        <th >{{ __('adminstaticword.Effective') }} {{ __('adminstaticword.From') }}</th>
        <th >{{ __('adminstaticword.Effective') }} {{ __('adminstaticword.To') }}</th>
        <th >{{ __('adminstaticword.Status') }}</th>
        <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

{{--<section class="content">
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
                  <th >{{ __('adminstaticword.Client') }}</th>
                  <th >{{ __('adminstaticword.Code') }}</th>
                  <th >{{ __('adminstaticword.Effective') }} {{ __('adminstaticword.From') }}</th>
                  <th >{{ __('adminstaticword.Effective') }} {{ __('adminstaticword.To') }}</th>
                  <th >{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody></tbody>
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


</section>--}}

 
@endsection




@section('scripts')
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<!-- <script>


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
  {{--const createBtn = '{!! $create_btn !!}';--}}


  setTimeout( function() {

  oTable_init['client_table'] = oTable.DataTable({
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{-- $order --}}, "desc" ]],
    ajax: '{(-- $dt_ajax_url --}}',
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Client created Yet !</p><center>"+createBtn+"</center>"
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
        },targets: 6, orderable: false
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
        $("#client_table_length").parent().next('.col-sm-6').html(createBtn);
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

</script> -->

@endsection  
