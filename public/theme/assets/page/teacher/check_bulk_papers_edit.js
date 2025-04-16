'use strict';

$(function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if ($(dt_basic_table).length) {
    var btnCancelUrl = $(dt_basic_table).data('cancel-button');
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollY: 300,
      scrollX: true,
      scrollCollapse: true,
      dom:
        '<"mb-2 mt-3 mx-2 row"<"col-md-6 d-flex justify-content-start"f><"col-md-6 dt-action-buttons text-end"B>>' +
        't<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search student here",
      },
      searching: true,
      paging:false,
      ordering:false,
      // fixedColumns: {
      //   leftColumns: 3
      // },
      buttons: [
        {
          className: 'btn btn-label-danger me-2',
          text: 'Cancel',
          action: function () {
            window.location.href = btnCancelUrl;
          }
        },
        {
          className: 'btn btn-primary',
          text: 'Save',
          attr: {
            type: 'submit' // Optional — more for semantics if form is present
          },
          action: function () {
            $('#validation-form-1').submit(); // This submits the form
          }
        }
      ]
    });
  }  

  loadSelect2();

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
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

  $('.view-question').on('click', function() {
    var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('route');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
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

  $(document).on('keyup change', '.marks-input', function () {
    let targetId = $(this).data('id'); // or use $(this).data('id') to make it dynamic per field
    let sum = 0;
    $('.marks-input[data-id="' + targetId + '"]').each(function () {
        let val = parseFloat($(this).val()) || 0;
        sum += val;
    });
    $('.calculated-marks-input[data-id="' + targetId + '"]').html(sum);
  });

  $('#validation-form-1').validate({
    errorPlacement: function(error, element) {
      if (element.closest('.input-group').length) {
        error.insertAfter(element.closest('.input-group'));
      } else {
        error.insertAfter(element);
      }
    }
  });

  $('#validation-form-1').on('submit', function(e) {
    e.preventDefault(); // Prevent default first
    let isValid = true;

    $('.total-marks-input').each(function () {
      let dataId = $(this).data('id');
      let expectedTotal = parseFloat($(this).val()) || 0;
      let actualSum = 0;

      // Calculate the sum of all marks-inputs with matching data-id
      $('.marks-input[data-id="' + dataId + '"]').each(function () {
          actualSum += parseFloat($(this).val()) || 0;
      });

      // Compare values
      if (actualSum !== expectedTotal) {
        isValid = false;
        $('.total-marks-input[data-id="' + dataId + '"]').addClass('bg-label-warning text-black border-danger');
        $('.total-marks-input-txt[data-id="' + dataId + '"]').addClass('bg-label-warning text-black border-danger');
      } else {
        $('.total-marks-input[data-id="' + dataId + '"]').addClass('bg-label-success text-black border-success');
        $('.total-marks-input-txt[data-id="' + dataId + '"]').addClass('bg-label-success text-black border-success');
      }
    });

    if (isValid) {
      this.submit(); // Submit if all sums match
    } else {
      $('button[type="submit"]').prop('disabled',false);
    }

  })

});