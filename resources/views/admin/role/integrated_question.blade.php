@extends("admin/layouts.master")
@section('title','Question')
@section("body")


@section('stylesheets')

<style type="text/css">
.more-12{
  display: none;
}

</style>

@endsection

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
  @include('admin.message')
  <div class="row">
    <div class="col-xs-12">

      <div class="box box-solid">

        <div class="box-body">

          <div class="sv-tab-panel">
            <div class="box box-primary collapsed-box">
              <div class="box-header ">
                <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                </div>
              </div>
                <!-- /.box-header -->
              <div class="box-body">

                <div class="row">

                  <div class="col-md-6"> 
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: </label>
                    <select class="form-control js-example-basic-single" name="course_id" id="course_id" required>
                      <option value="" selected > 
                       {{ __('adminstaticword.Select') }}
                      </option>

                      @foreach($course_list as $key=>$value)
                      <option value="{{$value->id}}">{{$value->title}}</option>

                      @endforeach
                     
                    </select>
                  </div>
                 
                  <div class="col-md-6"> 
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.subject') }}: </label>
                    <select class="form-control js-example-basic-single" name="subject_id" id="subject_id" required>
                      <option value="" selected > 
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
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.module') }}: </label>
                    <select class="form-control js-example-basic-single" name="module_id" id="module_id" required>
                      <option value="" selected > 
                       {{ __('adminstaticword.Select') }}
                      </option>

                      @foreach($module_option as $key=>$value)
                      <option value="{{$value->id}}">{{$value->name}}</option>

                      @endforeach
                     
                    </select>
                  </div> 

                  <div class="col-md-6"> 
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.chapter') }}: </label>
                    <select class="form-control js-example-basic-single" name="chapter_id" id="chapter_id" required>
                      <option value="" selected disabled hidden> 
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
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.topic') }}: </label>
                    <select class="form-control js-example-basic-single" name="topic_id" id="topic_id" required>
                      <option value="" selected disabled hidden> 
                       {{ __('adminstaticword.Select') }}
                      </option>

                      @foreach($topic_option as $key=>$value)
                      <option value="{{$value->id}}">{{$value->name}}</option>

                      @endforeach
                     
                    </select>
                  </div> 

                  <div class="col-md-6"> 
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_type') }}: </label>
                    <select class="form-control js-example-basic-single" name="question_type_id" id="question_type_id" required>
                      <option value="" selected disabled hidden> 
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
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.difficulty') }}: </label>
                    <select class="form-control js-example-basic-single" name="question_difficulty_id" id="question_difficulty_id" required>
                      <option value="" selected disabled hidden> 
                       {{ __('adminstaticword.Select') }}
                      </option>

                      @foreach($question_difficulty_option as $key=>$value)
                      <option value="{{$value->id}}">{{$value->name}}</option>

                      @endforeach
                     
                    </select>
                  </div>

                  <div class="col-md-6"> 
                    <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Integrated') }}: </label>
                    <select class="form-control js-example-basic-single" name="is_integrated" id="is_integrated" required>
                      <option value="No">No</option>
                      <option value="Yes">Yes</option>
                     
                    </select>
                  </div>


                </div>

                <div class="box-footer">
                  <div class="pull-right">
                    <button name="search" value="search" type="button" class="btn btn-primary" id="search" ><i class="fa fa-search" aria-hidden="true"></i> {{ __('adminstaticword.Search') }}</button>

                    &nbsp;

                    <a href="{{route('library.integrated-question',$library_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                  </div>
                </div>

              </div>
            </div>
          </div>  
           
          <div class="table-responsive">

            <form  method="post" action="{{route('library.bulkAddRemove',$library_id)}}" data-parsley-validate class="form-horizontal form-label-left">
            {{ csrf_field() }}

              <table id="combination_table" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

                <thead>
                  <tr>
                    <th>#</th>
                    <th >{{ __('adminstaticword.question') }}</th>
                    <th >{{ __('adminstaticword.View') }}</th>
                
                    <th>{{ __('adminstaticword.Bulk') }} &nbsp;{{ __('adminstaticword.Action') }}<br><input type="checkbox" class="globalCheckbox"></th>

                  </tr>
                </thead>

                <tbody id="tbody">
              
                        
                </tbody>
              </table>
            </form>

          </div>

        </div>
      
        <!-- /.box-body -->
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

