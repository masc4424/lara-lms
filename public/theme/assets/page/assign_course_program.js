'use strict';
$(function () {      
   $(".all_check").on('change',function () {
      $("input:checkbox").prop('checked', $(this).prop("checked"));
   });
   $("input:checkbox").on('change',function () {
      $(".all_check").prop('checked', $(this).prop("checked"));
   });

});





