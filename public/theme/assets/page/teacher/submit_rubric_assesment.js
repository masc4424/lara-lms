'use strict';
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
});

//Datatable
$(function () {
  var dt_basic_table = $('.datatables-basic'),
  dt_basic;


  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  $(document).on('change', '#section_id', function() {
    const sectionId = $(this).val();
    const currentUrl = window.location.href;
    
    const url = new URL(currentUrl);
    
    url.searchParams.delete('section_id');
    
    if (sectionId) {
        url.searchParams.append('section_id', sectionId);
    }
    
    window.location.href = url.toString();
  });

 

});