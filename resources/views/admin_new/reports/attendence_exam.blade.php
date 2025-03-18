@extends(view_admin.'/layouts.master')
@section('title', 'Examinations Report')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('reports.examinations')}}">Reports & Analytics</a>
</li>
@endsection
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
      <form action="{{ route('reports.exam.attendence',$examination_id) }}" method="GET" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="row">
          <div class="col-12">
            <!-- <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 "> -->
            <div>
              <div class="row m-2">
                <div class="col-md-4">
                  <input type="text" id="mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="15"  value="{{request()->mobile }}"/>
                </div>
                <div class="col-md-4">
                  <input type="text" id="name" class="form-control" placeholder="Enter Name" name="name" value="{{ request()->name }}" />
                </div>
                <div class="col-md-4">
                  <select id="status" class="form-control select2" name="status">
                    <option value="">Select Status</option>
                    <option value="a" {{ request()->status == 'a' ? 'selected' : '' }}>Absent</option>
                    <option value="c" {{ request()->status == 'c' ? 'selected' : '' }}>Completed</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
              <a href="{{ route('reports.exam.attendence',$examination_id) }}" class="btn btn-label-primary waves-effect">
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
          <th>Student Id</th>

          <th>Name</th>
          <th>Email</th>
          <th>{{ __('adminstaticword.logged_in_time') }}</th>

         

          <th>Early Exit</th>

          <!-- <th>RESUMED STATUS</th> -->

          <th>Technical Issue</th>




          <th>Logged out (Time)</th>

 

     
    
          
          <!-- <th>Exam Re-attempts</th> -->
          

          <th>Status</th>
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->system_generte_id}}</td>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>
          <td>{{$value->email}} </td>
          <td>{{$value->start_time ? $value->start_time : '--'}}</td>
          <td><span class="badge  bg-label-danger">{{$value->start_time ? 'Yes' : '--'}}</span></td>

          <!-- <td><span class="badge  bg-label-danger">{{$value->start_time ? 'Not yet' : '--'}}</span></td> -->
          <td><span class="badge  bg-label-danger">{{$value->start_time ? 'None' : '--'}}</span></td>
          


          <td>{{$value->end_at ? $value->end_at : '--'}}</td>
        
          
          
          

          <!-- <td><span class="badge bg-label-danger">Restricted</span></td> -->

          <td><span class="badge  {{lebale_color[$value->exam_status]}}">{{lable[$value->exam_status]}}</span></td>

         

     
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
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection