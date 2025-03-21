@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', __('adminstaticword.Class').' '.__('adminstaticword.Attendance'))
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css" />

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.Class') }} {{ __('adminstaticword.Attendance') }}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Class') }} {{ __('adminstaticword.Attendance') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }}  <span class="text-danger">*</span></label>
                <div class="form-group">
                  <select id="terms_id" name="terms_id" class="form-control form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}"  data-row="1" >
                    <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}</option>
                    @foreach($terms as $val)
                      <option value="{{$val->term_id}}">{{$val->term_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="semester_id" name="semester_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}"  data-row="1" >
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }}  <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}"  data-row="1" >
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                </select>
              </div>
            </div>
             <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}  <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}"  data-row="1" >
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Month') }}  <span class="text-danger">*</span></label>
                <div class='input-group date'>
                  <input name="month_year" type='text' class="form-control" id='month_year' />
                </div>
              </div>
            </div>
            <div class="col-12">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
              {{ __('adminstaticword.Submit') }}
              </button>
            </div>


            <div class="col-12 mt-4">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</th>
                    <th>                      
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>John</td>
                    <td>Doe</td>
                    <td>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="check1" name="option1" value="something" checked>
                        <label class="form-check-label">{{ __('adminstaticword.Absent') }}</label>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>Mary</td>
                    <td>Moe</td>
                    <td>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="check1" name="option1" value="something">
                        <label class="form-check-label">{{ __('adminstaticword.Absent') }}</label>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>July</td>
                    <td>Dooley</td>
                    <td>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="check1" name="option1" value="something" checked>
                        <label class="form-check-label">{{ __('adminstaticword.Absent') }}</label>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
  <!--    <div class="col-12">
         @if(permissionCheck(['user.create']))
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        @endif
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div> !-->
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<script>
$(function() {
  $('#month_year').datetimepicker({
    viewMode: 'months',
    format: 'YYYY-MM'
  });
});
</script>
<script>
$(document).on('change', 'select#terms_id', function() {
    var terms_id =$(this).val();
    var levelSelector_semester = $('select#semester_id');

    if(terms_id) 
    {
      var ajaxUrl = APP_URL+"/bulk-import/get_semester_by_terms/"+terms_id;
      
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success:function(data){
          console.log(data.status);
          if(data.status == 'true')
          {
            var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
            $.each(data.semester_details, function(key, value) {
              html_semester+= "<option value='"+ value.program_id +"'>"+ value.semester +"</option>"
            });
            levelSelector_semester.html(html_semester);

            // var html_program = "<option value=''>Select Program</option>";
            // $.each(data.program_details, function(key, value) {
            //   html_program+= "<option value='"+ value.university_program_id +"'>"+ value.program +"</option>"
            // });
            // levelSelector_program.html(html_program);
          }
          else
          {
            var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
            levelSelector_semester.html(html_semester);
            // var html_program = "<option value=''>Select Program</option>";
            // levelSelector_program.html(html_program);
          }
        }
      });
    }
    else
    {
            var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
            levelSelector_semester.html(html_semester);
            // var html_program = "<option value=''>Select Program</option>";
            // levelSelector_program.html(html_program);
    }
  });
</script>
@endsection
