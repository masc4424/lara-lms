@extends(view_student.'/layouts.master')

@section('stylesheets')
<style type="text/css">
.switch .switch-toggle-slider {
    width: 5.5rem;
    height: 1.35rem;
    font-size: 0.625rem;
    line-height: 1.35rem;
    border: 1px solid transparent;
    top: 0;
}

.switch .switch-toggle-slider::after {
    top: -1px;
    margin: 0.25rem 0 0 0.25rem;
    width: 0px;
    height: 13px;
}

.switch .switch-toggle-slider {
    width: 6.5rem;
    height: 1.85rem;
    font-size: 1.2rem;
    line-height: 1.35rem;
    border: 1px solid transparent;
    top: 0;
}

.switch-off, .switch-on {
    font-size: 15px;
    height: 100%;
    width: 100%;
    text-align: center;
    position: absolute;
    top: 0;
    transition-duration: 0.2s;
    transition-property: left, right;
}

</style>

@endsection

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

   <div class="container-xxl flex-grow-1 container-p-y">
      

              <h5 class="mb-4">{{ __('adminstaticword.Mark') }} {{ __('adminstaticword.Attendance') }}</h5>

              <!-- Responsive Table -->

              <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title m-0">{{ __('adminstaticword.Mathematices') }}({{ __('adminstaticword.Today') }})</h6>
                <h7 class="m-0 badge bg-label-info"><a href=" javascript:void(0)">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Student') }} : 56</a></h7>
              </div>

              <div class="card">

         


                        
                        <div class="demo-inline-spacing">
                         
                          <center>
                     
                            <label class="switch switch-square">
                              <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                              <span class="switch-toggle-slider">
                                <span class="switch-on">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Present') }}</span>
                                <span class="switch-off">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Present') }}</span>
                              </span>
                              
                            </label>

                            <label class="switch switch-square" style="padding-left: 90px;">
                              <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                              <span class="switch-toggle-slider">
                                <span class="switch-on">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Absent') }}</span>
                                <span class="switch-off">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Absent') }}</span>
                              </span>

                            </label> 

                          </center>
                        </div>
                       

               


                
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr class="text-nowrap">
                        <th style="width:65%">{{ __('adminstaticword.Student') }}</th>
                        <th style="text-align: center;">{{ __('adminstaticword.Attendence') }}</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                        <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                        <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>

                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
                            </span>

                          </label> 

                        </td>

                      </tr>


                      <tr>

                        <td>
                          Satyajit Jana
                          <h6 class="card-subtitle text-muted">{{ __('adminstaticword.Class') }}-VI - 2023</h6>

                        </td>
                        <td style="text-align: center;">
                          <label class="switch switch-square">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio">
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Present') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Present') }}</span>
                            </span>
                            
                          </label>

                          <label class="switch switch-square" style="padding-left: 90px;">
                            <input type="radio" class="switch-input" name="switches-square-stacked-radio" >
                            <span class="switch-toggle-slider">
                              <span class="switch-on">{{ __('adminstaticword.Absent') }}</span>
                              <span class="switch-off">{{ __('adminstaticword.Absent') }}</span>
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