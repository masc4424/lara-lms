@extends('admin/layouts.master')
@section('title', 'My Courses')
@section('body')

@include('admin.message')

<section class="content-header">
  <h1>
		{{ __('adminstaticword.Course') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Course') }}</li>
  </ol>
</section>

<section class="content myexam-main-block" id="myexam-block">
	<div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{ __('adminstaticword.Course') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
					<div class="form-group input-group">
						<input class="form-control master_search" type="text" data-id="#academic_group" placeholder="{{ __('adminstaticword.SearchHere') }}...">
						<span class="input-group-btn">
							<button type="button" class="btn btn-primary academic_group_search_btn"><i class="fa fa-search"></i></button>
						</span>
					</div>
					<div class="row">
						@foreach($course as $cat)
						<div class="col-sm-4">
							<div class="card">	
								<div class="card-body">
									<p class="pull-left">
										@if($cat['preview_image'] !== NULL && $cat['preview_image'] !== '')
											<img src="images/course/<?php echo $cat['preview_image'];  ?>" class="img-responsive" >
										@else
											<img src="{{ Avatar::create($cat->title)->toBase64() }}" class="img-responsive" >
										@endif
									</p>
									<div class="card-text pull-right">
										<strong>{{$cat->title}}</strong>
										<div><a href="{{Route('mycourse.show',$cat->id)}}" class="btn btn-primary btn-question-action" title="View Course"><i class="fa fa-search"></i> View Course</a></div>
									</div>
									<div class="clearfix"></div>
								</div>
							</div>
						</div>
						@endforeach
					</div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
</section>
@endsection