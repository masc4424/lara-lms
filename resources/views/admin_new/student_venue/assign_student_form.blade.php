@extends(view_admin.'/layouts.master')


@section('title', $title)
@section('stylesheets')
<style>
.switch .switch-input:checked ~ .switch-toggle-slider::after {
    left: 3.15rem;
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

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


  <div class="col-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">{{__('adminstaticword.Assign')}} {{__('adminstaticword.Students')}}</h5>
    </div>
  </div>
  <div class="col-12 mb-4">
    <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-6">
              <div class="mb-3">

                <label class="form-label" for="basic-default-fullname">Schedule Name</label>
                 <select id="examination_schedule" class="form-select select2" id="basic-default-country" required>
                  <option value="0">Select Schedule</option>
                    @foreach($schedule_list as $schedule)
                    <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                    @endforeach
                </select>
              </div>

            </div>
            <div class="col-6">

              <div class="mb-3">
                <label class="form-label" for="basic-default-country">Venue</label>
                <select class="form-select select2" id="search_venue_id" required>
                  <option value="">Select Venue</option>
                </select>
              </div>
            </div>
          </div>

          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
    </div>
  </div>
 
  <div id="search_value"></div>


    


@endsection

@section('scripts')
<script>
var page = "Student Vanue",
    ajaxUrl = "{{route('student_venue.get_search_student')}}";
    ajaxUpdateStatusUrl = "";
$(document).on('change', '#examination_schedule', function() {
    var examination_schedule_id = $(this).val(),
        ajaxFormUrl = "{{route('student_venue.get_venue_by_schedule')}}";
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      data: {examination_schedule_id:examination_schedule_id},
      beforeSend:function(){
      },
      success:function(data){
        if(data.status == 'true') {

          $('#search_venue_id').html('<option value="" selected>Select Venue</option>');
        $.each(data.result, function(i, v){
            $('#search_venue_id').append('<option value="'+v.venue_id+'">'+v.venue_name+'</option>');
          });

        } else {
          $('#search_venue_id').html('<option value="" selected>Select Venue</option>');
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
});

$(document).on('click', '#search', function() {
    var examination_schedule = $('#examination_schedule').val(),
        search_venue_id = $('#search_venue_id').val(),
        ajaxFormUrl = "{{route('student_venue.get_search_student')}}";
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "html",
      data: {examination_schedule:examination_schedule,search_venue_id:search_venue_id},
      beforeSend:function(){
      },
      success:function(data){


       $('#search_value').html(data);

       setTimeout(function() {alert("12356");
  loadDT(dt_ajax_table, config);
}, 2000);

       


        // if(data.status == 'true') {

        //   $('#search_venue_id').html('<option value="" selected>Select Venue</option>');
        // $.each(data.result, function(i, v){
        //     $('#search_venue_id').append('<option value="'+v.venue_id+'">'+v.venue_name+'</option>');
        //   });

        // } else {
        //   $('#search_venue_id').html('<option value="" selected>Select Venue</option>');
        // }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
});
</script>

<script src='{{asset(theme."assets/page/assign_student_venue.js?v=".time())}}'></script>
@endsection