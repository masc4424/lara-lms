@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title', __('adminstaticword.Generate').' '.__('adminstaticword.Admit').' '.__('adminstaticword.Card'))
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
      <h5 class="card-header">{{__('adminstaticword.Generate')}} {{__('adminstaticword.Admit')}} {{__('adminstaticword.Card')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        {{-- @if(permissionCheck(['exam_schedule_create','All Permission']))
           @if($has_new_schedule)
            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('generate_admit_card.generate_new_admit_card')}}" data-title="{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}">
              <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}
            </a>
          @endif
        @endif !--}}
      </div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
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
            {{-- <div class="col-md-6 mb-4">
              <select id="schedule_id" name="schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.All') }} {{ __('adminstaticword.Schedules') }}" required>
                <option value="">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Schedules') }}</option>
                @foreach($schedule as $val)
                <option value="{{$val->examination_schedule_id}}">{{$val->schedule_title}}</option>
                @endforeach
              </select>
            </div> !--}}
            <div class="col-md-6 mb-2">
              <div class="form-group">
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                  @foreach($terms as $term)
                    <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6 mb-2">
              <div class="form-group">
                <select id="examination_name_id" name="examination_name_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Examination')}} {{__('adminstaticword.Type')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Examination')}} {{__('adminstaticword.Type')}}</option>
                  @foreach($examination_name_list as $value)
                    <option value="{{$value->examination_name_id}}">{{$value->name}}</option>
                  @endforeach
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
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="table no-wrap">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Term') }}</th>
          <th>{{ __('adminstaticword.No') }}. {{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}</th>
          <th>{{ __('adminstaticword.Print') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}</th>
          <th>{{ __('adminstaticword.Dispatch') }}</th>
          <th>{{ __('adminstaticword.application_status') }}</th>
          <th>{{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }} {{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
      <tbody>
      @foreach($schedule_list as $key=>$value)
        <tr>
          <td>{{$value->schedule_title}}</td>
          <td>{{$value->term_name}}</td>
          <td>{{$value->count_student}}</td>
          <td>{{$value->gn_admint_card_student}}</td>
          <td>{{$value->numberof_dispatch}}</td>
          <td>{{$value->numberof_print}}</td>
          <td>
            {{PRE_EXAM_AUTOMATION_STATUS[$value->pre_exam_automation_status]}}
            @if($value->pre_exam_automation_status == 'f')
            <i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="{{$value->pre_exam_automation_failure_reason}}" data-bs-original-title="{{$value->pre_exam_automation_failure_reason}}"></i>
            @endif
          </td>
          <td>
            @if($value->is_generate_admit_card == 'y')
              <span class="badge bg-label-success">{{ __('adminstaticword.Published') }}</span>
            @else
              <span class="badge bg-label-danger">{{ __('adminstaticword.Unpublished') }}</span>
            @endif
          </td>
          <td>
            <div class="d-inline-block">
              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              @if($value->pre_exam_automation_status == 'c')
                @if($value->admit_card_generate_status != 'c')
                <div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="{{route('generate_admit_card.add_new_admit_card',$value->examination_schedule_id)}}" class="dropdown-item">{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}</a>                
                </div>
                @endif
                @if($value->admit_card_generate_status == 'c')
                <div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="{{route('generate_admit_card.admit_card_assign_student',$value->examination_schedule_id)}}" class="dropdown-item">Student List View</a>                
                  @if($value->is_generate_admit_card == 'y')
                    <a href="javascript:void(0);" 
                      class="dropdown-item change-status"
                      data-id="{{ $value->examination_schedule_id }}"
                      data-action="{{ route('generate_admit_card.admit_card_publish', $value->examination_schedule_id) }}"
                      data-status="n">
                      {{ __('adminstaticword.Unpublish') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}
                    </a>
                  @else
                    <a href="javascript:void(0);" 
                      class="dropdown-item change-status"
                      data-id="{{ $value->examination_schedule_id }}"
                      data-action="{{ route('generate_admit_card.admit_card_publish', $value->examination_schedule_id) }}"
                      data-status="y">
                      {{ __('adminstaticword.Publish') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}
                    </a>
                  @endif
                </div>
                @endif
              @else
                <div class="dropdown-menu dropdown-menu-end m-0">
                  <form class="form-generate" id="form_generate_{{$value->examination_schedule_id}}" action="{{route('generate_admit_card.finalize_application')}}" method="post">
                    {{csrf_field()}}
                    <input type="hidden" name="examination_schedule_id" value="{{$value->examination_schedule_id}}" />
                    <button type="submit" class="dropdown-item text-info">Finalize Application</button>
                  </form>               
                </div>
              @endif
            </div>
          </td>
        </tr>
       @endforeach 
      </tbody>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
loadSelect2()
  $('#validation-form').validate({
    rules: {
      schedule_id: {
        required: true,
      }
    },
    messages: {
      schedule_id: {
        required: "Please select a schedule",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        action = $(this).data('action'),
        status = $(this).data('status');

    if(id && action) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: action,
            dataType: "json",
            data: {
                id: id,
                is_generate_admit_card: status
            },
            success: function(response) {
                if(response.error) {
                    toastr.error(response.error);
                } else { 
                    toastr.success(response.success);
                    location.reload();
                }
            },
            error: function() {
                toastr.error("Something went wrong! Please try again");
            }
        });
    }   
  });


  $(document).on('submit', '.form-generate', function(event) {
    event.preventDefault();
    var scheduleTitle = $(this).closest('tr').find('td:first').text(),
        data = $(this).serialize(),
        action = $(this).attr('action');
    
    Swal.fire({
      title: 'Are you sure you want to finalize application for "' + scheduleTitle + '" ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $('#arivooLoader').show();
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {            
            if(response.error) {
              toastr.error(response.error);
              $('#arivooLoader').hide();
            } else {
              $('#arivooLoader').hide();
              location.reload();
              
              Swal.fire({
                title: 'Success!',
                text: response.success || 'Application Process finalized successfully',
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  $(document).on('click', '#search', function() {
    let term_id = $('#term_id').val();
    let examination_name_id = $('#examination_name_id').val();
    window.location.href = "{{ route('generate_admit_card.index') }}" + "?term_id=" + term_id + "&examination_name_id=" + examination_name_id;
  });

</script>
@endsection