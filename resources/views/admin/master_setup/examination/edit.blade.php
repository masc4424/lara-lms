@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Examination') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('master_setup.index')}}">{{  __('adminstaticword.master_setup') }}</a></li>
    <li class="active">{{ __('adminstaticword.ExaminationName') }}</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <div class="row">
              <div class="col-md-10">
                <h3 class="box-title">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.details') }}</h3>
              </div>
              <div class="col-md-2">
                  <div><a href="{{Route('master_setup.index')}}" data-toggle="tooltip" data-original-title="Go back" class="btn-floating"><button class="btn btn-xs btn-primary abc"> <i class="fa fa-angle-double-left" aria-hidden="true"></i> {{ __('adminstaticword.Back') }}</button></a></div>
              </div>
            </div>
          </div>
        <!-- /.box-header -->
        <!-- form start -->
        <div class="box-body">
          <div class="form-group">
            <form id="demo-form" method="post" action="{{route('exam_name.edit',$examination_info->examination_name_id)}}"data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}
                <div class="row">
                  <div class="col-md-6 {{($errors->first('name'))?'has-error':''}}">
                    <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="name" name="name" value="{{old('name') ? old('name') :  $examination_info->name}}" class="form-control" autocomplete="off">
                    <span class="help-block">{{$errors->first('name')}}</span>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Detail') }}:</label>
                    <textarea rows="1" name="detail" class="form-control" placeholder="Enter Your Detail">{{$examination_info->description}}</textarea>
                  </div>

                  
                </div>
            
                <br>  

                <div class="row">
                  <div class="col-md-3">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                      <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                      <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="on" {{ $examination_info->is_active == 'y' ? 'checked' : '' }}>
                      <label class="tgl-btn" for="status"></label>
                    </div>
                  </div>
                </div>
                <br>

                <div class="box-footer pl-0">
                  <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" >{{ __('adminstaticword.Update') }}</button>&nbsp;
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
