@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')

@php
$_have_same_weightage = $paper_structure_details ? $paper_structure_details->have_same_weightage : 'off';
$_weightage = $paper_structure_details ? $paper_structure_details->weightage : null;

$_have_negative_marks = $paper_structure_details ? $paper_structure_details->have_negative_marks : 'off';
$_negative_marks = $paper_structure_details ? $paper_structure_details->negative_marks : null;

$_have_partial_marks = $paper_structure_details ? $paper_structure_details->have_partial_marks : 'off';
$_partial_marks = $paper_structure_details ? $paper_structure_details->partial_marks : null;

@endphp



<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> {{ __('adminstaticword.generate') }} {{ __('adminstaticword.question_paper') }} </h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">

              
                <form id="subject_create" method="post" action="{{ route('question_paper.generate-question-paper',$per_info->question_paper_master_id) }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}
                <div class="row">
                  <div class="col-md-12">
                  
                    <!-- Question Table -->

                    <div class="box-body">
                      <div class="table-responsive">
                          <table id="" class="table table-bordered table-striped table-responsive display nowrap">

                            <thead>
                              <tr>
                                <th>#</th>
                                <th>{{ __('adminstaticword.question') }}</th>
                                <th>{{ __('adminstaticword.Weightage') }}</th>

                                @if($_have_negative_marks=='on')
                                <th>{{ __('adminstaticword.Negative_marks_p') }}</th>
                                @endif
                                @if($_have_partial_marks=='on')
                                <th>{{ __('adminstaticword.Partial_marks_p') }}</th>
                                @endif

                                <th>{{ __('adminstaticword.view') }}</th>
                                
                              </tr>
                            </thead>

                          
                            <tbody>
                              <?php $i=0;?>
                              @foreach($question_info as $top_map)

                              <tr>
                              <?php $i++;?>
                              <td><?php echo $i;?></td>
                              <td>
                                {!! strip_tags($top_map->question_txt) !!}
                                <input type="hidden" name="question_id[]" value="{{$top_map->question_id}}">

                              </td>
                              <td><input value="{{$top_map->weightage ? $top_map->weightage : $_weightage}}" required="required" name="weightage[]" type="text" class="form-control clear_txt" placeholder=""/></td> 

                              @if($_have_negative_marks=='on')

                              <td><input value="{{$top_map->negative_marks ? $top_map->negative_marks : $_negative_marks}}"  name="negative_marks[]" type="text" class="form-control clear_txt" placeholder=""/></td>
                              @endif

                              @if($_have_partial_marks=='on')
                              <td><input value="{{$top_map->partial_marks ? $top_map->partial_marks : $_partial_marks }}"  name="partial_marks[]" type="text" class="form-control clear_txt" placeholder=""/></td>
                              @endif

                              <td>
                              <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="{{$top_map->question_id}}">
                              <i class="fa fa-fw fa-eye"></i></a>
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


                <div class="box-footer">

                  <div class="btn pull-right">
                    <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.generate') }}</button>&nbsp;

                    <a href="{{route('question_paper')}}" class="btn btn-danger">{{ __('adminstaticword.cancel') }}</a>
                  </div>

                </div>

                </form>

              
            </div>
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


  $('.view_qustion_question_paper').on('click',function(){

    $('.modal-content').html('');
    var urlLike = "{{route('ajax.viewIntegratedQuestionPaper')}}";
    var question_id = $(this).attr('model-data');
    //console.log(question_id);

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,


      data: {question_paper_master_id : 41 },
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



