<section class="content">
	<div class="row">
	  	<div class="col-md-12">
	  		<div class="box box-solid">
				<div class="box-body">
					<div class="sv-tab-panel">
						<div class="form-group input-group">
							<input class="form-control" type="text" id="combination_search" placeholder="Search E.g Course, Subject, Module, etc...">
							<span class="input-group-btn">
							<button type="button" class="btn btn-primary combination_search_btn"><i class="fa fa-search"></i></button>
							</span>
						</div>
						<div class="box box-primary collapsed-box">
							<div class="box-header ">
								<h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
								<div class="box-tools pull-right">
									<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-down"></i></button>
								</div>
							</div>
							<!-- /.box-header -->
							<div class="box-body">
								<div class="row">
									<div class="col-md-6"> 
										<label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
										<select class="form-control js-example-basic-single search-combination" name="course_id" id="course_id">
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
										<select class="form-control js-example-basic-single search-combination" name="subject_id" id="subject_id">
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
										<select class="form-control js-example-basic-single search-combination" name="module_id" id="module_id" >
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
										<select class="form-control js-example-basic-single search-combination" name="chapter_id" id="chapter_id" >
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
										<select class="form-control js-example-basic-single search-combination" name="topic_id" id="topic_id" >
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
							<!-- /.box-Body -->
							
						</div>
						
					</div>
					<div class="table-responsive">
						<table id="combination_table" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
							<thead>
								<tr>
									<th>#</th>
									<th>{{ __('adminstaticword.Course') }}</th>
									<th>{{ __('adminstaticword.subject') }}</th>
									<th>{{ __('adminstaticword.module') }}</th>
									<th>{{ __('adminstaticword.chapter') }}</th>
									<th>{{ __('adminstaticword.topic') }}</th>
									<th>{{ __('adminstaticword.Status') }}</th>
									<th class="text-center">{{ __('adminstaticword.Action') }}</th>
								</tr>
							</thead>
							<tbody>
							</tbody> 
						</table>
					</div>
				</div>
	      	</div>
	      	<!-- /.box-body -->
	  	</div>
	</div>
</section>

 




  

