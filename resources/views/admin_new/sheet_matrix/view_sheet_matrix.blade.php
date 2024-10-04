@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')

@section('stylesheets')
<style>
.layout-demo-placeholder-new {
    width: 100% !important;
}
.table > :not(caption) > * > * {
    padding: 0.55rem 0.25rem !important;
    }
</style>
@endsection

@php
$client_info = App\ClientModel::getPerInfo();


//dd($client_info);

@endphp

<div class="layout-demo-placeholder-new" id="print_div">

    <div class="pe-4">
      <div class=" row light-style">
        <div class="col-md-2 text-center">          
        </div>
        <div class="col-md-8">
          <div class="app-academy-md-1 d-flex  flex-column ">
           <div class="flex-grow-1">
              <div class="">
                <div class="user-profile-info text-center">

                  <div class="flex-shrink-0 mb-2 mx-sm-0 mx-auto ">
                    <!-- <img src="{{ asset('images/logo/aliah_university.jpg') }}" class="w-px-150" alt="Bulb in hand" data-app-light-img="{{ asset('images/logo/aliah_university.jpg') }}" data-app-dark-img="{{ asset('images/logo/aliah_university.jpg') }}" style="border-radius: 38%;"> -->
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-150" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
                  </div>
                  <h4 class="text-center mb-1">Name of University</h4>
                  <h4 class="text-center mb-1">Candidate Examination Attendance Sheet</h4>
                  <span class="text-center">Term End Examination 2024</span>
                  
                  

                  
                </div>
                
              </div>
            </div>
            
          </div>
        </div>
        <div class="col-md-2"></div>
      </div>
      
      <div class="row mt-3">
        
        <div class="col-md-6">
          <strong>Venue:</strong> University Name 
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-md-6">
          <strong>Foil No:</strong> 078   
        </div>
        <div class="col-md-6 text-end">
          <strong>Date:</strong> 11-1-2024          
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 mt-4">
          <table class="table table-bordered" border="0">
            <tbody>                  
              <tr>
                <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
                <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
                <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
              </tr>

              <tr>
                <td>ST001</td>
                <td>ST002</td>
                <td>ST003</td>
                <td>ST004</td>
                <td>ST005</td>
                <td>ST006</td>
              </tr>
              <tr>
                <td>ST007</td>
                <td>ST008</td>
                <td>ST009</td>
                <td>ST0010</td>
                <td>ST0011</td>
                <td>ST0012</td>
              </tr>
              <tr>
                <td>ST0012</td>
                <td>ST0014</td>
                <td>ST0015</td>
                <td>ST0016</td>
                <td>ST0017</td>
                <td>ST0018</td>
              </tr>
              <tr>
                <td>ST0019</td>
                <td>ST0020</td>
                <td>ST0031</td>
                <td>ST0042</td>
                <td>ST0052</td>
                <td>ST0064</td>
              </tr>
              <tr>
                <td>ST0017</td>
                <td>ST0023</td>
                <td>ST0031</td>
                <td>ST0042</td>
                <td>ST0051</td>
                <td>ST0061</td>
              </tr>
              <tr>
                <td>ST0091</td>
                <td>ST0052</td>
                <td>ST0083</td>
                <td>ST0094</td>
                <td>ST0095</td>
                <td>ST0086</td>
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