@extends('admin/layouts.master')
@section('title', __('adminstaticword.master_setup').' - Admin')
@section('body')

<style>
.dataTables_filter label {
   display: none;
}
</style>

<section class="content-header">
  <h1>
    {{  __('adminstaticword.master_setup') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{  __('adminstaticword.master_setup') }} </li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">
      @include('admin.message')
      @if($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <div class="row">
        <div class="col-md-3">
          <ul class="nav nav-stacked box box-custom" id="nav-tab" role="tablist">
            <li role="presentation" class="active"><a href="#examination" aria-controls="home" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-book" aria-hidden="true"></i> &nbsp; {{ __('adminstaticword.Examination') }}</a></li>
            <li class=""  role="presentation"><a href="#question_difficulty" aria-controls="profile" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-bookmark" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.QuestionDifficulty') }}</a></li>
            <li class=""  role="presentation"><a href="#question_categories" aria-controls="profile" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-bookmark" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.QuestionCategories') }}</a></li>
          </ul>
        </div>
        <div class="col-md-9">
          <div class="box box-primary">
            <div class="nav-tabs-custom">
              <div class="tab-content" style="padding:0">
                <div role="tabpanel" class="tab-pane fade in active" id="examination">
                  @include('admin.master_setup.examination.index')
                </div>
                <div role="tabpanel" class="tab-pane fade" id="question_difficulty">
                  @include('admin.master_setup.question_difficulty.index')
                </div> 
                <div role="tabpanel" class="tab-pane fade" id="question_categories">
                  @include('admin.master_setup.question_categories.index')
                </div> 
              </div>
              <!-- Nav tabs -->
              <!-- Tab panes -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
@section('script')
<script>
(function($) {
"use strict";
  $(document).ready(function(){
    $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
        localStorage.setItem('activeTab', $(e.target).attr('href'));
    });
    var activeTab = localStorage.getItem('activeTab');
    if(activeTab){
        $('#nav-tab a[href="' + activeTab + '"]').tab('show');
    }
  });
  $('#examination_table').DataTable( {
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true,
      fnDrawCallback: function (oSettings) {
        $("#examination_table_length").parent().next('.col-sm-6').html("<div class='create-btn pull-right'><a data-toggle='modal' data-target='#examination_create' href='#' class='btn btn-primary'><i class='fa fa-plus'></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></div>");
      },
  });
  $('#question_difficalty_table').DataTable( {
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true,
      fnDrawCallback: function (oSettings) {
        $("#question_difficalty_table_length").parent().next('.col-sm-6').html("<div class='create-btn pull-right'><a data-toggle='modal' data-target='#question_difficalty_create' href='#' class='btn btn-primary'><i class='fa fa-plus'></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></div>");
      },
  });
  $('#question_categories_table').DataTable( {
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true,
      fnDrawCallback: function (oSettings) {
        $("#question_categories_table_length").parent().next('.col-sm-6').html("<div class='create-btn pull-right'><a data-toggle='modal' data-target='#question_categories_create' href='#' class='btn btn-primary'><i class='fa fa-plus'></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></div>");
      },
  });
})(jQuery);
</script>

@endsection
  