<script>


  $('#myModalJ').on('submit','#move_library',function(e){
    e.preventDefault();
   
    var urlLike = "{{route('question.move','@@@')}}";
    var question_id = $('#question_id').val();
    urlLike = urlLike.replace('@@@',question_id);

    

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"POST",
      url: urlLike,
      data: $(this).serialize(),
      success:function(data){ 

        if($.isEmptyObject(data.error)){
            Swal.fire({title: 'Success!',text: "This Question  successfully move to Library.",icon: 'success',confirmButtonText: 'Ok'});
          }else{

            Swal.fire({title: 'Error!',text: data.error,icon: 'Error',confirmButtonText: 'Ok'});

          }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });



  $('#search').on('click', function() { 
   
    oTable.on('preXhr.dt', function( e, settings, data ){

      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
      data.topic_id = $('#topic_id').val();
    
      data.subject_id = $('#subject_id').val();
      data.question_difficulty_id = $('#question_difficulty_id').val();
      data.question_type_id = $('#question_type_id').val();
      data.course_id = $('#course_id').val();
      data.is_integrated =$('#is_integrated').val();
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      
    });
  });

  const oTable = $('#combination_table');
  const examTypeButton = '{!! $create_assignment_btn !!}';
  const examTypeButton_new = '{!! $create_assignment_btn_new !!}'; 


  setTimeout( function() {

    oTable.DataTable({
      processing: true,
      serverSide: true,
      bFilter: false,
      order: [[ {{ $order }}, "desc" ]],
      ajax: '{!! $dt_ajax_url !!}',
      language: {
        emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Question created Yet !</p><center>"+examTypeButton_new+"</center>"
      },
      scrollY: 600,
      scrollX: true,
      scrollCollapse: true,
      paging: true,
      
      aoColumns: [
        { "sWidth": "10%","orderable": false}, // 1st column width 
        { "sWidth": "60%" }, // 2nd column width 
        { "sWidth": "10%", "orderable": false }, // 3rd column width and so on 
        { "sWidth": "20%", "orderable": false }
      ],

      fnDrawCallback: function (oSettings) {

       MathJax.Hub.Typeset();

        if($("#combination_table").find('.dataTables_empty').length==0 && $("#combination_table_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
          $("#combination_table_length").parent().next('.col-sm-6').html(examTypeButton);
        }
      },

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

$('#combination_table').on('click','.intrgrate_question',function(){
  var question_id = $(this).attr('data-mole');

  oTable.DataTable().ajax.reload(function(){ 

  });
})

$('#tbody').on('click','.view_qustion',function(){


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
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

$('#tbody').on('click','.move',function(){


  $('.modal-content').html('');
  var urlLike = "{{route('question.move','@@@')}}";
  var question_id = $(this).attr('model-data');
  urlLike = urlLike.replace('@@@',question_id);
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
      $('#example2').DataTable();
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


$('#combination_table').on('click','.myBtn',function(){
  var ths = $(this);
  var dots = ths.closest('tr').find('.dots');
  var moreText = ths.closest('tr').find('.more-12');
  var dots_val = dots.css('display');
  //console.log(dots_val); 
  if (dots.css('display') === "inline") {
    dots.css('display',"none");
    ths.text("Read less");
    moreText.css('display',"inline");
    //moreText.style.display = "none";
  } else {
    //dots.css('display') = "none";
    dots.css('display',"inline");
    ths.text("Read more");
    moreText.css('display',"none");
    //moreText.style.display = "inline";
  }
});

</script>

@endsection  



  

