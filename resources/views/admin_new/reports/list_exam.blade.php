@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Exam</a>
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


    <form action="{{ route('reports.exam.list') }}" method="GET" enctype="multipart/form-data">
    {{ csrf_field() }}

      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 ">
            <div class="col-md-6">
              <div class="row m-2">
                <div class="col-md-6">
                  <select id="program_id" name="program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Program" style="width:100%">
                    <option value="">Select Program</option>
                    @foreach($program_list as $key=>$value)
                    <option value="{{$value->program_id}}" {{request()->program_id == $value->program_id ? 'selected' : ''}}>{{$value->name}}</option>
                    @endforeach
                
                  </select>
                </div>

                <div class="col-md-6">
                  <select id="term_id" name="term_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                    <option value="">Select Term</option>

                    @foreach($term_list as $key=>$value)
                    <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                    @endforeach
                
                  </select>
                </div>



              </div>
            </div>

            <div class="col-md-6">
              <div class="row m-2">

                  
                <div class="col-md-6">
                  <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Course" style="width:100%">
                    <option value="">Select Course</option>

                    @foreach($course_list as $key=>$value)
                    <option value="{{$value->id}}" {{request()->course_id == $value->id ? 'selected' : ''}}>{{$value->title}}</option>
                    @endforeach
                
                  </select>
                </div>


                <div class="col-md-6">
                  <select id="schedule_type" name="schedule_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Schedule Type" style="width:100%">
                    <option value="">Schedule Type</option>
                    <option value="npt" {{request()->schedule_type == 'npt' ? 'selected' : ''}} >Time doesn't Pause</option>
                    <option value="pt" {{request()->schedule_type == 'pt' ? 'selected' : ''}} >Time can Pause</option>
                    <option value="nt" {{request()->schedule_type == 'nt' ? 'selected' : ''}} >No timer</option>
                  </select>
                </div>
               
              </div>
            </div>
          </div>

          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 ">
            <div class="col-md-6">
              <div class="row m-2">


                <div class="col-md-6">
                  <select id="exam_template_type" name="exam_template_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Exam Type" style="width:100%">
                    <option value="">Exam Type</option>
                    <option value="ns" {{request()->exam_template_type == 'ns' ? 'selected' : ''}} >Non-Sectional</option>
                    <option value="snt" {{request()->exam_template_type == 'snt' ? 'selected' : ''}} >Sectional with no time Limit</option>
                    <option value="nt" {{request()->exam_template_type == 'nt' ? 'selected' : ''}} >Sectional with time limit</option>
                  </select>
                </div>
              </div>
            </div>



            
          </div>

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <a href="{{route('reports.exam.list')}}" class="btn btn-label-secondary waves-effect">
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
          <th>Exam Name</th>

          <th>Exam TYpe</th>
          <th>{{ __('adminstaticword.logged_in_time') }}</th>
          <th>{{ __('adminstaticword.logged_out_time') }}</th>

          <th>Schedule Type</th>
          <th>Exam Template Type</th>

          <th>Duration</th>
          <th>Pass Marks</th>
          <th>Total Marks</th>
          <th> Max Attempt Question</th>
          <th>Total Number Question</th>

          <th>Student Log</th>



          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->exam_type}}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->schedule_type}}</td>
          <td>{{$value->exam_template_type}}</td>
          <td>{{$value->duration}}</td>
          <td>{{$value->pass_marks}}</td>
          <td>{{$value->total_marks}}</td>

          <td>{{$value->max_attempt_question}}</td>
          <td>{{$value->total_number_question}}</td>

          <td>
            <a href="{{route('reports.exam.attendence',$value->examination_id)}}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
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
  var columns = [0,1,2,3,4,5,6,7,8,9,10];


  $('#program_id').on('change',function(){



    $('#course_id').empty();
    $('#course_id').append('<option value="">Select Course</option>');

    var program_id = $('#program_id').val();
    var term_id = $('#term_id').val();
    var urlLike = "{{route('ajax.program_term_course')}}";
    if(program_id)
    {

      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",

        url: urlLike,
        data: {program_id : program_id,term_id:term_id},
        success:function(data){   
       
          $.each(data, function(id, title) {
            $('#course_id').append('<option value="'+id+'">'+title+'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });

  $('#term_id').on('change',function(){



    $('#course_id').empty();
    $('#course_id').append('<option value="">Select Course</option>');

    var program_id = $('#program_id').val();
    var term_id = $('#term_id').val();
    var urlLike = "{{route('ajax.program_term_course')}}";
    if(program_id)
    {

      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",

        url: urlLike,
        data: {program_id : program_id,term_id:term_id},
        success:function(data){   
       
          $.each(data, function(id, title) {
            $('#course_id').append('<option value="'+id+'">'+title+'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });


</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection