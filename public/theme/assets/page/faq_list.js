'use strict';

//Datatable
$(function () {
  
    $('a.list-details').on('click', function(event) {
        event.preventDefault();
        
        var faqid = $(this).data('faqid'),
        ajaxFormUrl = $(this).data('url'),
        search_list = $('#search_list').val();


        
        
    });

});