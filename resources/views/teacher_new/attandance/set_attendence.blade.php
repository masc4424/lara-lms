@extends(view_teacher.'/layouts.master')
@section('parent_url', route('library'))
@section('parent_title', __('adminstaticword.Libraries'))
@section('title', 'Mark Attendance')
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
      <h5 class="card-header">Mark Attendance</h5>
    </div>
  </div>
</div>

<div class="row">

   <div class="container-xxl flex-grow-1 container-p-y">
      

              <h5 class="mb-4">Mark Attendance</h5>

              <!-- Responsive Table -->

              <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title m-0">Mathematices(Today)</h6>
                <h7 class="m-0 badge bg-label-info"><a href=" javascript:void(0)">Total Student : 56</a></h7>
              </div>

              <div class="card">

         


                        
                        <div class="demo-inline-spacing">
                         
                          <center>
                     
                            <label class="switch switch-square">
                              <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                              <span class="switch-toggle-slider">
                                <span class="switch-on">All Present</span>
                                <span class="switch-off">All Present</span>
                              </span>
                              
                            </label>

                            <label class="switch switch-square" style="padding-left: 90px;">
                              <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                              <span class="switch-toggle-slider">
                                <span class="switch-on">All Absent</span>
                                <span class="switch-off">All Absent</span>
                              </span>

                            </label> 

                          </center>
                        </div>
                       

               


                
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr class="text-nowrap">
                        <th style="width:65%">Student</th>
                        <th style="text-align: center;">Attendence</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                        <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                        <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">Class-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Present</span>
                              <span class="switch-off">Present</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">Absent</span>
                              <span class="switch-off">Absent</span>
                            </span>

                          </label> 

                        </td>

                      </tr>
                      
                    </tbody>
                  </table>
                </div>


              </div>
              <!--/ Responsive Table -->
            </div>
  


</div>








@endsection

@section('scripts')
<script>



</script>
@endsection