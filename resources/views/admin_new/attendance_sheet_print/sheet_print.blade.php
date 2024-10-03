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
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-150" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
                  </div>

                  <!-- @if($client_info->details) {!! $client_info->details !!} @endif -->

                  
                </div>
                
              </div>
            </div>
            
          </div>
        </div>
        <div class="col-md-2"></div>
      </div>
      
      <div class="row mt-3">
        <div class="col-md-6">
          Foil No : 1    
        </div>
        <div class="col-md-6 text-end">
          Date: 11-1-2024          
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 mt-4">
          <table class="table table-bordered" border="0">
            <tbody>                  
              <tr>
                <td><b>Sl. No.</b></td>
                <td><b>Admin No.</b></td>
                <td class="text-center"><b>REG. No.</b></td>
                <td class="text-center"><b>Student's Name</b></td>
                <td class="text-center"><b>Paper Set</b></td>
                <td class="text-center"><b>Signature of the Student</b></td>
              </tr>

              <tr>
                <td>1.</td>
                <td>001</td>
                <td>ST001</td>
                <td>Baban Das</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>2.</td>
                <td>002</td>
                <td>ST002</td>
                <td>Rajit Saha</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>3.</td>
                <td>003</td>
                <td>ST003</td>
                <td>Subir Das</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>4.</td>
                <td>004</td>
                <td>ST004</td>
                <td>Sudhir Sen</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>5.</td>
                <td>005</td>
                <td>ST005</td>
                <td>Raja Pal</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>6.</td>
                <td>006</td>
                <td>ST006</td>
                <td>Banab kr Sen</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>7.</td>
                <td>007</td>
                <td>ST007</td>
                <td>Amit Deb</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>8.</td>
                <td>008</td>
                <td>ST008</td>
                <td>Bubai Das</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>9.</td>
                <td>009</td>
                <td>ST009</td>
                <td>Ron Das</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>10.</td>
                <td>0010</td>
                <td>ST0010</td>
                <td>Banti Das</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>11.</td>
                <td>0011</td>
                <td>ST0011</td>
                <td>Banti</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>12.</td>
                <td>0012</td>
                <td>ST0012</td>
                <td>Sudipta</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td>13.</td>
                <td>0013</td>
                <td>ST0013</td>
                <td>Raj</td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td colspan="6">Signature of the faculty with date .....</td>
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