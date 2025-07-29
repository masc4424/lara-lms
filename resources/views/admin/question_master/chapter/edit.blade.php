@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')


<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.chapter') }}
        <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Update') }} </small> 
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
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-solid">
        <div class="panel panel-sum">
       
        <!-- /.box-header -->
        <!-- form start -->
        <div class="box-body">
          <div class="form-group">
            <form id="demo-form" method="post" action="{{route('question-master.chapter.edit',$chapter_info->chapter_id)}}"data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}


                <div class="row">
                  <div class="col-md-6 {{($errors->first('name'))?'has-error':''}}">
                    <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="name" name="name" value="{{old('name') ? old('name') :  $chapter_info->name}}" class="form-control" autocomplete="off" required>
                    <span class="help-block">{{$errors->first('name')}}</span>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Detail') }}:</label>
                    <textarea rows="1" name="detail" class="form-control" placeholder="Enter Your Detail">{{$chapter_info->description}}</textarea>
                  </div>

                  
                </div>
            
                <br>  


                <div class="row">
                  <div class="col-md-6">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Status') }}:</label>
                    <li class="tg-list-item">              
                      <input class="tgl tgl-skewed" id="status" type="checkbox" name="status" {{ $chapter_info->status == 'on' ? 'checked' : '' }} >
                      <label class="tgl-btn" data-tg-off="Disable" data-tg-on="Enable" for="status"></label>
                    </li>
                    <input type="hidden"  name="free" value="0" for="status" id="status">
                  </div>
                </div>
                <br>



                <div class="box-footer">

                  <div class="pull-right">
                    <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" ><i class="fa fa-pencil" aria-hidden="true"></i> {{ __('adminstaticword.Update') }}</button>&nbsp;

                    <a href="{{route('question-master.chapter.edit',$chapter_info->chapter_id)}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                  </div>

                </div>
              </div>
            </form>
          </div>
      
        </div>
        <!-- /.box -->
      </div>
      <!-- /.box -->
    </div>
    <!--/.col (right) -->
  </div>
  <!-- /.row -->
</section> 

@endsection
