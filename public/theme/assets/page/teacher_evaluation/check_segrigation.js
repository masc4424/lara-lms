'use strict';

window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;
    

  // DataTable with buttons
  // --------------------------------------------------------------------

  if ($(dt_basic_table).length) {
    var btnEditUrl = $(dt_basic_table).data('edit-button');
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollX: true,
      dom:
        '<"mb-2 mt-3 mx-2 row"<"col-md-6 d-flex justify-content-start"f>>' +
        't<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search student here",
      },
      searching: true,
      paging:false,
      ordering:false,
      orderCellsTop: true,
      fixedHeader: false,
      autoWidth: false,
      // buttons: [
      //   {
      //     className: 'btn btn-label-primary btn-sm',
      //     text: '<i class="ti ti-pencil me-sm-1"></i>',
      //     action: function(e, dt, node, config) {
      //       window.location.href = btnEditUrl
      //     }
      //   },
      // ],
    });
  }  

  loadSelect2();

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // When accordion is opened, fix DataTable columns
  $('div.accordion-collapse').on('shown.bs.collapse', function () {
      $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
  });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  $(document).on('change', '.search-data', function() {
    config.data = {
      sort_by : $('#sort_by').val(),
      section : $('#section').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '.quesview-form-open', function() {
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
        $('.modal[data-id="quesviewmodal"] .modal-title').html(title);
        $('.modal[data-id="quesviewmodal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="quesviewmodal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="quesviewmodal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="quesviewmodal"]').modal('hide');
        } else {
          $('.modal[data-id="quesviewmodal"] form').attr('action',data.action)
          $('.modal[data-id="quesviewmodal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="quesviewmodal"] .modal-body').html(data.html);
          $('.modal[data-id="quesviewmodal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $('.view-question').on('click', function() {
    var title = $(this).data('title'),
      ajaxFormUrlquestion = $(this).data('route');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrlquestion,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button').addClass('d-none');
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        $('.modal[data-id="commonModal"] .modal-body').html(data.question_txt);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $('.view-question-bulk').on('click', function() {
    var title = $(this).data('title'),
      ajaxFormUrlquestion = $(this).data('route-question');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrlquestion,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button').addClass('d-none');
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        $('.modal[data-id="commonModal"] .modal-body').html(data.question_txt);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        examName = $(this).data('exam'),
        calculatedMarks = $(this).data('calculated-marks'),
        totalMarks = $(this).data('total-marks'),
        ajaxFormUrl = $(this).data('action');
    
    // Create title with exam name below it
    var fullTitle = title;
    if (examName) {
        fullTitle = fullTitle + '<br><small class="text-muted">' + examName + '</small>';
    }
    console.log(calculatedMarks,totalMarks);
    if (calculatedMarks != null && totalMarks != null) {
        fullTitle = fullTitle + '<br><small>Calculated Marks - </small><small class="text-dark" id="calculatedMarks" data-expected-score="'+calculatedMarks+'">' + calculatedMarks + '</small><small id="totalMarks">/' + totalMarks + '</small>';
    }
    
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="marksEntryModal"] .modal-title').html(fullTitle);
        $('.modal[data-id="marksEntryModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="marksEntryModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="marksEntryModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="marksEntryModal"]').modal('hide');
        } else {
          $('.modal[data-id="marksEntryModal"] form').attr('action',data.action)
          $('.modal[data-id="marksEntryModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="marksEntryModal"] .modal-body').html(data.html);
          $('.modal[data-id="marksEntryModal"] .modal-footer button').removeClass('d-none');
          $('.modal[data-id="marksEntryModal"]').modal('show');
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
});