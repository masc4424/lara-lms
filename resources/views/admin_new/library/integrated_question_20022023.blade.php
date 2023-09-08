@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')


<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Library') }}
        <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.integrated_question') }}</small> 
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

      <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('library')}}">{{ __('adminstaticword.Back') }} </a></li>

    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>




<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-solid">
      
          
        <!-- /.box-header -->
        <!-- form start -->
        <div class="box-body">
          <div class="form-group">

            
         
              <div class="row">
                <div class="col-md-12" style="border-right: 3px solid;">
                  <form id="subject_create" method="post" action="{{ route('library.create') }}" data-parsley-validate class="form-horizontal form-label-left">
                  {{ csrf_field() }}
                  <div class="box-title text-primary text-center"><b>Question Filter Parameters</b></div>


                  <div class="row">

                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="subject_id" id="subject_id" required>
                        <option value="none" selected > 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($course_list as $key=>$value)
                        <option value="{{$value->id}}">{{$value->title}}</option>

                        @endforeach
                       
                      </select>
                    </div>


                   
                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.subject') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="subject_id" id="subject_id" required>
                        <option value="none" selected > 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($subject_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div>


           

                  </div>
                  <br>

                  <div class="row">

                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.module') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="module_id" id="module_id" required>
                        <option value="none" selected > 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($module_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div> 

                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.chapter') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="chapter_id" id="chapter_id" required>
                        <option value="none" selected disabled hidden> 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($chapter_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div>

                    

                  </div>
                  <br>


                  <div class="row">

                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.topic') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="topic_id" id="topic_id" required>
                        <option value="none" selected disabled hidden> 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($topic_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div> 


                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_type') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="question_type_id" id="question_type_id" required>
                        <option value="none" selected disabled hidden> 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($question_type_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div>

                    
                  </div>
                  <br>
                  <div class="row">
                    
                    <div class="col-md-6"> 
                      <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.difficulty') }}: <sup class="redstar">*</sup></label>
                      <select class="form-control js-example-basic-single" name="question_difficulty_id" id="question_difficulty_id" required>
                        <option value="none" selected disabled hidden> 
                         {{ __('adminstaticword.Select') }}
                        </option>

                        @foreach($question_difficulty_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>

                        @endforeach
                       
                      </select>
                    </div>


                  </div>

                  <div class="box-footer">
                    <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button> 

                 


                    <!-- <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion_library" href="#" model-data=""><i class="fa fa-eye" aria-hidden="true"></i> {{__('adminstaticword.integrated_question')}}</a> -->

                     <div class="pull-right"><a class="btn btn btn-danger" href="{{route('question.create',$per_info->library_id)}}">  {{__('adminstaticword.Add')}} {{__('adminstaticword.New')}} {{__('adminstaticword.Question')}}</a></div>
                  </div>
                  </form>




                  <!-- Question Table -->

                  <div class="box-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-bordered table-striped table-responsive display nowrap">

                          <thead>
                            <tr>
                              <th>#</th>
                              <th>{{ __('adminstaticword.question') }}</th>
                              <th>{{ __('adminstaticword.question_type') }}</th>
                             
                              <th>{{ __('adminstaticword.view') }}</th>
                              <th>{{ __('adminstaticword.Add') }}</th>
                              <th>{{ __('adminstaticword.delete') }}</th>
                            </tr>
                          </thead>

                          <tbody>
                            <?php $i=0;?>
                            @foreach($question_info as $top_map)

                            <tr>
                            <?php $i++;?>
                            <td><?php echo $i;?></td>
                            <td>{!! strip_tags($top_map->question_txt) !!}</td>
                            <td>{{ $top_map->qutype_name }}</td> 

                            <td>
                            <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="{{$top_map->question_id}}">
                            <i class="fa fa-fw fa-eye"></i></a>
                            </td> 

                            <td>
                            @if($top_map->library_integrate_question_id == null)
                            <form  method="post" action="{{route('library.integrated-question',$per_info->library_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                            {{ csrf_field() }}

                            <input type="hidden" name="question_id" value="{{$top_map->question_id}}">

                            <button  type="submit" name="submit" value="submit" class="btn btn-warning" onclick="return confirm('Add question..?)" ><i class="fa fa-plus"></i></button>
                            </form>
                            @endif
                            </td>             


                            <td>
                            @if($top_map->library_integrate_question_id) 
                            <form  method="post" action="{{route('library.remove-integrated-question',$top_map->library_integrate_question_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                            {{ csrf_field() }}



                            <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-fw fa-trash-o"></i></button>
                            </form>
                            @endif
                            </td> 

                            </tr>
                                   
                            @endforeach
                                  
                          </tbody>
                        </table>
                    </div>
                  </div>

                  <!-- End question Table -->

                </div>

               
              </div>
              <br>

            
          </div>
        </div>
       
      </div>
    </div>
  </div>



<!--Model start-->
<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">



    </div>
  </div>
</div>
<!--Model close --> 
</section>

@endsection

@section('scripts')


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>




<script type="text/javascript">


  $('.view_qustion').on('click',function(){



    $('.modal-content').html('');
    var urlLike = "{{route('ajax.viewQuestion')}}";
    var question_id = $(this).attr('model-data');
    //console.log(question_id);

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,


      data: {question_id: question_id},
      success:function(data){   
        $('.modal-content').append(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });


  $('.view_qustion_library').on('click',function(){

    $('.modal-content').html('');
    var urlLike = "{{route('ajax.viewIntegratedQuestionPaper')}}";
    var question_id = $(this).attr('model-data');
    var library_id = {{$per_info->library_id}};

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,


      data: {library_id : library_id },
      success:function(data){   
        $('.modal-content').append(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });


  (function($) {
    "use strict";

    $(function() {


    $('.dt-buttons').hide();

    });

  })(jQuery);

  
</script>

@endsection 



