'use strict';

$(function () {

$('.all_check:checkbox').change(function () {
   if($(this).attr("checked")) $('input:checkbox').attr('checked','checked');
   else $('input:checkbox').removeAttr('checked');
})


});



// get courses by term


