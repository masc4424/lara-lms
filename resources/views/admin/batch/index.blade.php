@extends('admin/layouts.master')
@section('title', 'Batch - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Batches') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Batches') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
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
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Batches') }}</h3>
          <!-- <a class="btn btn-info btn-sm" href="{{url('batch/create')}}">
            <i class="glyphicon glyphicon">+</i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Batch') }}
          </a> -->
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="form-group input-group">
            <input class="form-control master-search" type="text" data-id="#batch" placeholder="Search Batch">
            <span class="input-group-btn">
              <button type="button" class="btn btn-primary batch_search_btn"><i class="fa fa-search"></i></button>
            </span>
          </div>
          <div class="table-responsive">
            <table id="batch" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Image') }}</th>
                  <th>{{ __('adminstaticword.Title') }}</th>
                  <th>{{ __('adminstaticword.Slug') }}</th>
                  <th>{{ __('adminstaticword.Featured') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                <?php $i=0;?>
                @foreach($course as $cat)
                  <?php $i++;?>
                  <tr>
                    <td><?php echo $i;?></td>
                    <td>
                      @if($cat['preview_image'] !== NULL && $cat['preview_image'] !== '')
                          <img src="images/batch/<?php echo $cat['preview_image'];  ?>" class="img-responsive" >
                      @else
                          <img src="{{ Avatar::create($cat->title)->toBase64() }}" class="img-responsive" >
                      @endif
                    </td>
                    <td>{{$cat->title}}</td>
                    <td>{{$cat->slug}}</td>
                    <td>
                      @if($cat->featured ==1)
                      {{ __('adminstaticword.Yes') }}
                      @else
                      {{ __('adminstaticword.No') }}
                      @endif
                    </td>
                    <td>
                        @if($cat->status ==1)
                          <span class="label label-success">{{ __('adminstaticword.Active') }}</span>
                        @else
                          <span class="label label-danger">{{ __('adminstaticword.Deactive') }}</span>
                        @endif
                    </td>
                    <td class="action-column">
                      <a class="btn btn-primary" href="{{ route('batch.edit',$cat->id) }}"><i class="glyphicon glyphicon-pencil"></i></a>
                      <form method="post" action="{{url('batch/'.$cat->id)}}
                        "data-parsley-validate class="form-horizontal form-label-left">
                        {{ csrf_field() }}
                        {{ method_field('DELETE') }}
                        <button onclick="return confirm('Are you sure you want to delete?')"  type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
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
@section('script')
<script>
var tableId = '#batch';
const oTable = $(tableId);
const createBtn = '{!! $create_btn !!}';
var oTableInit;
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable();
  });
})(jQuery);

function initDataTable()
{
  oTableInit =  oTable.DataTable({
    paging      : true,
    lengthChange: true,
    searching   : true,
    ordering    : true,
    info        : true,
    autoWidth   : true,
    columnDefs: [
      { targets: [6] , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      if($(tableId+"_filter .create-btn").length == 0) {
        $(tableId+"_filter").append(createBtn);
      }
    }
  });
}
$(".master-search").on("keyup search input paste cut", function() {
  oTableInit.search($(this).val()).draw();
});
</script>
@endsection
  