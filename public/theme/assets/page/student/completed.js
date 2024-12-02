'use strict';

//Datatable
$(function () {
  loadDateTimePickerDisablePreviousDay();
  loadDateTimePicker();
  loadDatePicker();
  
  var dt_ajax_table = '.datatables-ajax';

    if ($(dt_ajax_table).length > 0) {

      var page = $('.card-datatable').data('page'),
          ajaxUrl = $('.card-datatable').data('ajax-url');

      var config = {
          ajax: ajaxUrl,
          language: {
              searchPlaceholder: "Search classes here",
          },
          columns: [
              { data: 'class_name', name: 'class_name', width: '20%' },
              { data: 'status', name: 'status', width: '20%' },
              { data: 'class_type', name: 'class_type', width: '20%' },
              { data: 'program', name: 'program', width: '20%' },
              { data: 'schedule', name: 'schedule', width: '20%' },
              { data: 'duration', name: 'duration', width: '20%' },
              { data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center" }
          ],
          columnDefs: [
            // {
            //   targets: 1,
            //   render: function(data, type, row, meta) {
            //     let btnClass = '';
            
            //     if (data === 'Absent') {
            //       btnClass = 'btn-label-danger';
            //     } else if (data === 'Present') {
            //         btnClass = 'btn-label-success';
            //     }
            
            //     return `<button class="btn btn-sm ${btnClass}">${data}</button>`;
            //   }
            // }
          ],
          
          order: [],
          // select: {
          //     style: 'multi',
          //     selector: 'td:first-child .dt-checkboxes'
          // }
      };

      loadDT(dt_ajax_table, config);
    }

    // Get Form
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
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-footer button').hide();
        $('.modal[data-id="commonModal"] .modal-footer button.okay-button').show();
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
});