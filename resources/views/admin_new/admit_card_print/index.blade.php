@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Print</a>
</li>
@endsection
@section('title', $title)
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
      <h5 class="card-header">{{ __('adminstaticword.Print') }} {{ __('adminstaticword.Admit') }} {{__('adminstaticword.Card') }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
    {{--    <a href="" class="btn btn-primary waves-effect waves-light form-open" 
          data-bs-toggle="popover"
          data-bs-placement="bottom"
          data-bs-content="Click here to add {{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}"
          data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}">
          <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.New') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}
        </a> --}}
      </div>
    </div>
  </div>
</div>
<!-- <form action="{{route('admit_card_print.block_wise_admin_card_print')}}" method="post">
  {{csrf_field()}}
  <div class="row g-2 mb-2">
     <div class="col-md-2 mb-2">
      <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
        <i class="ti ti-eye me-1"></i>Show Report
      </button>
    </div> 
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Block Wise Admit Card Print
          </button>
        </h2>
        <div
          id="accordionTwo"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text
danger">*</span></label>
                <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allo
w-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                      @foreach($schedule_list as $schedule)
                      <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                      @endforeach
                </select>
              </div>
              {{-- <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text
danger">*</span></label>
                <select id="examination_schedule_details_id" name="examination_schedule_details_id" class="form-select se
lect2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div>

              <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }}<span class="text-dan
ger">*</span></label>
                <select id="venue_id" name="venue_id" class="form-select select2" data-allow-clear="true" data-placeholde
r="Select">
                  <option value="">Select</option>
                </select>
              </div>
              <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticwo
rd.Foil') }}<span class="text-danger">*</span></label>
                <select id="foil_id" name="foil_id" class="form-select select2" data-allow-clear="true" data-placeholder=
"Select">
                  <option value="">Select</option>
                </select>
              </div> --}}
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" name="print" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('
adminstaticword.Search') }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</form> -->
@if(permissionCheck(['print_admit_card', 'All Permission']))
  <div class="row g-2 mb-2">
    <!-- <div class="col-md-2 mb-2">
      <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
        <i class="ti ti-eye me-1"></i>Show Report
      </button>
    </div> -->
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            <!-- Block Wise Admit Card Print -->
            Advance Search
          </button>
        </h2>
        <div
          id="accordionTwo"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="col-md-4 mb-2">
                <label for="examination_schedule_id" class="form-label">{{ __('adminstaticword.Schedule') }}</label>
                <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}">
                  <option value="">{{__('adminstaticword.Select')}}</option>
                    @foreach($schedule_list as $schedule)
                      <option value="{{$schedule->examination_schedule_id }}">{{$schedule->schedule_title}}</option>
                    @endforeach
                </select>
              </div>
              <div class="col-md-4 mb-2">
                <label for="university_program_id" class="form-label">{{__('adminstaticword.Program')}}</label>
                <select id="university_program_id" name="university_program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
                  @foreach($program_list as $program)
                    <option value="{{$program->university_program_id }}">{{$program->name}} ({{$program->code}})</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 mb-2">
                <label for="program_id" class="form-label">{{__('adminstaticword.Semester')}}</label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
                  @foreach($semester_list as $sem)
                    <option value="{{$sem->program_id }}">{{$sem->name}}</option>
                  @endforeach
                </select>
              </div>
              {{-- <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
                <select id="examination_schedule_details_id" name="examination_schedule_details_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div>

              <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }}<span class="text-danger">*</span></label>
                <select id="venue_id" name="venue_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div>
              <div class="col-md-6 mb-4">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}<span class="text-danger">*</span></label>
                <select id="foil_id" name="foil_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div> --}}
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>

          <th>{{ __('adminstaticword.No') }}. {{ __('adminstaticword.Student') }}</th>


          <th>{{ __('adminstaticword.Status') }}</th>       

          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>      
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "Schedule",
    ajaxUrl = "{{route('admit_card_print.index')}}";


$(document).on('change', 'select#examination_schedule_details_id', function() {
    //var ScheduleDtlsSelector = $('select#examination_schedule_details_id');
    var id =$(this).val();
    if(id) 
    {
      var ajaxUrl = "{{route('admit_card_print.get_venue_by_schedule_details_id')}}";
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: {examination_schedule_details_id:id},
        success:function(data){

          console.log(data);
          if(data.status == 'true') {

          $('#venue_id').html('<option value="" selected>Select Venue</option>');
          $.each(data.result, function(i, v){
              $('#venue_id').append('<option value="'+v.venue_id+'">'+v.venue_name+'</option>');
            });

          } else {
            $('#venue_id').html('<option value="" selected>Select Venue</option>');
          }
        }
      });
    }
    else
    {
      $('#venue_id').html('<option value="" selected>Select Venue</option>');
    }
  });

$(document).on('change', 'select#venue_id', function() {
    var examination_schedule_details_id = $('#examination_schedule_details_id').find(":selected").val();
    var foil_id =$(this).val();
    if(foil_id) 
    {
      var ajaxUrl = "{{route('admit_card_print.get_foil_by_venue_id')}}";
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: {foil_id:foil_id,examination_schedule_details_id:examination_schedule_details_id},
        success:function(data){

          console.log(data);
          if(data.status == 'true') {

          $('#foil_id').html('<option value="" selected>Select Foil</option>');
          $.each(data.result, function(i, v){
              $('#foil_id').append('<option value="'+v.exam_schedule_foil_id+'">'+v.foil_no+'</option>');
            });

          } else {
            $('#foil_id').html('<option value="" selected>Select Foil</option>');
          }
        }
      });
    }
    else
    {
      $('#foil_id').html('<option value="" selected>Select Foil</option>');
    }
  })
   
</script>
<script src='{{asset(theme."assets/page/admit_card_print.js?v=".time())}}'></script>
@endsection