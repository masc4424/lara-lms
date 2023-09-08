@extends("admin/layouts.master")
@section('title','Question')
@section("body")

<section class="content">
	@include('admin.message')
	<div class="row">
	  <div class="col-xs-12">
	    <div class="box box-primary" >
	      	<div class="box-header with-border">
	        	<h3 class="box-title">{{ __('adminstaticword.question_paper')}} {{ __('adminstaticword.list') }}</h3>


	        	<a  href="{{route('question_paper.create')}}" class="btn btn-info btn-sm" >+ {{ __('adminstaticword.add_paper') }} </a>

	        	
	        
	    	</div>
	             
		    <div class="box-body">
		    	<div class="table-responsive">
			        <table id="example2" class="table table-bordered table-striped table-responsive display nowrap">

				      	<thead>
							<tr>
								<th>#</th>
								<th>{{ __('adminstaticword.name') }}</th>
								<th>{{ __('adminstaticword.description') }}</th>
								<th>{{ __('adminstaticword.Status') }}</th>
								<th style="width: 270.078px;">{{ __('adminstaticword.action') }}</th>
							</tr>
				        </thead>

				        <tbody>
				          <?php $i=0;?>
				          @foreach($all_data as $paper_data)
				       
				            <tr>
								<?php $i++;?>
								<td><?php echo $i;?></td>
								<td>{!! strip_tags($paper_data->name) !!}</td>
								<td>{!! strip_tags($paper_data->description) !!}</td> 


								<td>
									@if($paper_data->status=='on')
									  {{ __('adminstaticword.Active') }}
									@else
									  {{ __('adminstaticword.Deactive') }}
									@endif
								</td>
								<td>
					

								    <a class="btn btn-success btn-sm" href="{{ route('question_paper.edit',$paper_data->question_paper_master_id) }}" title="{{__('adminstaticword.Edit')}} {{__('adminstaticword.question_paper')}}">
		                            <i class="glyphicon glyphicon-pencil"></i></a>



								   <form  method="post" action="{{route('question_paper.delete',$paper_data->question_paper_master_id)}}" data-parsley-validate class="form-horizontal form-label-left">
									{{ csrf_field() }}
									
										<button  type="submit" name="submit" value="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete This Question..?)" title="Delete Question Paper" ><i class="fa fa-fw fa-trash-o"></i></button>
									</form>

									<a class="btn btn-success btn-sm" href="{{ route('question_paper.integrated-question',$paper_data->question_paper_master_id) }}" title="Integrate Question">
		                            <i class="glyphicon glyphicon-plus"></i></a>

		                            <!-- <a class="btn btn-warning btn-sm" href="{{ route('question_paper.integrated-formate',$paper_data->question_paper_master_id) }}" title="Integrate Formate">
		                            <i class="fa fa-cubes" aria-hidden="true"></i></a> -->


		                            <a class="btn btn-info btn-sm" href="{{ route('question_paper.generate-question-paper',$paper_data->question_paper_master_id) }}" title="Generate Question Paper">
		                            <i class="fa fa-file-text-o" aria-hidden="true"></i>

								</td>              	
				            </tr>
				                   
				          @endforeach
				                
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


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

<script type="text/javascript">
	function editor(){

		CKEDITOR.replaceAll('editor', {
		    extraPlugins: 'mathjax',
		    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
		    height: 100,
		    removeButtons: 'PasteFromWord'
		});

		if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
		  document.getElementById('ie8-warning').className = 'tip alert';
		}
	}
</script>

<script>

$('.add_qustion').on('click',function(){


  $('.modal-content').html('');
  var urlLike = "{{route('question_paper.create')}}";
 

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,


    data: {},
    success:function(data){   
      $('.modal-content').append(data);
      editor();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

</script>

@endsection  



  

