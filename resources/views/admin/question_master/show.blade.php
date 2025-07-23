@extends('admin/layouts.master')
@section('title', 'Edit Course - Admin')
@section('body')

<style>
.dataTables_filter label {
   display: none;
}
</style>

<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.question_master')}} {{  __('adminstaticword.master_setup') }} 
    </h3>

    <ol class="breadcrumb">
      <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i> {{ __('adminstaticword.Home') }}</a></li>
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
      <div class="box-primary">
        <div class="box-body">
          <div class="nav-tabs-custom">
            <div class="row">
              <div class="col-md-3">
                <ul class="nav nav-stacked" id="nav-tab" role="tablist">
                  <li role="presentation" class="active"><a href="#subject" aria-controls="home" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-book" aria-hidden="true"></i> &nbsp; {{ __('adminstaticword.subject') }}</a></li>
                  <li class=""  role="presentation"><a href="#module" aria-controls="profile" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-bookmark" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.module') }}</a></li>
                  <li  class=""  role="presentation"><a href="#chapter" aria-controls="messages" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-folder-open" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.chapter') }}</a></li>
                  <li  class=""  role="presentation"><a href="#topic" aria-controls="settings" role="tab" data-toggle="tab" class="hvr-box-shadow-outset"><i class="fa fa-file" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.topic') }}</a></li>
                  <li  class=""  role="presentation"><a href="#combination" aria-controls="settings" role="tab" data-toggle="tab" data-tab="combination" class="hvr-box-shadow-outset"><i class="fa fa-window-restore" aria-hidden="true"></i> &nbsp;{{ __('adminstaticword.Combination') }}</a></li>
                </ul>
              </div>
              <div class="col-md-9">
                <div class="tab-content">
                  <div role="tabpanel" class="tab-pane fade in active" id="subject">
                    @include('admin.question_master.subject.index')
                  </div>
    
                  <div role="tabpanel" class="tab-pane fade" id="module">
                    @include('admin.question_master.module.index')
                  </div>


                  <div role="tabpanel" class="fade tab-pane" id="chapter">
                    @include('admin.question_master.chapter.index')
                  </div>
                  <div role="tabpanel" class="fade tab-pane" id="topic">
                    @include('admin.question_master.topic.index')
                  </div>

                  <div role="tabpanel" class="fade tab-pane" id="combination">
                    @include('admin.hierarchy_tagging.index')
                  </div>

                  <div role="tabpanel" class="fade tab-pane" id="question_paper_formate">
                    @include('admin.question_master.question_paper_formate.index')
                  </div>
                  
                </div>
              </div>
            </div>
            <!-- Nav tabs -->
           

            <!-- Tab panes -->
            

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
@section('script')
<script>
var oTable = '';
var oTable_init = [];
const examTypeButton = '{!! $create_assignment_btn !!}';
const examTypeButton_new = '{!! $create_assignment_btn_new !!}';
(function($) {
"use strict";
  $(document).ready(function(){
    $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
      localStorage.setItem('activeTab', $(e.target).attr('href'));
      initDataTable($(e.target).attr('href'));
    });
    var activeTab = localStorage.getItem('activeTab');
    if(activeTab){
      $('#nav-tab a[href="' + activeTab + '"]').tab('show');
      initDataTable(activeTab);
    } else {
      initDataTable('#subject');
    }
  });
})(jQuery);

function initDataTable(tableId)
{
  oTable = $(tableId+'_table');
  if (!$.fn.DataTable.isDataTable(tableId+'_table')) {
    if(tableId == '#combination') {
      oTable_init[tableId] = oTable.DataTable({
        processing: true,
        serverSide: true,
        bFilter: false,
        order: [[ {{ $order }}, "desc" ]],
        ajax: '{!! $dt_ajax_url !!}',
        language: {
          emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Combination created Yet !</p><center>"+examTypeButton_new+"</center>"
        },
        scrollY: 450,
        scrollX: true,
        scrollCollapse: true,
        paging: true,
        columnDefs: [
          { targets: [0,7] , orderable:  false },
        ],
        fnDrawCallback: function (oSettings) {
          if($("#combination_table").find('.dataTables_empty').length==0 && $("#combination_table_length").parent().next('.col-sm-6').find('.create-btn').length==0) {
            $("#combination_table_length").parent().next('.col-sm-6').html(examTypeButton);
          }
          $('.combination_search_btn').on('click', function() { 
            oTable.on('preXhr.dt', function( e, settings, data ){ 
              data.course_id = $('#course_id').val();
              data.subject_id = $('#subject_id').val();
              data.module_id = $('#module_id').val();
              data.chapter_id = $('#chapter_id').val();
              data.topic_id = $('#topic_id').val();
              data.custom_search = $('#combination_search').val();
            });
            oTable.DataTable().draw();
          });

          $('.search-combination').on('change', function() { 
            oTable.on('preXhr.dt', function( e, settings, data ){ 
              data.course_id = $('#course_id').val();
              data.subject_id = $('#subject_id').val();
              data.module_id = $('#module_id').val();
              data.chapter_id = $('#chapter_id').val();
              data.topic_id = $('#topic_id').val();
              data.custom_search = $('#combination_search').val();
            });
            oTable.DataTable().draw();
          });
        }
      });
    } else {
      oTable_init[tableId] =  oTable.DataTable({
        paging      : true,
        lengthChange: true,
        searching   : true,
        ordering    : true,
        info        : true,
        autoWidth   : true,
        fnDrawCallback: function (oSettings) {
          if($(tableId+"_table_filter .btn").length == 0) {
            $(tableId+"_table_filter").append('<a data-toggle="modal" data-target="'+tableId+'_modal" href="#" class="btn btn-primary"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.New") }}</a>');
          }
        }
      });
    }
  }
}

$(".master_search").on("keyup search input paste cut", function() {
  oTable_init[$(this).attr('data-id')].search($(this).val()).draw();
});

</script>

@endsection
  