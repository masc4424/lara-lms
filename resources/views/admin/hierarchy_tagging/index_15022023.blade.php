

<section class="content">

	<div class="row">
	  <div class="col-xs-12">
	             
		    <div class="box-body">

    	<div class="box box-primary collapsed-box">


		<div class="box-header ">
			<h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
			<div class="box-tools pull-right">
				<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
			</div>
		</div>


	    	   	<div class="row">
	             
		        	<div class="col-md-6"> 
		                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.course') }}: <sup class="redstar">*</sup></label>
		                <select class="form-control js-example-basic-single search" name="course_id" id="course_id">
							<option value="" selected > 
							{{ __('adminstaticword.Select') }}
							</option>

							@foreach($course_option as $key=>$value)
							<option value="{{$value->id}}">{{$value->title}}</option>

							@endforeach


		                </select>
		          	</div>

					<div class="col-md-6"> 
						<label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.subject') }}: <sup class="redstar">*</sup></label>
						<select class="form-control js-example-basic-single search" name="subject_id" id="subject_id">
							<option value="" selected > 
							{{ __('adminstaticword.Select') }}
							</option>
							@foreach($subject_option as $key=>$value)
							<option value="{{$value->id}}">{{$value->name}}</option>

							@endforeach

						 
						</select>
					</div>

	            </div>
	            <br>

	            <div class="row">

		          	<div class="col-md-6"> 
		                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.module') }}: </label>
		                <select class="form-control js-example-basic-single search" name="module_id" id="module_id" >
							<option value="" selected > 
							{{ __('adminstaticword.Select') }}
							</option>

							@foreach($module_option as $key=>$value)
							<option value="{{$value->id}}">{{$value->name}}</option>

							@endforeach

		                  
		                 
		                </select>
		          	</div> 

		          	<div class="col-md-6"> 
		                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.chapter') }}: </label>
		                <select class="form-control js-example-basic-single search" name="chapter_id" id="chapter_id" >
							<option value="" selected disabled hidden> 
							{{ __('adminstaticword.Select') }}
							</option>
							@foreach($chapter_option as $key=>$value)
							<option value="{{$value->id}}">{{$value->name}}</option>

							@endforeach

		                
		                 
		                </select>
		          	</div>
	            </div>
	            <br>

	            <div class="row">
		          	<div class="col-md-6"> 
		                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.topic') }}: </label>
		                <select class="form-control js-example-basic-single" name="topic_id" id="topic_id" >
							<option value="" selected> 
							{{ __('adminstaticword.Select') }}
							</option>
							@foreach($topic_option as $key=>$value)
							<option value="{{$value->id}}">{{$value->name}}</option>

							@endforeach

		                 
		                </select>
		          	</div>
	            </div>
	            <br>
		</div>


		    	<div class="table-responsive">
			        <table id="combination_table" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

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
                                  
                        </tbody> 
			        </table>
		    	</div>
	      	</div>
	      	<!-- /.box-body -->
	    
	  </div>
	</div>


</section>

 




  

