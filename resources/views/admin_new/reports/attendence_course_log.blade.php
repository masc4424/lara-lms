@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('reports.attendance') }}">Today's Classes</a>
</li>
@endsection
@section('title', $title)
@section('body')



<div class="accordion stick-top accordion-bordered" id="courseContent">
  <div class="accordion-item mb-1 {{request()->_token ? 'Active' : ''}}">
    <div class="accordion-header" id="headingTwo">
      <button
        type="button"
        class="bg-lighter rounded-0 accordion-button {{request()->_token ? 'collapsed' : ''}}"
        data-bs-toggle="collapse"
        data-bs-target="#chapterTwo"
        aria-expanded="{{request()->_token ? 'true' : 'false'}}"
        aria-controls="chapterTwo">
        <span class="d-flex flex-column">
          <span class="h5 mb-1">Advance Search</span>
          
        </span>
      </button>
    </div>
    <div id="chapterTwo" class="accordion-collapse {{request()->_token ? 'collapsed show' : 'collapse'}} m-2" data-bs-parent="#courseContent">


      <form action="{{ route('reports.course.routine_attendance',$per_info->routine_id) }}" method="GET" enctype="multipart/form-data">
      {{ csrf_field() }}

      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 ">
            <div class="col-md-12">
              <div class="row m-2">
                <div class="col-md-4">
                  <input type="number" id="mobile" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="32"  value="{{request()->mobile }}"/>
                </div>
                <div class="col-md-4">
                  <input type="text" id="full_name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Full Name" name="full_name" value="{{request()->full_name }}"/>
                </div>
                <div class="col-md-4">
                  <input type="email" id="email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Email" name="email" value="{{request()->email }}"/>
                </div>

              </div>
            </div>

          </div>

          

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <a href="{{ route('reports.course.routine_attendance',$per_info->routine_id) }}" class="btn btn-label-secondary waves-effect">
              Reset
            </a>
          </div>

        </div>
      </div>

      </form>


    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Student Name</th>
          <th>Email</th>
          <th>Attendance Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->student_name}}</td>
          <td>{{$value->s_email}}</td>
          <td class="text-center">
              @if($value->attendence_status != 'N_start' && isset(lable[$value->attendence_status]))
                  <span class="badge {{ lebale_color[$value->attendence_status] ?? '' }}">
                      {{ lable[$value->attendence_status] }}
                  </span>
              @else
                  <span>-</span>
              @endif
              {{-- {{ $value->attendence_status }} --}}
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
  var title = '{{$title}}';
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection