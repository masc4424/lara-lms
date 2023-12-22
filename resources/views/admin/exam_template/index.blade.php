@extends("admin/layouts.master")
@section('title','Question')
@section("body")

<section class="content-header">
  <h1>
    {{ __('adminstaticword.question_paper') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.question_paper') }}</li>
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
					<h3 class="box-title">List</h3>
				</div> 
        <div class="box-body">

          <div class="form-group input-group">
						<input class="form-control master-search" type="text" id="exam_template_search" placeholder="Search">
						<span class="input-group-btn">
						<button type="button" class="btn btn-primary exam_template_search_btn"><i class="fa fa-search"></i></button>
						</span>
					</div>
           
          <div class="table-responsive">
  	        <table id="exam_template" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

  		      	<thead>
                <tr>
                  <th>#</th>
                  <th >{{ __('adminstaticword.Name') }}</th>
                  
            
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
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


  var tableId = '#exam_template';
  const oTable = $(tableId);
  const examTypeButton = '{!! $create_assignment_btn !!}';
  const examTypeButton_new = '{!! $create_assignment_btn_new !!}'; 


  setTimeout( function() {

    oTable.DataTable({
      processing: true,
      serverSide: true,
      bFilter: true,
      order: [[ {{ $order }}, "desc" ]],
      ajax: '{!! $dt_ajax_url !!}',
      language: {
        emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Exam Template created Yet !</p><center>"+examTypeButton_new+"</center>"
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
          targets: 0,
          orderable: false,
        },
        {
          render: function (data, type, full, meta) {
            return "<div class='text-center'>" + data + "</div>";
          },
          orderable: false, targets: 2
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

       if($(tableId+"_filter .btn").length == 0) {
					$(tableId+"_filter").append(examTypeButton);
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

  }, 1000); 


$('#tbody').on('click','.view_exam_template',function(){


  $('.modal-content').html('');
  var urlLike = "{{route('ajax.viewExamTemplate')}}";
  var examination_configuration_id = $(this).attr('model-data');
  //console.log(question_id);

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,


    data: {examination_configuration_id: examination_configuration_id},
    success:function(data){   
      $('.modal-content').append(data);
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});   

$('.exam_template_search_btn').on('click', function() { 
	oTable.on('preXhr.dt', function( e, settings, data ){ 
		data.custom_search = $('#exam_template_search').val();
	});
	oTable.DataTable().draw();
});


</script>

@endsection  



  

