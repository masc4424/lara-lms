@extends("admin/layouts.master")
@section('title','Question')
@section("body")

@section('stylesheets')


<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">
<style type="text/css">
.more-12{
	display: none;
}
.dataTables_scroll table.table-responsive tbody tr td:last-child, .dataTables_scroll table.table-responsive thead tr th:last-child{
	/*width: 170px !important;*/ display: flex;
}
table.dataTable.nowrap th, table.dataTable.nowrap td {
    /*white-space: inherit;*/
    word-break: break-all;
}
</style>

@endsection

<?php
use Carbon\Carbon;
?>

<section class="content">
	@include('admin.message')
	<div class="row">
	  <div class="col-xs-12">
	    <div class="box box-primary" >

	    	<div class="box-body">

			  	<div class="row">  	
			        <div class="col-lg-4 col-xs-6">
			          <!-- small box -->
			          <div class="small-box bg-aqua">
			            <div class="inner">
			              <h3>
			              	0
			              </h3>
			              <p>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Exam') }}</p>
			            </div>
			            <div class="icon">
			              <i class="flaticon-report"></i>
			            </div>
			            <a href="{{route('user.index')}}" class="small-box-footer">{{ __('adminstaticword.Moreinfo') }} <i class="fa fa-arrow-circle-right"></i></a>
			          </div>
			        </div>
			        <!-- ./col -->
			        <div class="col-lg-4 col-xs-6">
			          <!-- small box -->
			          <div class="small-box bg-green">
			            <div class="inner">
			              <h3>
			              	0
			              </h3>
			              <p>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Quizzes') }}</p>
			            </div>
			            <div class="icon">
			            	<i class="flaticon-layout"></i>
			            </div>
			            <a href="{{url('category')}}" class="small-box-footer">{{ __('adminstaticword.Moreinfo') }} <i class="fa fa-arrow-circle-right"></i></a>
			          </div>
			        </div>
			        <!-- ./col -->
			        <div class="col-lg-4 col-xs-6">
			          <!-- small box -->
			          <div class="small-box bg-yellow">
			            <div class="inner">
			              <h3>
			              	0
			              </h3>
			              <p><p>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Assignments') }}</p></p>
			            </div>
			            <div class="icon">
			              <i class="flaticon-book"></i>
			            </div>
			            <a href="{{url('course')}}" class="small-box-footer">{{ __('adminstaticword.Moreinfo') }} <i class="fa fa-arrow-circle-right"></i></a>
			          </div>
			        </div>
			        <!-- ./col -->
		    	</div>

				<div class="box box-primary collapsed-box">
				  <div class="box-header ">
				    <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>

				    <div class="box-tools pull-right">
				      <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
				      </button>
				     
				    </div>
				  </div>
				  <!-- /.box-header -->
				  	<div class="box-body">

	  	       			<br>
                     	<div class="row">
							<div class="col-md-6"> 
								<label for="role">{{ __('adminstaticword.Exam') }}: <sup class="redstar">*</sup></label>
								<select class="form-control js-example-basic-single" name="" id="" required>
								  <option value="" selected > 
								   {{ __('adminstaticword.Select') }}
								  </option>
								</select>
							</div>
							<div class="col-md-6"> 
								<label for="role">{{ __('adminstaticword.Type') }}: <sup class="redstar">*</sup></label>
								<select class="form-control js-example-basic-single" name="" id="" required>
								  <option value="" selected > 
								   {{ __('adminstaticword.Select') }}
								  </option>
								</select>
							</div>
						</div>

						<br>

						<div class="row">
							<div class="col-md-6"> 
								<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }}: <sup class="redstar">*</sup></label>
								<input type="text"  name="start_time"     class="form-control datetimepicker" placeholder="">
							</div>
							<div class="col-md-6"> 
								<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}: <sup class="redstar">*</sup></label>
								<input type="text"  name="start_time"     class="form-control datetimepicker" placeholder="">
							</div>
						</div>
						<br>

						<div class="row">
							<div class="col-md-6"> 
								<label for="role"> {{ __('adminstaticword.Status') }}: <sup class="redstar">*</sup></label>
								<select class="form-control js-example-basic-single" name="" id="" required>
								  <option value="" selected > 
								   {{ __('adminstaticword.Select') }}
								  </option>
								</select>
							</div>
							<div class="col-md-6"> 
								<label for="role">{{ __('adminstaticword.Teachers') }}: <sup class="redstar">*</sup></label>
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
						<button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>
						</center> 
					</div>
				</div>

			    	
		    	<div class="table-responsive">
		    		<div class="pull-right">
		    			<a  href="{{route('exam_setup.create')}}" class="btn btn-success add_qustion" title="{{__('adminstaticword.create')}} {{__('adminstaticword.exam')}}">+ {{ __('adminstaticword.create') }} {{ __('adminstaticword.Exam') }} </a>
		    		</div>



			    
			        <table id="examDataTable" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

				      	<thead>
							<tr>
								<th>#</th>
								<th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Name') }}</th>
								<th>{{ __('adminstaticword.Type') }}</th>
								<th>{{ __('adminstaticword.Duration') }} {{ __('adminstaticword.InMinutes') }} </th>
								<th>{{ __('adminstaticword.Schedule') }}</th>
								<th>{{ __('adminstaticword.Teachers') }} {{ __('adminstaticword.Assigned') }}</th>

								<th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assigned') }}</th>
								<th >{{ __('adminstaticword.Action') }}</th>
							</tr>
				        </thead>

				        <tbody>
				                
				        </tbody>
			        </table>
		    	</div>
      		</div>
	      	<!-- /.box-body -->
	    </div>
	  </div>
	</div>

</section>

 
@endsection

@section('scripts')
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>



<script >

$(".datetimepicker").datetimepicker({
	//orientation: "left",
	//autoclose: true,
	format: 'd-m-Y H:i',
});

$('#myBtn').on('click',function(){
  var ths = $(this);
  var dots = ths.closest('tr').find('.dots');
  var moreText = ths.closest('tr').find('.more'); 
  

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    ths.innerHTML = "Read more";
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    ths.innerHTML = "Read less";
    moreText.style.display = "inline";
  }
});  





const oTable = $('#examDataTable');
setTimeout( function() {  

  oTable.DataTable({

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

    { "width": '50%', "targets": 1 },
   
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

  }, 1000);

</script>

@endsection  



  

