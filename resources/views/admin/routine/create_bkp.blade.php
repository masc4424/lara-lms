@extends('admin/layouts.master')
@section('title', 'Create Course - Admin')
@section('body')
<style>
.daterangepicker {
    top: 0px;
    left: 0px;
}
</style>

<section class="content-header">
  <h1>
    {{ __('adminstaticword.create') }} {{ __('adminstaticword.Routine') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('routine.index')}}">{{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Dashboard') }}</a></li>
    <li class="active">{{ __('adminstaticword.create') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <!-- left column -->
    <div class="col-md-12">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="box-header with-border">
          <div class="row">
            <div class="col-md-10">
              <h3 class="box-title">Basic Information</h3>
            </div>
            <div  class="col-md-2">
                <div><a href="{{route('routine.index')}}" data-toggle="tooltip" data-original-title="Go back" class="btn-floating"><button class="btn btn-xs btn-primary abc"> <i class="fa fa-angle-double-left" aria-hidden="true"></i> {{ __('adminstaticword.Back') }}</button></a></div>
            </div>
          </div>
        </div>
         
        <div class="box-body">
          <div class="form-group">
            <form action="{{route('routine.create')}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }}
              <div class="row">
                {{-- 
                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label for="exampleInputTit1e" class="sub-label">Title: <span class="redstar">*</span></label>
                      <input type="text" class="form-control mt-0 pull-right" id="title" name="" placeholder="Enter a title for the routine">
                  </div>
                </div>
                !--}}
                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Semester') }}: <span class="redstar">*</span></label>
                    <select name="program_id" id="program_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                      @foreach($program_list as $key=>$value)

                        <option value="{{$value->program_id}}" >{{$value->name}}</option>

                      @endforeach
                    </select>
                  </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Course') }}: <span class="redstar">*</span></label>
                    <select name="course_id" id="course_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>

                      @foreach($course_list as $key=>$value)
                        <option value="{{$value->id}}" >{{$value->title}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

              </div> 
              <div class="row">

               

                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Section') }}: <span class="redstar">*</span></label>
                    <select name="section_id" id="section_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.Section') }}</option>
                      @foreach($section_list as $key=>$value)

                         <option value="{{$value->section_id}}" >{{$value->name}}</option>

                      @endforeach
                    </select>
                  </div>
                </div>

                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Instructor') }}: <span class="redstar">*</span></label>
                    <select name="instructor_id" id="instructor_id" class="form-control js-example-basic-single" required>


                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>

                      @foreach($user_list as $key=>$value)

                      <option value="{{$value->id}}" >{{$value->fname}} {{$value->mname}} {{$value->lname}} </option>

                      @endforeach
                    </select>
                  </div>
                </div>

             
              </div>

              



              <div id="plan_the_routine">
                <div class="row">
                  <div class="col-md-12">
                    <label class="text-uppercase" for="exampleInputDetails">Plan the Routine :</label>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-8" id="dynamic_course_mapping">
                    <div class="box box-custom">
                      <div class="box-body">
                        <div class="row">
                          <div class="col-sm-12">
                            <!-- radio -->
                            <div class="form-group"><label class="text-uppercase" for="exampleInputDetails">Class Mode :</label></div>
                            <div class="form-group">
                              <label class="sub-label"><input type="radio" name="class_mode" class="minimal" value="off" checked> <span class="ml-5">Offline</span></label>
                              <label class="sub-label ml-5"><input type="radio" name="class_mode" class="minimal" value="on" disabled> <span class="ml-5">Online</span></label>
                            </div>
                          </div>
                        </div>
                        <div class="row mt-10 online-fields d-none">
                          <div class="col-md-12">
                            <div class="form-group"><label class="text-uppercase" for="exampleInputDetails">Select a medium:</label></div>
                            <div class="form-group">
                              <div class="checkbox-wrapper-16">
                                <label class="checkbox-wrapper">
                                  <input type="radio" class="checkbox-input" name="medium" checked />
                                  <span class="checkbox-tile">
                                    <span class="checkbox-label">
                                      <img class="zoom" src="{{ asset('images/videocall/zoom.svg') }}"/>
                                    </span>
                                  </span>
                                </label>
                                <label class="checkbox-wrapper">
                                  <input type="radio" class="checkbox-input" name="medium" />
                                  <span class="checkbox-tile">
                                    <span class="checkbox-label">
                                      <img class="teams" src="{{ asset('images/videocall/teams.svg') }}"/>
                                    </span>
                                  </span>
                                </label>
                                <label class="checkbox-wrapper">
                                  <input type="radio" class="checkbox-input" name="medium" />
                                  <span class="checkbox-tile">
                                    <span class="checkbox-label">
                                      <img class="meets" src="{{ asset('images/videocall/google-meet.svg') }}"/>
                                    </span>
                                  </span>
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-12">
                            <!-- radio -->
                            <div class="form-group">
                              <label class="text-uppercase" for="exampleInputDetails">Schedule your class :</label>
                              <div class="checkbox-wrapper-34 d-inline-flex pull-right">
                                <label class="text-uppercase mr-5">Repetitions</label>
                                <input class="tgl tgl-ios" name="isRepetition" id="isRepetition" type="checkbox" value="1">
                                <label class="tgl-btn" for="isRepetition"></label>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label for="exampleInputTit1e" class="sub-label">Start Date: <sup class="redstar">*</sup></label>
                                  <div class="input-group">
                                    <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" class="form-control mt-0  pull-right" id="startDate" name="start_date" placeholder="MM/DD/YYYY" value="{{date('d-m-Y')}}" required>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-6 repetition-fields d-none">
                                <div class="form-group">
                                  <label for="exampleInputTit1e" class="sub-label">End Date:</label>
                                  <div class="input-group">
                                    <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" class="form-control mt-0  pull-right" id="endDate" name="end_date" placeholder="MM/DD/YYYY">
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="row repetition-fields mt-10 d-none">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <div class="checkbox-wrapper-16">
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="mon" class="checkbox-input" checked />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Mon</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="tue" class="checkbox-input" checked />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Tue</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="wed" class="checkbox-input" checked />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Wed</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="thu" class="checkbox-input" checked />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Thu</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="fri" class="checkbox-input" checked />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Fri</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="sat" class="checkbox-input" />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Sat</span>
                                      </span>
                                    </label>
                                    <label class="checkbox-wrapper">
                                      <input type="checkbox" name="sun" class="checkbox-input" />
                                      <span class="checkbox-tile">
                                        <span class="checkbox-label">Sun</span>
                                      </span>
                                    </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label for="exampleInputTit1e" class="sub-label">Begin at: <sup class="redstar">*</sup></label>
                                  <div class="input-group">
                                    <div class="input-group-addon">
                                      <i class="fa fa-clock-o"></i>
                                    </div>
                                    <input type="text" class="form-control mt-0 timepicker pull-right" id="begin_at" name="begin_at" placeholder="" required>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label for="exampleInputTit1e" class="sub-label">Duration: <sup class="redstar">*</sup></label>
                                  <div class="input-group">
                                    <input type="number" class="form-control mt-0 pull-right" id="duration" name="duration" placeholder="" min="1" step="1" required>
                                    <div class="input-group-addon">
                                      Min
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label for="exampleInputTit1e" class="sub-label">Location:</label>
                                    <input type="text" class="form-control mt-0 pull-right" id="location" name="location" placeholder="Type a location where this class will be held">
                                </div>
                              </div>
                            </div>


                            {{-- 
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <div class="create-btn mt-8"><a href="javascript:void(0);" class="open-program text-uppercase"><b>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Description') }}</b></a></div>
                                </div>
                              </div>
                            </div>
                            !--}}

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="box-footer pl-0">
                <button type="submit" class="btn btn-primary btn-question-action" name="create_routine" value="save">{{ __('adminstaticword.Save') }} {{ __('adminstaticword.Routine') }}</button>

                {{-- 
                <button type="button" class="btn btn-outline-primary">Continue without saving</button>
                !--}}
              </div>
            </form>
          </div>
        </div>
        <!-- /.box -->
      </div>
      <!-- /.box -->
    </div>
  </div>
  <!-- /.row -->
</section> 

@endsection

@section('scripts')


<script>



(function($) {
"use strict";
  $(function() {
    $('.js-example-basic-single').select2();
  });


  $( "#startDate,#endDate" ).datepicker({
    changeYear: true,
    yearRange: "-100:+0",
    dateFormat: 'dd-mm-yy',
  });


  $(function() {
    $('#cb1').change(function() {
      $('#j').val(+ $(this).prop('checked'))
    })
  })

  $('#isRepetition').on('change',function(){
    if($(this).is(':checked')) {
      $(".repetition-fields").removeClass('d-none');
    }else{
      $(".repetition-fields").addClass('d-none');
    }
  });

  $('input[name="class_mode"]').on('ifChanged', function (e) {
    var class_mode = $('input[name="class_mode"]:checked').val();
    if(class_mode=='online') {
      $(".online-fields").removeClass('d-none');
    }else{
      $(".online-fields").addClass('d-none');
    }
  });

})(jQuery);
</script>
  
@endsection
