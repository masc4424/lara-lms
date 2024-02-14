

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
            <h3 class="box-title"> {{ __('adminstaticword.generate') }} {{ __('adminstaticword.question_paper') }} </h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">


                  <div class="box box-primary" >
                    <div class="box-body">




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

                   


                      <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion_question_paper" href="#" model-data=""><i class="fa fa-search" aria-hidden="true"></i> {{__('adminstaticword.Search')}}</a>
                    </div>


                      <div class="table-responsive">
                        <table id="examTable_e" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                          <thead>
                          <tr>
                            <th><input type="checkbox" name=""></th>
                            <th>{{ __('adminstaticword.Question') }}</th>
                            <th>{{ __('adminstaticword.Type') }}</th>
                            <th>{{ __('adminstaticword.Subject') }} </th>
                            <th>{{ __('adminstaticword.Topic') }}</th>
                            <th>{{ __('adminstaticword.difficulty') }}</th>
                            <th>{{ __('adminstaticword.Marks') }}</th>
                            
                          </tr>
                          </thead>
                          <tbody>       
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <!-- /.box-body -->
                  </div>


              

                <!-- over view group wise question -->
                @foreach($paper_structure_details as $key_psd=>$value_psd)
                <div class="box box-primary collapsed-box">
                  <div class="box-header with-border">
                    <h3 class="box-title">{{$value_psd->group_name}}</h3>

                    <div class="box-tools pull-right">
                      <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
                      </button>
                     
                    </div>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                    
                    <div class="table-responsive">
                        <table id="" class="table table-bordered table-striped table-responsive display nowrap">

                          <thead>
                            <tr>
                              <th>#</th>
                              <th>{{ __('adminstaticword.question') }}</th>
                              <th>{{ __('adminstaticword.Weightage') }}</th>
                              @if($value_psd->have_negative_marks=='on')
                              <th>{{ __('adminstaticword.Negative_marks_p') }}</th>
                              @endif
                              @if($value_psd->have_partial_marks=='on')
                              <th>{{ __('adminstaticword.Partial_marks_p') }}</th>
                              @endif
                              <th>{{ __('adminstaticword.Action') }}</th>
                            </tr>
                          </thead>

                          <tbody>
                            <?php $i=0;?>
                            @foreach($group_question[$value_psd->paper_structure_details_id] as $top_map)

                            <tr>
                            <?php $i++;?>
                            <td><?php echo $i;?></td>
                            <td>{!! strip_tags($top_map->question_txt) !!}</td>

                            <td>{{$top_map->weightage}}</td>
                            @if($value_psd->have_negative_marks=='on')
                            <td>{{$top_map->negative_marks}}</td>
                            @endif
                            @if($value_psd->have_partial_marks=='on')
                            <td>{{$top_map->partial_marks}}</td>
                            @endif

                            
                            <td>

                           
                            <form  method="post" action="{{route('question_paper.removeQuestionPaperQuestion',$top_map->question_paper_question_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                            {{ csrf_field() }}

                            <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                            </form>
                            </td> 

                            </tr>
                                   
                            @endforeach
                                  
                          </tbody>
                        </table>
                    </div>
                  </div>
                </div>

                @endforeach

            
                <!-- end over view !-->

              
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




  /* Ajax Table*/

  const oTable = $('#examTable_e');

  setTimeout( function() {


  if ($.fn.DataTable.isDataTable('#examTable_e')) {
    $('#examTable_e').DataTable().clear().destroy();
  }
  var examTable = $('#examTable_e');
  var params = $("#examTable_e").serialize();
  examTable.removeAttr('width').DataTable({
    scrollX:        true,
    paging      : true,
    searching   : true,
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax : '{!! $dt_ajax_url !!}',
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Data Found !</p><center> Create </center>"
    },
    columnDefs: [
      {
        render: function (data, type, full, meta) {
          return "<div class='text-wrap'>" + data + "</div>";
        },
        targets: 0
      }
    ],
    columns: [
      { "width": "25%", "orderData": 1 },
      { "width": "10%", "orderData": 2 },
      { "width": "10%", "orderData": 3 },
      { "width": "20%", "orderData": 4 },
      { "width": "10%" },
      { "width": "10%" },
      { "width": "15%" },
    ],
    fnDrawCallback: function (oSettings) {
      if($("#examTable_e").find('.dataTables_empty').length==0 && $("#examTable_e_filter").find('.create-btn').length==0) {
        $("#examTable_e_filter").append(Create);
      }
    }
  });  
   
  }, 1000);






  (function($) {
    "use strict";

    $(function() {


    $('.dt-buttons').hide();

    });

  })(jQuery);

  
</script>

@endsection 



