'use strict';

loadSelect2();

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'program_student_id', width: '5%'},
        {data: 'full_name', name: 'full_name', width: '25%'},
        {data: 'credit', name: 'credit', width: '10%'},
        {data: 'cgpa', name: 'cgpa', width: '10%'},
        {data: 'score', name: 'score', width: '10%'},
        {data: 'action', name: 'action', width: '10%'},
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="ind_student_certification_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }
});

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
      $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
      $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
      $('.modal[data-id="commonModal"]').modal('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.modal[data-id="commonModal"]').modal('hide');
      } else {
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html(data.html);
        $('.modal[data-id="commonModal"] .modal-footer').html(`
            <button type="button" class="btn btn-label-primary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Generate for qualified students</button>
        `);
        $('.modal[data-id="commonModal"]').modal('show');   
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

$(document).on('submit', '.modal[data-id="commonModal"] form', function(e) {
  e.preventDefault();
  var form = $(this);
  var url = form.attr('action');
  var selectedIds = [];
  
  $('input[name="ind_student_certification_id[]"]:checked').each(function() {
    selectedIds.push($(this).val());
  });

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: url,
    data: {
      students: selectedIds
    },
    dataType: "json",
    success: function(response) {
      if(response.success) {
        toastr.success(response.success);
        $('.modal[data-id="commonModal"]').modal('hide');
        $('.datatables-ajax').DataTable().ajax.reload();
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
});

$(document).on('click', '.side_modal_open', function() {
  //var title = $(this).data('title'),
  var ajaxFormUrl = $(this).data('action');
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    dataType : "json",
    beforeSend:function(){         
      $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
      } else {
        $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

if($('#university_program_id').val()) {
  $('#university_program_id').change()
} else if($('#term_id').val()) {
  $('#term_id').change()
}