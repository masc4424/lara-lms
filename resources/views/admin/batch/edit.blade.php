@extends('admin.layouts.master')
@section('title', 'Batch Update - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Batch') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('batch.index')}}">{{ __('adminstaticword.Batch') }}</a></li>
    <li class="active">{{ __('adminstaticword.Edit') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <div class="box box-primary">
      <!-- general form elements -->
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
        <br>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="form-group">
            <form action="{{route('batch.update',$cor->id)}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }}  
              <div class="row">
                <div class="col-md-4"> 
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Title') }}: <span class="redstar">*</span></label>
                    <input type="text" class="form-control" name="title" id="exampleInputTitle" value="{{ $cor->title }}">
                  </div>
                </div>
                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Group') }}: <span class="redstar">*</span></label>
                    <select name="academic_group_id" id="academic_group_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                      @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" @if($cor->academic_group_id == $group->academic_group_id) selected="selected" @endif>{{$group->name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-4 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Level') }}: <span class="redstar">*</span></label>
                    <select name="academic_struct_id" id="academic_struct_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.SelectanOption') }}</option>
                      @foreach($academic_structure as $struct)
                        <option value="{{$struct->academic_struct_id}}" @if($cor->academic_struct_id == $struct->academic_struct_id) selected="selected" @endif>{{$struct->struct_name}}</option>
                      @endforeach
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
                          <input type="text" class="form-control mt-0 datepicker pull-right" name="start_date" value="{{date('m/d/Y',strtotime($cor->start_datetime))}}" placeholder="{{ __('adminstaticword.From') }} {{ __('adminstaticword.Date') }}" required>
                        </div>
                      </div>
                      <div class="col-md-6 col-xs-6">
                        <div class="input-group">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                          <input type="text" class="form-control mt-0 datepicker pull-right" name="end_date" value="{{date('m/d/Y',strtotime($cor->end_datetime))}}" placeholder="{{ __('adminstaticword.To') }} {{ __('adminstaticword.Date') }}" required>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.TermType') }}: <span class="redstar">*</span></label>
                    <select class="form-control js-example-basic-single" name="term_type_id" size="5" row="5" placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.TermType') }}">
                      @foreach ($term_types as $term_type)
                        @if($term_type->is_active == 'y')
                        <option value="{{ $term_type->term_type_id }}" {{($term_type->term_type_id == $cor->term_type_id) ? "selected": ""}}>{{ $term_type->name }}
                        </option>
                        @endif
                      @endforeach
                    </select>
                  </div>
                </div>
                
              </div>
          
              <div class="row">
                <div class="col-md-12">
                  <label for="exampleInputDetails">{{ __('adminstaticword.Description') }}: <span class="redstar">*</span></label>
                  <textarea id="detail" name="detail" rows="3" class="form-control">{!! $cor->detail !!}</textarea>
                </div>
              </div>
              <br>

              <div class="row">
                <div class="col-md-4">
                  <label>{{ __('adminstaticword.PreviewImage') }}:</label> 
                  <br> 
                  <input type="file" name="image" id="image" class="inputfile inputfile-1"  />
                  <label for="image"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="7" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg> <span>{{ __('adminstaticword.Chooseafile') }}&hellip;</span>
                  </label>
                  <br>
                  @if($cor['preview_image'] !== NULL && $cor['preview_image'] !== '')
                      <img src="{{ url('/images/batch/'.$cor->preview_image) }}" height="70px;" width="70px;"/>
                  @else
                      <img src="{{ Avatar::create($cor->title)->toBase64() }}" alt="course" class="img-fluid">
                  @endif
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                      <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                      <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1"  {{ $cor->status==1 ? 'checked' : '' }}>
                      <label class="tgl-btn" for="status"></label>
                    </div>
                  </div>
                </div>
              </div>
              <br>

              <div class="box-footer pl-0">
                <button type="submit" class="btn btn-primary btn-question-action">{{ __('adminstaticword.Save') }}</button>
              </div>
         
            </form>
          </div>
        </div>
        <!-- /.box -->
      </div>
    </div>
    <!--/.col (right) -->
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
      $('#f').val(+ $(this).prop('checked'))
    })
  })

  $(function() {
    $('#cb3').change(function() {
      $('#test').val(+ $(this).prop('checked'))
    })
  })

  $(function(){

      $('#murl').change(function(){
        if($('#murl').val()=='yes')
        {
            $('#doab').show();
        }
        else
        {
            $('#doab').hide();
        }
      });

  });

  $(function(){

      $('#murll').change(function(){
        if($('#murll').val()=='yes')
        {
            $('#doabb').show();
        }
        else
        {
            $('#doab').hide();
        }
      });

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

})(jQuery);

</script>
  
@endsection
