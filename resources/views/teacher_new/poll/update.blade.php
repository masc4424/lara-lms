@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
@if(isset($course_title))
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">Active Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.content',$cid)}}">{{$course_title}}</a>
</li>
@endif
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
  <div class="col-10 pr-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Poll : {{$title}}</h5>
    </div>
  </div>
  <!-- <div class="col-2">
    <a class="btn btn-outline-primary badge bg-label-primary float-end" href="#">
      <i class="ti ti-sunglasses me-1"></i>
      Preview
    </a>
  </div> -->
</div>

<div class="col-md-12">

<form id="validation-form" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="card mb-3">
    <div class="card-header pt-1">
      <ul class="nav nav-tabs card-header-tabs" role="tablist">
        <li class="nav-item" role="presentation">          
          <a href="javascript:void(0)" class="nav-link active" role="tab">
          Update Poll
          </a>
        </li>
        <li class="nav-item" role="presentation">
          <a href="{{route('teacher.poll.settings',[$pid,$cid,$sid,$ccid])}}" class="nav-link" role="tab">
          Settings
          </a>
        </li>
      </ul>
    </div>
    <div class="card-body card-action">
      <div class="card-header align-items-center px-0 py-1">
        <h5 class="card-action-title mb-0">Question</h5>
        <div class="card-action-element">
          <button class="btn btn-primary pb-lg-2 pt-lg-2 mt-2 mb-2" type="button" id="addQuestion">
            <i class="ti ti-plus"></i>
            Add Question
          </button>
        </div>
      </div>
      @foreach($pollQuestions as $key => $question)
      <div class="dynamic_question_wrapper" id="ques{{$key+1}}">
        <div class="card mb-4 p-2 h-100 shadow-none border">
          <div class="card-body">
            @if($key>0)
            <div class="col-md-12 d-flex justify-content-between">
              <div></div>
              <button type="button" class="btn btn-label-danger badge btn-remove-existing-question" data-id="{{$question->poll_content_id}}" data-action="{{route('teacher.poll.delete_question')}}" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>
            </div>
            @endif
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="name">Question <span class="text-danger">*</span></label>
                <input type="hidden" name="questions[{{$key+1}}][content_id]" value="{{$question->poll_content_id}}">
                <input type="hidden" name="questions[{{$key+1}}][question_id]" value="{{$question->content_ref_id}}">
                <input type="text" name="questions[{{$key+1}}][title]" value="{{$question->question_txt}}" class="form-control" placeholder="Enter Question" required>
              </div>
                <div class="card-header align-items-center px-0">
                  <h5 class="card-action-title mb-0">Options</h5>
                  <div class="card-action-element">
                    <button class="btn btn-label-success badge btn_add_option" type="button" data-question-number="{{$key+1}}">
                      <i class="ti ti-plus me-1"></i>
                      Add Option
                    </button>
                  </div>
                </div>
                <div class="dynamic_options">
                  @for($i=1;$i<=$question->maxoption;$i++)
                  @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; @endphp
                  @if($i>2)
                  <div class="dynamic_options_wrapper" data-question-number="{{$key+1}}">                      
                    <div class="form-group mb-3 mt-2 row">
                      <label class="form-label" for="name">Option <span class="option-sl">{{$i}}</span> <span class="text-danger">*</span></label>
                      <input type="hidden" name="questions[{{$key+1}}][question_options_id][]" value="{{$question->$option_id}}">
                      <div class="col-sm-11 col-md-11">
                        <input type="text" name="questions[{{$key+1}}][question_options][]" value="{{$question->$option_value}}" class="form-control" placeholder="" required>
                      </div>
                      <div class="col-sm-1 col-md-1 mt-1">
                        <button type="button" class="btn btn-outline-danger badge bg-label-danger mt-0 float-end btn-remove-existing-question-option" data-id="{{$question->$option_id}}" data-action="{{route('teacher.poll.delete_question_option')}}" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>
                      </div>
                    </div>
                  </div>
                  @else
                  <div class="dynamic_options_wrapper" data-question-number="{{$key+1}}">                      
                    <div class="form-group mt-2">
                      <label class="form-label" for="name">Option <span class="option-sl">{{$i}}</span> <span class="text-danger">*</span></label>
                      <input type="hidden" name="questions[{{$key+1}}][question_options_id][]" value="{{$question->$option_id}}">
                      <input type="text" name="questions[{{$key+1}}][question_options][]" value="{{$question->$option_value}}" class="form-control" placeholder="" required>
                    </div>
                  </div>
                  @endif
                  @endfor
                </div>
            </div>
            <div class="mb-0 mt-4">
              <label class="switch switch-primary">
                <input type="checkbox" class="switch-input" name="questions[{{$key+1}}][allow_multiple_answers]" @if($question->question_type=='msq') checked @endif>
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">Allow multiple answers</span>
              </label>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      <div id="dynamic_question">
      </div>
    </div>
  </div>
  <div class="col-12">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Update
      </button>
      {{-- <button class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</button> --}}
      <a href="{{ route('teacher.course.content', ['id' => $cid]) }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>

    </div>
</form>
</div>
@endsection
@section('scripts')
<script>
  var totalQuestion = '{{$pollTotalQuestions}}';
</script>
<script src='{{asset(theme."assets/page/poll.js?v=".time())}}'></script>
@endsection