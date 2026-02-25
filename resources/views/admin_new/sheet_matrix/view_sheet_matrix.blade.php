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
                    <!-- <img src="{{ url('/images/logo/',$client_details->full_logo) }}" class="w-px-150" alt="Bulb in hand" style="border-radius: 38%;"> -->
                    <img src="@if($client_details->full_logo) {{ url('lms_media/client_logo/'.$client_details->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-150" alt="Bulb in hand" data-app-light-img="@if($client_details->full_logo) {{ url('lms_media/client_logo/'.$client_details->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_details->full_logo) {{ url('lms_media/client_logo/'.$client_details->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" >

                  </div>
                  <h4 class="text-center mb-1">{{ $client_details->name }}</h4>
                  <h4 class="text-center mb-1">Candidate Examination Attendance Sheet</h4>
                  <span class="text-center">{{ $schedule_array ? $schedule_array[0]->schedule_title : "No Student"  }}</span>
                  
                  

                  
                </div>
                
              </div>
            </div>
            
          </div>
        </div>
        <div class="col-md-2"></div>
      </div>
      
      <div class="row mt-3">
        
        <div class="col-md-6">
          <strong>Venue:</strong> {{ $schedule_array ? $schedule_array[0]->venue_name : "No Student" }} 
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-md-6">
          <strong>Foil No:</strong> {{ $schedule_array ? $schedule_array[0]->foil_no : "No Student" }}    
        </div>
        <div class="col-md-6 text-end">
          <strong>Date:</strong>   {{ $schedule_array ? $schedule_array[0]->date : "No Student" }}         
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 mt-4">
          <table class="table table-bordered" border="0">
          <table class="table table-bordered" border="0">
          <tbody>                  
              <tr>
                  <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
                  <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
                  <td colspan="2" style="text-align: center;"><b>Reg.No</b></td>
              </tr>

              @php 
                  $count = 0; 
              @endphp

              @foreach($schedule_array as $student)
                  @if($count % 6 == 0)
                      <tr>
                  @endif

                  <td>{{ $student->registration_no }}</td>

                  @php 
                      $count++; 
                  @endphp

                  @if($count % 6 == 0)
                      </tr>
                  @endif
              @endforeach

              {{-- Close the last row if it is not completed --}}
              @if($count % 6 != 0)
                  </tr>
              @endif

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