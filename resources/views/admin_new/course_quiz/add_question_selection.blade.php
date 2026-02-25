@extends(view_admin.'/layouts.master')
@section('parent_url', route('course_contain_exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.create'))
@section('title', __('adminstaticword.create'))
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.create')}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">


				<form id="exam_configuration_form" method="post" action="{{route('course_contain_exam_setup.addQuestionSelection',$examination_configuration_details->examination_configuration_details_id)}}">
				{{csrf_field()}}

					<input type="hidden" name="examination_configuration_details_id" value={{$examination_configuration_details->examination_configuration_details_id }}>

					<div class="float-end">
						<button name="submit" value="submit" class="btn btn-info btn-sm" title="Add Combination"><i class="fa fa-plus"></i> Add New</button>
					</div>

		           
					<div class="table-responsive">
					    <table id="satyajit">

							<thead>
						        <tr>
						          	<th><input type="checkbox" name="all" class="globalCheckbox" id="all_check"></th>
						          
						          	<th >{{ __('adminstaticword.question') }}</th>
						       
									<th>{{ __('adminstaticword.Weightage') }}</th>

						        	<th >{{ __('adminstaticword.Action') }}</th>
						        </tr>
					      	</thead>

					      <tbody id="tbody">
					    
					              
					      </tbody>
					    </table>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
		        
	<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content">

	    </div>
	  </div>
	</div>


@endsection
@section('scripts')

