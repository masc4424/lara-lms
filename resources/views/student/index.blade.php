@extends(view_admin.'/layouts.master')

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


	<div class="col-lg-4 col-sm-6 mb-4">
	  <div class="card">
	    <div class="card-header">
			<div class="flex-grow-1 row">
			  <div class="col-sm-7">
			    <h6 class="mb-0">84%</h6>
			    <small class="text-muted">Attendance</small>
			  </div>
			  <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
			    
          <span class="badge bg-label-success rounded-circle p-2">
            <i class="ti ti-school ti-sm"></i>
          </span>
			    
			  </div>

        
			</div>
	    </div>
	  </div>
	</div>


	<div class="col-lg-4 col-sm-6 mb-4">
	  <div class="card">
	    <div class="card-header">
			<div class="flex-grow-1 row">
			  <div class="col-sm-7">
			    <h6 class="mb-0">09</h6>
			    <small class="text-muted">Active Courses</small>
			  </div>
			  <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
			    
			    <span class="badge bg-label-success rounded-circle p-2">
            <i class="ti ti-book ti-sm"></i>
          </span>
			    
			  </div>
			</div>
	    </div>
	  </div>
	</div>


	<div class="col-lg-4 col-sm-6 mb-4">
	
		<a class="btn btn-primary waves-effect waves-light pull-right" href="javascript:void(0);" style="float: right">Today<i class="ti-xs ti ti-calendar me-1"></i></a>

		<label style="margin-top:40px;"><b>Upcoming Task</b></label>
		
	</div>

</div>


<div class="row">

    <!-- Projects table -->
    <div class="col-12 col-xl-8 mb-4">

    	<div class="card">
            <h5 class="card-header">Your Classes</h5>
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>TITLE</th>
                    <th>STATUS</th>
                    <th>TIME</th>
                    <th>SECTION</th>
                    <th>LOCATION</th>
                    
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">

                  	<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

              		<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class=" waves-effect waves-light " href="javascript:void(0);" style="float: right">View Reporting</a>
                        </td>
                  	</tr>

                  	<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-info waves-effect waves-light " href="javascript:void(0);" style="float: right">Join Hear</a>
                        </td>
                  	</tr>

              		<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>


					<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

              		<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class=" waves-effect waves-light " href="javascript:void(0);" style="float: right">View Reporting</a>
                        </td>
                  	</tr>

                  	<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-info waves-effect waves-light " href="javascript:void(0);" style="float: right">Join Hear</a>
                        </td>
                  	</tr>

              		<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

					<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

                  	<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

					<tr>
                        <td>
                          Mathematices
                          
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>
                        </td>

                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>11:00 am</td>

                        <td>Section B-1</td>
                        
                        	
                        <td>
                         	<a class="btn btn-primary waves-effect waves-light " href="javascript:void(0);" style="float: right">Mark Attendance</a>
                        </td>
                  	</tr>

              		


                </tbody>
              </table>
            </div>
        </div>

    </div>
    <!--/ Projects table -->



    <!-- Source Visit -->
    
    <div class="col-md-6 col-xl-4">

       	<div class="card  mb-3">
            <div class="card-body">
              <h5 class="card-title">Monthly Submission</h5>
              <h6 class="card-subtitle text-muted">Physics</h6>
              <p>Due Date 23-jul-2023</p>

              <a class="pull-right" href="javascript:void(0);" style="float: right;margin-top: 10px;">Check </a>

            </div>
      	</div>


       	<div class="card  mb-3">
            <div class="card-body">
              <h5 class="card-title">Metempsychosis Quiz </h5>
              <h6 class="card-subtitle text-muted">Biology</h6>
              <p>Starts in 7 mins</p>

              <a class="pull-right" href="javascript:void(0);" style="float: right;margin-top: 10px;">View Result </a>

            </div>
      	</div>

		<div class="card  mb-3">
			<div class="card-body">
			  <h5 class="card-title">Number System Quiz </h5>
			  <h6 class="card-subtitle text-muted">Methematices</h6>
			  <p>Starts in 7 mins</p>

			  <a class="pull-right" href="javascript:void(0);" style="float: right;margin-top: 10px;">View Result </a>

			</div>
		</div>


		<div class="card  mb-3">
			<div class="card-body">
			  <h5 class="card-title">Lession-1 Quiz </h5>
			  <h6 class="card-subtitle text-muted">English</h6>
			  <p>Starts in 7 mins</p>

			  <a class="pull-right" href="javascript:void(0);" style="float: right;margin-top: 10px;">View Result </a>

			</div>
		</div>

    </div>
  
    <!--/ Source Visit -->

</div>


 <!-- Earning Reports Tabs-->
<div class="col-12 col-xl-12 mb-4 order-1 order-lg-0">
	
    <div class="card-header d-flex justify-content-between">
      <div class="card-title m-0">
        <h5 class="mb-0">Upcomming Courses</h5>
        
      </div>
      
    </div>
    <div class="card-body">
      	<div class="nav nav-tabs widget-nav-tabs pb-3 gap-4 mx-1 d-flex flex-nowrap" role="tablist">


            <div class="col-lg-3 col-sm-6 mb-4">
              <div class="card card-border-shadow-primary h-100">
			    <img class="card-img-top" style="height: 100px;" src="{{ url('images/course/1659426893class5.png') }}" alt="Card image cap" />
                <div class="card-body">
                  <h6 class="card-title">Mathematices</h6>

                  <small class="text-muted">MCO123ON</small>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-sm-6 mb-4">
              <div class="card card-border-shadow-primary h-100">
			    <img class="card-img-top" style="height: 100px;" src="{{ url('images/course/1659426893class5.png') }}" alt="Card image cap" />
                <div class="card-body">
                  <h6 class="card-title">Mathematices</h6>

                  <small class="text-muted">MCO123ON</small>
                
                </div>

              </div>
            </div>


            <div class="col-lg-3 col-sm-6 mb-4">
              <div class="card card-border-shadow-primary h-100">
			    <img class="card-img-top" style="height: 100px;" src="{{ url('images/course/1659426893class5.png') }}" alt="Card image cap" />
                <div class="card-body">
                  <h6 class="card-title">Mathematices</h6>

                  <small class="text-muted">MCO123ON</small>
                
                </div>

              </div>
            </div>


            <div class="col-lg-3 col-sm-6 mb-4">
              <div class="card card-border-shadow-primary h-100">
			    <img class="card-img-top" style="height: 100px;" src="{{ url('images/course/1659426893class5.png') }}" alt="Card image cap" />
                <div class="card-body">
                  <h6 class="card-title">Mathematices</h6>

                  <small class="text-muted">MCO123ON</small>
                
                </div>

              </div>
            </div>

      	</div>
      
    </div>
</div>









@endsection

@section('scripts')
<script>



</script>
@endsection