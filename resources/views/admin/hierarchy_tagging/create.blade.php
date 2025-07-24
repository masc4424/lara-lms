@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.Add').' '. __('adminstaticword.HierarchyTagging') )


<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.HierarchyTagging') }}
        <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</small> 
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

      <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('question-master.subject.index')}}">{{ __('adminstaticword.Back') }} </a></li>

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
    <div class="col-md-12">
      <div class="box box-solid">
      
        <div class="box-body">
          <form action="{{ route('hierarchy_tagging.create') }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row">
             
              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                <select class="form-control js-example-basic-single search" name="course_id" id="course_id">
                  <option value="" selected > 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($course_option as $key=>$value)
                  <option value="{{$value->id}}">{{$value->title}}</option>

                  @endforeach
                 
                </select>
              </div>

              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.subject') }}: <sup class="redstar">*</sup></label>
                <select class="form-control js-example-basic-single search" name="subject_id" id="subject_id">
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
                <select class="form-control js-example-basic-single search" name="module_id" id="module_id" >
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
                <select class="form-control js-example-basic-single search" name="chapter_id" id="chapter_id" >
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
                <select class="form-control js-example-basic-single" name="topic_id" id="topic_id" >
                  <option value="" selected> 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($topic_option as $key=>$value)
                  <option value="{{$value->id}}">{{$value->name}}</option>

                  @endforeach
                 
                </select>
              </div>
            </div>
            <br>


            <div class="box-footer">
              <div class="pull-right">
                <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" ><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Save') }}</button>

                &nbsp;

                <a href="{{route('hierarchy_tagging.create')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
              </div>
            </div>
          </form>  
          
        </div>
        <!-- /.panel body -->

        <br>

        <div class="box-body">
        
          <div class="table-responsive">
            <table id="hierarchy_tagging" class="table table-bordered table-striped table-responsive display nowrap" width="100%">

              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Course') }}</th>
                  <th>{{ __('adminstaticword.subject') }}</th>
                  <th>{{ __('adminstaticword.module') }}</th>
                  <th>{{ __('adminstaticword.chapter') }}</th>
                  <th>{{ __('adminstaticword.topic') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
   
                </tr>
              </thead>

              <tbody>
            
                      
              </tbody>
            </table>
          </div>
        </div>  

      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

@endsection


@section('scripts')

 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

 



<script>


  $('.search').on('change', function() { 
    // const submitButton = document.getElementById('advanced_search');
    //       submitButton.setAttribute('data-kt-indicator', 'on');
    //       submitButton.disabled = true;

    oTable.on('preXhr.dt', function( e, settings, data ){ 

      data.course_id = $('#course_id').val();
      data.subject_id = $('#subject_id').val();
      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
    
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });
  });


  /*Call Ajax Table*/

    function reloadTableAfterSubmit(){ 
    
    oTable.on('preXhr.dt', function( e, settings, data ){ 

      data.course_id = $('#course_id').val();
      data.subject_id = $('#subject_id').val();
      data.module_id = $('#module_id').val();
      data.chapter_id = $('#chapter_id').val();
    
     
    });

    oTable.DataTable().ajax.reload(function(){ 
      // submitButton.setAttribute('data-kt-indicator', 'off');
      //       submitButton.disabled = false;
    });


  }





  const oTable = $('#hierarchy_tagging');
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



  /*Save Data*/
  $('#createquestionfrom').on('submit',function(e){
  e.preventDefault();
 
  var urlLike = "{{route('hierarchy_tagging.create')}}";


  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"POST",
    url: urlLike,
    data: $(this).serialize(),
    success:function(data){
    $('#topic_id').val("").change();

    reloadTableAfterSubmit();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }

  });
});   





(function($) {
  "use strict";

  

})(jQuery);
</script>

@endsection
