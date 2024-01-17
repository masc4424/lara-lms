

<section class="content">

	<div class="row">
	  <div class="col-xs-12">
	    <div class="box box-primary" >
	      	<div class="box-header with-border">
	        	<h3 class="box-title">{{ __('adminstaticword.HierarchyTagging')}} {{ __('adminstaticword.list') }}</h3>


	        	<a href="{{ Route('hierarchy_tagging.create') }} " class="btn btn-info btn-sm">+ {{ __('adminstaticword.HierarchyTagging') }} </a>


	        
	    	</div>
	             
		    <div class="box-body">
		    	<div class="table-responsive">
			        <table id="combination" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

				      	<thead>
							<tr>
								<th>#</th>
								<th>{{ __('adminstaticword.course') }}</th>
								<th>{{ __('adminstaticword.subject') }}</th>
								<th>{{ __('adminstaticword.module') }}</th>
								<th>{{ __('adminstaticword.chapter') }}</th>
								<th>{{ __('adminstaticword.topic') }}</th>
								<th>{{ __('adminstaticword.Status') }}</th>
								<th>{{ __('adminstaticword.edit') }}</th>
								<th>{{ __('adminstaticword.delete') }}</th>
							</tr>
				        </thead>

				        <tbody>
				          <?php $i=0;?>
				          @foreach($hierarchy_tagging_info as $top_map)
				       
				            <tr>
								<?php $i++;?>
								<td><?php echo $i;?></td>
								<td>{{$top_map->c_title}}</td>
								<td>{{$top_map->sub_name}}</td>
								<td>{{$top_map->mod_name}}</td>
								<td>{{$top_map->cha_name}}</td>
								<td>{{$top_map->top_name}}</td>

								<td>
								@if($top_map->status=='on')
								  {{ __('adminstaticword.Active') }}
								@else
								  {{ __('adminstaticword.Deactive') }}
								@endif

								</td>
							             
						        <td>
		                          <a class="btn btn-success btn-sm" href="{{ route('hierarchy_tagging.edit',$top_map->hierarch_tagging_id) }}">
		                            <i class="glyphicon glyphicon-pencil"></i></a>
		                        </td>

				               <td>
									<form  method="post" action="{{route('hierarchy_tagging.delete',$top_map->hierarch_tagging_id)}}" data-parsley-validate class="form-horizontal form-label-left">
									{{ csrf_field() }}
									
									<button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-fw fa-trash-o"></i></button>
									</form>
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


</section>

 




  

