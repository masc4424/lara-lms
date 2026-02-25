'use strict';

//Datatable
window.onload = (function () {

  $('.datatables-basic').each(function() {
      var table = $(this).DataTable({
          searching: false,
          paging: false,
          ordering: false,
          columnDefs: [
              { width: '5%', targets: 0},  // Column 0 (checkbox)
              { width: '30%', targets: 1 },  // Column 1 (Name)
              { width: '30%', targets: 2 },  // Column 2 (Email)
              { width: '30%', targets: 3 }   // Column 3 (Semester)
          ],
          // headerCallback: function(thead, data, start, end, display) {
          //     $(thead).find('th').eq(0).html('<div class="checkbox-wrapper"><input type="checkbox" class="selectAll" checked></div>');
          // },
          drawCallback: function(settings) {
              // Ensure all checkboxes are checked by default
              $(this).find('input[type="checkbox"].row-checkbox').prop('checked', true);
              $(this).find('.selectAll').prop('checked', true);
          }
      });

      var tableElement = this;

      // Handle click on "select all" control
      $(tableElement).find('.selectAll').on('click', function() {
          var rows = table.rows({ 'search': 'applied' }).nodes();
          $('input[type="checkbox"].row-checkbox', rows).prop('checked', this.checked);
      });

      // Handle click on individual checkboxes to set the state of "select all" control
      $(tableElement).find('tbody').on('change', 'input[type="checkbox"].row-checkbox', function() {
          var allChecked = table.$('input[type="checkbox"].row-checkbox').length === table.$('input[type="checkbox"].row-checkbox:checked').length;
          var selectAllCheckbox = $(tableElement).find('.selectAll');
          selectAllCheckbox.prop('checked', allChecked);
          if (!this.checked) {
              selectAllCheckbox.prop('indeterminate', true);
          } else if (allChecked) {
              selectAllCheckbox.prop('indeterminate', false);
          }
      });
  });


  

  $(document).on('click', '#search', function() {
    config.data = {
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      course_type : $('#course_type').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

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

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){

      return true;
    }
  });


  



});

loadSelect2();