<script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>
<script type="text/javascript">




	$('#search').on('click', function() { 
		// const submitButton = document.getElementById('advanced_search');
		//       submitButton.setAttribute('data-kt-indicator', 'on');
		//       submitButton.disabled = true;

		oTable.on('preXhr.dt', function( e, settings, data ){ 

		  data.question_difficulty_id = $('#question_difficulty_id').val();
		  data.question_type_id = $('#question_type_id').val();
		  data.library_id = $('#library_id').val();

		  data.course_id = $('#course_id').val();


	      /*course structure*/

	      if($('[data-parent="0"]').length>0)
	      {
	        var fls0 = $('[data-parent="0"]').attr('id');
	        var label0 = $('#'+fls0).val();

	        var label1 = '';
	        var label2 = '';
	        var label3 = '';
	        var label4 = '';
	        var label5 = '';
	        var label6 = '';
	        var label7 = '';

	        if($('[data-parent="0"]').attr('data-child') > 0)
	        {
	          var fls1 = 'label_1_'+$('#'+fls0).attr('data-child');
	          label1 = $('#'+fls1).val();

	          if($('#'+fls1).attr('data-child')>0)
	          {
	          var fls2 = 'label_1_'+$('#'+fls1).attr('data-child');
	          label2 = $('#'+fls2).val();

	          if($('#'+fls2).attr('data-child')>0)
	          {
	          var fls3 = 'label_1_'+$('#'+fls2).attr('data-child');
	          label3 = $('#'+fls3).val();


	          if($('#'+fls3).attr('data-child')>0)
	          {
	          var fls4 = 'label_1_'+$('#'+fls3).attr('data-child');
	          label4 = $('#'+fls4).val();


	          if($('#'+fls4).attr('data-child')>0)
	          {
	          var fls5 = 'label_1_'+$('#'+fls4).attr('data-child');
	          label5 = $('#'+fls5).val();

	          if($('#'+fls5).attr('data-child')>0)
	          {
	          var fls6 = 'label_1_'+$('#'+fls5).attr('data-child');
	          label6 = $('#'+fls6).val();

	          if($('#'+fls6).attr('data-child')>0)
	          {

	          var fls7 = 'label_1_'+$('#'+fls6).attr('data-child');
	          label7 = $('#'+fls7).val();
	          }
	          }
	          }
	          }
	          }

	          }

	        }
	        
	      }
	      data.label0 =label0;
	      data.label1 =label1;
	      data.label2 =label2;
	      data.label3 =label3;

	      data.label4 =label4;
	      data.label5 =label5;
	      data.label6 =label6;
	      data.label7 =label7;


		 
		});

		oTable.DataTable().ajax.reload(function(){ 
		  // submitButton.setAttribute('data-kt-indicator', 'off');
		  //       submitButton.disabled = false;
		});
	});


	const oTable = $('#satyajit');

	const examTypeButton = '{!! $create_assignment_btn !!}';
  	const examTypeButton_new = ''; 


  	setTimeout( function() {

		oTable.DataTable({
			processing: true,
			serverSide: true,
			bFilter: false,
			order: [[ {{ $order }}, "desc" ]],
			ajax: '{!! $dt_ajax_url !!}',
			language: {
			  emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Question created Yet !</p><center>"+examTypeButton_new+"</center>"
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
			  { "sWidth": "10%","orderable": false}, // 1st column width 
			  { "sWidth": "70%" }, // 2nd column width 
			  { "sWidth": "10%","orderable": false}, // 3rd column width and so on 
			  { "sWidth": "10%","orderable": false} // 3rd column width and so on 
			],

			fnDrawCallback: function (oSettings) {

			 MathJax.Hub.Typeset();

			  if($("#satyajit").find('.dataTables_empty').length==0 && $("#satyajit_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
			    $("#satyajit_length").parent().next('.col-sm-6').html(examTypeButton);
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





	$('#tbody').on('click','.view_qustion',function(){


	  $('.modal-content').html('');
	  var urlLike = "{{route('ajax.viewQuestion')}}";
	  var question_id = $(this).attr('model-data');
	  //console.log(question_id);

	  $.ajax({
	    headers: {
	    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	    },
	    type:"GET",
	    url: urlLike,


	    data: {question_id: question_id},
	    success:function(data){   
	      $('.modal-content').append(data);
	      MathJax.Hub.Typeset();
	    },
	    error: function(XMLHttpRequest, textStatus, errorThrown) {
	      console.log(XMLHttpRequest);
	    }
	  });
	});


	/*get hierarch_tagging*/
	$('#course_id').on('change',function() {
	  var row = 1;

	  $('#dynamic_course_Structure_'+row).html('');

	  var dataSet = '';

	  var course_id = $(this).val();
	 
	  var urlLike = "{{route('ajax.getHierarchTagging')}}";
	  $.ajax({
	    headers: {
	      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	    },
	    type:"GET",
	    url: urlLike,
	    data: {course_id:course_id,row:row},
	    success:function(data) {
	      
	     $('#dynamic_course_Structure_'+row).append(data);
	      
	    },
	    error: function(XMLHttpRequest, textStatus, errorThrown) {
	      console.log(XMLHttpRequest);
	    }
	  });
	});



	/*Course structure label changing*/
	$('#dynamic_course_Structure_1').on('change','.course_struct_opt',function() {
	  var course_struct_opt = $(this);
	  var row = $(this).attr('data-row');
	  console.log(row);

	  var child = $(this).attr('data-child');
	  var first_child = child;
	  var parent = $(this).attr('data-parent');
	  var course_template_id = $(this).attr('data-course_template_id');
	  var course_id = $(this).attr('data-course');

	  var parent_course_structure_id = $(this).val();

	  var child_id_val_opt = 'label_'+row+'_'+child;

	  var child_id_val = 'label_'+row+'_'+child;


	  /*Empty child label option*/

	  var fb = 0;
	  while(child != 0)
	  {
	  
	    $('#'+child_id_val).empty();
	    child = $('#'+child_id_val).attr('data-child');
	    child_id_val = 'label_'+row+'_'+child;
	    
	    /*fource brack*/
	    /*
	    fb = fb+1;
	    if(fb == 7)
	    {
	      child = 0;
	    }*/
	  }
	 
	  var urlLike = "{{route('ajax.getCourseStructChildOpt')}}";
	  $.ajax({
	    headers: {
	      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	    },
	    type:"GET",
	    url: urlLike,
	    data: {course_id:course_id,child:first_child,parent_course_structure_id:parent_course_structure_id},
	    success:function(data) {
	      $('#'+child_id_val_opt).append('<option value="" selected>Select a Option</option>');
	      $.each(data, function(i, v){
	          $('#'+child_id_val_opt).append('<option value="'+v.course_structure_id+'">'+v.title+'</option>');
	        });
	      
	    },
	    error: function(XMLHttpRequest, textStatus, errorThrown) {
	      console.log(XMLHttpRequest);
	    }
	  });
	});




</script>

@endsection  
