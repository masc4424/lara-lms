@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')

<div class="layout-demo-placeholder-new mt-4" id="print_div">

    <div class="card mt-4">
      <div class=" row light-style">
        <div class="col-md-2 text-center">
          <div class="card-body p-0 pt-4">
            <div class="user-profile-header mt-4 mb-4">
              <div class="flex-shrink-0 mt-4 pl-4 mx-sm-0 mx-auto ">
                <img src="{{ asset('images/batch/1684844563no-user-image.jpg') }}" class="rounded-circle w-px-100" alt="Bulb in hand" data-app-light-img="{{ asset('images/batch/1684844563no-user-image.jpg') }}" data-app-dark-img="{{ asset('images/batch/1684844563no-user-image.jpg') }}">
              </div>
            </div>
                        
          </div>
        </div>
        <div class="col-md-8">
          <div class="app-academy-md-1 card-body d-flex  flex-column ">
           <div class="flex-grow-1 mt-3 mt-sm-1">
              <div class="">
                <div class="user-profile-info">
                  <h4 class="text-center">Candidate Examination Attendance Sheet</h4>

                  <h5 class="text-center">Term End Examination 2024</h5>
                  
                </div>
                
              </div>
            </div>
            
          </div>
        </div>
        <div class="col-md-2"></div>
      </div>

      <div class=" row">
        <div class="col-md-12 ps-5 pe-5">
          <table class="table">
                  <tbody>
                  <tr>
                    <td><b>Schedule: </b>BA Bengali 1st Exam</td>
                  </tr>
                  <tr>
                    <td><b>Foil No : 1</b></td>
                  </tr>
                  <tr>
                    <td><b>Course : </b>Political Science E-1</td>
                  </tr>
                  <tr>
                    <td><b>Venue Centers: </b>Aliah University</td>
                  </tr>
                  <tr>
                    <td colspan="2" style="    height: 125px;"></td>
                  </tr>
                  </tbody>
                </table>
        </div>


      </div>
    </div>
               
</div>
<div class="layout-demo-info">
  <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    Print
  </button>
</div>
@endsection