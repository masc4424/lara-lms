@extends('admin/layouts.master')
@section('title', __('adminstaticword.Course').' - Admin')
@section('body')
<section class="content-header">
  <h1>
    {{ __('adminstaticword.Course') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Course') }}</li>
  </ol>
</section>
<section class="content">
	@include('admin.course.partial.index')  	
</section>
@endsection
@section('script')
<script>
var tableId = '#course';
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
      { targets: [5] , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      if($(tableId+"_filter .create-btn").length == 0) {
        $(tableId+"_filter").append(createBtn);
      }
    }
  });
}
$(".master_search").on("keyup search input paste cut", function() {
  oTableInit.search($(this).val()).draw();
});
</script>
@endsection
  