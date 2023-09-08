@extends('admin/layouts.master')
@section('title', 'Create Batch - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.create') }} {{ __('adminstaticword.Batch') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('batch.index')}}">{{ __('adminstaticword.Batch') }}</a></li>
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
                <div><a href="{{url('batch')}}" data-toggle="tooltip" data-original-title="Go back" class="btn-floating"><button class="btn btn-xs btn-primary abc"> <i class="fa fa-angle-double-left" aria-hidden="true"></i> {{ __('adminstaticword.Back') }}</button></a></div>
            </div>
          </div>
        </div>
         
        <div class="box-body">
          <div class="form-group">
            <form action="{{route('batch.store')}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }} 
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="exampleInputTit1e">{{ __('adminstaticword.Title') }}: <span class="redstar">*</span></label>
                      <input type="title" class="form-control" name="title" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" value="" required>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="form-group">
                      <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Group') }}: <span class="redstar">*</span></label>
                      <select name="academic_group_id" id="academic_group_id" class="form-control js-example-basic-single" required>
                        <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                        @foreach($academic_structure_group as $group)
                          <option value="{{$group->academic_group_id}}">{{$group->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="form-group">
                      <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Level') }}: <span class="redstar">*</span></label>
                      <select name="academic_struct_id" id="academic_struct_id" class="form-control js-example-basic-single" required>
                        <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputTit1e">{{ __('adminstaticword.Duration') }} (MM/DD/YYYY): <span class="redstar">*</span></label>
                      <div class="row">
                        <div class="col-md-6 col-xs-6">
                          <div class="input-group">
                            <div class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </div>
                            <input type="text" class="form-control mt-0 datepicker pull-right" name="start_date" placeholder="{{ __('adminstaticword.From') }} {{ __('adminstaticword.Date') }}" required>
                          </div>
                        </div>
                        <div class="col-md-6 col-xs-6">
                          <div class="input-group">
                            <div class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </div>
                            <input type="text" class="form-control mt-0 datepicker pull-right" name="end_date" placeholder="{{ __('adminstaticword.To') }} {{ __('adminstaticword.Date') }}" required>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>{{ __('adminstaticword.TermType') }}: <span class="redstar">*</span></label>
                      <select class="form-control js-example-basic-single" name="term_type_id" style="width: 100%;" required>
                        <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                        @foreach ($term_types as $term_type)
                        <option value="{{ $term_type->term_type_id }}">{{ $term_type->name }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="exampleInputTit1e">{{ __('adminstaticword.Description') }}: <span class="redstar">*</span></label>
                      <textarea id="detail" name="detail" rows="5"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}" ></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <label>{{ __('adminstaticword.PreviewImage') }}:</label> - <p class="inline info">size: 250x150</p>
                    <div class="form-group">
                      <input type="file" name="preview_image" id="image" class="inputfile inputfile-1"  />
                      <label for="image"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg> <span>{{ __('adminstaticword.Chooseafile') }}&hellip;</span></label>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                        <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                        <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1" checked>
                        <label class="tgl-btn" for="status"></label>
                      </div>
                    </div>
                  </div>
                </div>
              <div class="box-footer pl-0">
                <button type="submit" class="btn btn-primary btn-question-action">{{ __('adminstaticword.Submit') }}</button>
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

  $(function() {
    $('#cb1').change(function() {
      $('#j').val(+ $(this).prop('checked'))
    })
  })

  $(function() {
    $('#cb3').change(function() {
      $('#test').val(+ $(this).prop('checked'))
    })
  })

  $('#cb111').on('change',function(){

    if($('#cb111').is(':checked')){
      $('#pricebox').show('fast');

      $('#priceMain').prop('required','required');

    }else{
      $('#pricebox').hide('fast');

      $('#priceMain').removeAttr('required');
    }

  });

  $('#preview').on('change',function(){

    if($('#preview').is(':checked')){
      $('#document1').show('fast');
      $('#document2').hide('fast');
    }else{
      $('#document2').show('fast');
      $('#document1').hide('fast');
    }

  });

  $("#cb3").on('change', function() {
    if ($(this).is(':checked')) {
      $(this).attr('value', '1');
    }
    else {
      $(this).attr('value', '0');
    }});

  $(function(){

      $('#ms').change(function(){
        if($('#ms').val()=='yes')
        {
            $('#doabox').show();
        }
        else
        {
            $('#doabox').hide();
        }
      });

  });

  $(function(){

      $('#ms').change(function(){
        if($('#ms').val()=='yes')
        {
            $('#doaboxx').show();
        }
        else
        {
            $('#doaboxx').hide();
        }
      });

  });

  $(function(){

      $('#msd').change(function(){
        if($('#msd').val()=='yes')
        {
            $('#doa').show();
        }
        else
        {
            $('#doa').hide();
        }
      });

  });

  $(function() {
    var urlLike = '{{ url('admin/dropdown') }}';
    $('#category_id').change(function() {
      var up = $('#upload_id').empty();
      var cat_id = $(this).val();    
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
            console.log(data);
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });

  $(function() {
    var urlLike = '{{ url('admin/gcat') }}';
    $('#upload_id').change(function() {
      var up = $('#grand').empty();
      var cat_id = $(this).val();    
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
            console.log(data);
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });
})(jQuery);
</script>
  
@endsection
