@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')



<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> {{ __('adminstaticword.question') }} {{ __('adminstaticword.integration_in') }} {{ __('adminstaticword.question_paper') }}</h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">

              
           
                <div class="row">
                  <div class="col-md-9" style="border-right: 3px solid;">
                    <form id="subject_create" method="post" action="{{ route('question_paper.create') }}" data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    <div class="box-title text-primary text-center"><b>Question Filter Parameters</b></div>


                    <div class="row">
                     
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

                    </div>
                    <br>

                    <div class="row">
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

                    </div>
                    <br>


                    <div class="row">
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
                    <br>


                    <div class="row">
                     

                      <div class="col-md-6"> 
                        <label for="role">{{ __('adminstaticword.question_bank') }} : </label>
                        <select class="form-control js-example-basic-single search" name="question_bank" id="question_bank" required>
                          <option value="" selected disabled hidden> 
                           {{ __('adminstaticword.Select') }}
                          </option>

                          @foreach($question_bank_option as $key=>$value)
                          <option value="{{$value->id}}">{{$value->name}}</option>

                          @endforeach
                         
                        </select>
                      </div>

                      <div class="col-md-6"> 
                        <label for="role">{{ __('adminstaticword.Integrated') }} {{ __('adminstaticword.Type') }} : </label>
                        <select class="form-control js-example-basic-single search" name="integrated_type" id="integrated_type" required>
                          <option value="" selected disabled hidden> 
                           {{ __('adminstaticword.Select') }}
                          </option>
                          <option value="y">Show Only Intregrated Question</option>
                          <option value="n">Show Only with out Intregrated Question</option>
                          <option value="">All Question</option>

                         
                         
                        </select>
                      </div>

                    </div>

                    <div class="box-footer">
                      <a href="{{route('question_paper.integrated-question',$per_info->question_paper_master_id)}}">
                      <button type="button" value="reset" name="reset"  class="btn btn-warning" id="reset" ><i class="fa fa-refresh" aria-hidden="true"></i> Reset</button></a> 

                      <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion_question_paper" href="#" model-data=""><i class="fa fa-eye" aria-hidden="true"></i> {{__('adminstaticword.integrated_question')}}</a>
                    </div>
                    </form>




                    <!-- Question Table -->

                    <div class="box-body">
                      <div class="table-responsive">
                          <table id="integrated_question_ajax" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

                            <thead>
                              <tr>
                                <th>#</th>
                                <th>{{ __('adminstaticword.question') }}</th>
                                <th>{{ __('adminstaticword.question_type') }}</th>
                               
                                <th>{{ __('adminstaticword.view') }}</th>
                                <th>{{ __('adminstaticword.Add') }}</th>
                                <th>{{ __('adminstaticword.remove') }}</th>
                              </tr>
                            </thead>
                            <tbody id="question_body">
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
                              @if($top_map->question_paper_question_id == null)
                              <form  method="post" action="{{route('question_paper.integrated-question',$per_info->question_paper_master_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                              {{ csrf_field() }}

                              <input type="hidden" name="question_id" value="{{$top_map->question_id}}">

                              <button  type="submit" name="submit" value="submit" class="btn btn-warning" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-plus"></i></button>
                              </form>
                              @endif
                              </td>             


                              <td>
                              @if($top_map->question_paper_question_id) 
                              <form  method="post" action="{{route('question_paper.remove-integrated-question',$top_map->question_paper_question_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                              {{ csrf_field() }}



                              <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-fw fa-minus"></i></button>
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

                  <div class="col-md-3" >
                    <div class="box-title text-center text-danger"><b><u>Question Paper Summary</u></b></div>

                    <div class="row">
                      <div class="col-md-12">
                        <ol type="1">
                          <label for="role"><i class="fa fa-book" aria-hidden="true"></i>{{ __('adminstaticword.Total') }}:</label>
                          <li>Question : {{$total_question}} </li>
                         
                          
                        </ol>
                        <hr>
                         
                      </div>
                    </div>

                  </div>
                </div>
                <br>

              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

