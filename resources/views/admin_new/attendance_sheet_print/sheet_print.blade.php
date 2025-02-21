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
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-150" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" >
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
          Foil No : {{ $schedule_array ? $schedule_array[0]->foil_no : "No Student" }} 
        </div>
        <div class="col-md-6 text-end">
          Date:  {{ $schedule_array ? $schedule_array[0]->date : "No Student" }}           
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
              @foreach($schedule_array as $key=>$schedule)
              <tr>
                <td>{{$key+1}}</td>
                <td>{{ $schedule->admit_card_no }}</td>
                <td>{{ $schedule->registration_no }}</td>
                <td>{{ $schedule->full_name }}</td>
                <td></td>
                <td></td>
              </tr>
              @endforeach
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