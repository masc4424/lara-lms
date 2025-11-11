'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table).length) {
    var columns = [];
    columns.push({ data: 'student', name: 'student', orderable: false });

    var subjectCount = $('table thead th').length - 2; 
    for (var i = 1; i <= subjectCount; i++) {
      columns.push({ data: 'subject_' + i, name: 'subject_' + i, orderable: false });
    }

    columns.push({ data: 'action', name: 'action', orderable: false });

    var config = {
      ajax: { url: ajaxUrl, type: "GET" },
      columns: columns,
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }
   $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="reqresModal"] .modal-title').html(title);
        $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="reqresModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="reqresModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="reqresModal"]').modal('hide');
        } else {
          $('.modal[data-id="reqresModal"] form').attr('action',data.action)
          $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="reqresModal"] .modal-body').html(data.html);
          $('.modal[data-id="reqresModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })


  loadSelect2();
});