@endsection

@section('scripts')







<script type="text/javascript">

  /* Search Question */  
  $('.search').on('change', function() { 

    oTable.on('preXhr.dt', function( e, settings, data ){ 

      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
      data.topic_id = $('#topic_id').val();
    
      data.subject_id = $('#subject_id').val();
      data.question_difficulty_id = $('#question_difficulty_id').val();
      data.question_type_id = $('#question_type_id').val();

      data.question_bank = $('#question_bank').val();
      data.integrated_type = $('#integrated_type').val();

      
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });
  });

  /* Reload Table */
  function reloadTable()
  {
    oTable.on('preXhr.dt', function( e, settings, data ){ 

      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
      data.topic_id = $('#topic_id').val();
    
      data.subject_id = $('#subject_id').val();
      data.question_difficulty_id = $('#question_difficulty_id').val();
      data.question_type_id = $('#question_type_id').val();

      data.question_bank = $('#question_bank').val();
      data.integrated_type = $('#integrated_type').val();

      
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });
  }

  /* Ajax Table*/

  const oTable = $('#integrated_question_ajax');

  setTimeout( function() {  



    oTable.DataTable({
      processing: true,
      serverSide: true,
      bFilter: false,
      order: [[ {{ $order }}, "desc" ]],
      ajax: '{!! $dt_ajax_url !!}',
      scrollY: 450,
      scrollX: true,
      scrollCollapse: true,
      paging: true,
      columnDefs: [

      { "width": "50%", "targets": 1 },
     
      ],

     

      @php if(isset($dt_fixed_columns) && $dt_fixed_columns > 0) { @endphp
      fixedColumns:   {
              leftColumns: {{ $dt_fixed_columns }}
      },
      @php } @endphp
      ordering: {{$dt_ordering}},
      @php 
              if( isset($columnSort) && $columnSort > 0) { 
      @endphp
      columns: [
              @foreach( $columnSort as $column )
      { targets: {{ $column['targets'] }} , orderable:  {{ $column['orderable'] }} },
              @endforeach
    ],
      @php 
        }
      @endphp 

     
    });

  }, 1000);

  /* Add Question */
  $('#question_body').on('click','.add_question',function(e){
    e.preventDefault();

   
    var urlLike = "{{route('question_paper.integrated-question',$per_info->question_paper_master_id)}}";
    var ths = $(this);
    var from_obj = ths.closest('form');
    //console.log(from_obj.serialize());
    


    
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': from_obj.find('#token').val()
      },
      type:"POST",
      url: urlLike,
      data: from_obj.serialize(),

      dataType:'JSON',
      success:function(data){

        reloadTable();


        if($.isEmptyObject(data.error)){   
         
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
    
  });

  /* Remove Question */
  $('#question_body').on('click','.remove_question',function(e){
    e.preventDefault();

    var ths = $(this);
    var from_obj = ths.closest('form');

    var question_paper_question_id = from_obj.find('#question_paper_question_id').val();
   
    var urlLike = "{{route('question_paper.removeQuestionPaperQuestion','@@@@@')}}";
    urlLike =  urlLike.replace('@@@@@',question_paper_question_id);


 
    
    
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': from_obj.find('#token').val()
      },
      type:"POST",
      url: urlLike,
      data: from_obj.serialize(),

      dataType:'JSON',
      success:function(data){

        reloadTable();


        if($.isEmptyObject(data.error)){   
         
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
    
    
  });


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


  $('.view_qustion_question_paper').on('click',function(){

    $('.modal-content').html('');
    var urlLike = "{{route('ajax.viewIntegratedQuestionPaper')}}";
    var question_id = $(this).attr('model-data');
    var question_paper_master_id = {{$per_info->question_paper_master_id}};

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,


      data: {question_paper_master_id : question_paper_master_id },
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



