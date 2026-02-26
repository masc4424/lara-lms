@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('reports.exam.list_marks')}}" class="text-black">{{ __('adminstaticword.Student').' '.__('adminstaticword.Marks') }}</a>
</li>
@endsection

@section('title', $title)
@section('body')

<a href="{{ route('reports.exam.list_marks') }}"><i class="ti ti-arrow-left text-muted mb-2"></i></a>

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


      <form action="{{ route('reports.exam.marks_exam',$examination_id) }}" method="GET" enctype="multipart/form-data">
      {{ csrf_field() }}

      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 ">
            <div class="col-md-6">
              <div class="row m-2">
                <div class="col-md-6">

                  <input type="text" id="mobile" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="32"  value="{{request()->mobile }}"/>

                  
                </div>

             


              </div>
            </div>

          </div>

          

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <a href="{{ route('reports.exam.marks_exam',$examination_id) }}" class="btn btn-label-secondary waves-effect">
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

          <th>Total Question</th>
          <th>Total Correct Question</th>
          <th>Marks</th>
          <th>View Report</th>


          
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->id}}</td>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>
          <td>{{$value->email}} </td>
          <td>{{$value->total_question}}</td>
          <td>{{$value->get_correct}}</td>
          <td>{{$value->get_marks}}</td>

          <td>
            @if(permissionCheck(['admin_exam_attendance', 'All Permission']))
              <a href="{{route('reports.exam.exam_report',[$examination_id,$value->id])}}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
            @endif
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
  var columns = [0,1,2,3,4,5];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection