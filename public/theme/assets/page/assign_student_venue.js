'use strict';

//Datatable
window.onload = (function () {
  loadSelect2();
  var dt_ajax_table1 = '.datatables-ajax-unallocated';
  var dt_ajax_table2 = '.datatables-ajax-allocated';
  var ajaxUrl1 = $(dt_ajax_table1).data('ajax-url');
  var ajaxUrl2 = $(dt_ajax_table2).data('ajax-url');
  var page1 = $(dt_ajax_table1).data('page');
  var page2 = $(dt_ajax_table2).data('page');

  disableButtons();
  
  if($(dt_ajax_table1).length>0) {
    var config1 = {
      url: ajaxUrl1,
      language: {
        searchPlaceholder: "Search "+page1.toLowerCase()+" here",
      },
      // searching: false,
      // lengthChange: false,
      columns: [
        {data: 'examination_schedule_application_id', width: '2%'},
        {data: 'registration_no', name: 'registration_no', width: '18%'},
        {data: 'full_name', name: 'full_name', width: '20%'},
        {data: 'district_id', name: 'district_id', width: '20%'},
        {data: 'pincode', name: 'pincode', width: '30%'},
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="examination_schedule_application_id[]" value="'+full.examination_schedule_applicnt_course_id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
      ],
      order: [],
      select:{
        style:"multi",
      },
      drawCallback: function() {
        bindCheckboxEvents();
      }
    };
    //loadDT(dt_ajax_table, config);
  }
  if($(dt_ajax_table2).length>0) {
    var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page2.toLowerCase()+" here",
      },
      // searching: false,
      // lengthChange: false,
      columns: [
        {data: 'examination_schedule_application_id', width: '2%'},
        {data: 'registration_no', name: 'registration_no', width: '18%'},
        {data: 'full_name', name: 'full_name', width: '20%'},
        {data: 'district_id', name: 'district_id', width: '20%'},
        {data: 'pincode', name: 'pincode', width: '30%'},
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="examination_schedule_application_id[]" value="'+full.examination_schedule_applicnt_course_id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
      ],
      order: [],
      select:{
        style:"multi",
      },
      drawCallback: function() {
        bindCheckboxEvents();
      }
    };
    //loadDT(dt_ajax_table, config);
  }

  function disableButtons() {
    $('#form-tabs-personal button[data-bs-target="#pricingModal"]').prop('disabled', true).addClass('disabled');    
    $('#form-tabs-account button[data-bs-target="#pricingModal"]').prop('disabled', true).addClass('disabled');
  }

  function enableButtons() {
    $('#form-tabs-personal button[data-bs-target="#pricingModal"]').prop('disabled', false).removeClass('disabled');
    $('#form-tabs-account button[data-bs-target="#pricingModal"]').prop('disabled', false).removeClass('disabled');
  }

  function checkButtonState() {
    var activeTab = $('.nav-link.active').data('type');
    var checkboxes;
    
    if (activeTab === 'unallocated') {
      checkboxes = $('#form-tabs-personal input[type="checkbox"][name="examination_schedule_application_id[]"]:checked');
    } else {
      checkboxes = $('#form-tabs-account input[type="checkbox"][name="examination_schedule_application_id[]"]:checked');
    }
    
    if (checkboxes.length > 0) {
      enableButtons();
    } else {
      disableButtons();
    }
  }

  function bindCheckboxEvents() {
    $(document).off('change', '.dt-checkboxes').on('change', '.dt-checkboxes', function() {
      checkButtonState();
    });
    
    $(document).off('change', 'input[type="checkbox"].form-check-input').on('change', 'input[type="checkbox"].form-check-input', function() {
      if ($(this).closest('th').length > 0) {
        var isChecked = $(this).is(':checked');
        var activeTab = $('.nav-link.active').data('type');
        
        if (activeTab === 'unallocated') {
          $('#form-tabs-personal .dt-checkboxes').prop('checked', isChecked);
        } else {
          $('#form-tabs-account .dt-checkboxes').prop('checked', isChecked);
        }
      }
      checkButtonState();
    });
  }

  // Initial bind
  bindCheckboxEvents();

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
      /*
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });

      */
    }
  });
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      course_code: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      course_template_header_id: {
        required: true,
      }
    },
    messages: {
      title: {
        required: "Please enter a title for the course",
      },
      course_code: {
        required: "Please enter course code",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  $(document).on('click', '#search', function() {
    loadTabDT('unallocated') 
  });

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    loadTabDT($(e.target).data("type")) 
  });

  function loadTabDT(type)
  {
    var es = $('#examination_schedule').val(),
        esd = $('#examination_schedule_details').val(),
        esv = $('#examination_schedule_venue').val(),
        up  = $('#university_program').val();


        $('#examination_schedule_add').val(es);

        $('#examination_schedule_details_add').val(esd);

        $('#examination_schedule_venue_add').val(esv);

        $('#university_program_add').val(up);



        $('#examination_schedule_remove').val(es);

        $('#examination_schedule_details_remove').val(esd);

        $('#examination_schedule_venue_remove').val(esv);

        $('#university_program_remove').val(up);







    if(type == 'unallocated')
    {
      config1.data = {
        es:es,
        esd: esd,
        esv:esv,
        up: up,
        datatable:true
      };
      loadDT(dt_ajax_table1, config1);
    } else {
      config2.data = {
        es:es,
        esd: esd,
        esv:esv,
        up: up,
        datatable:true
      };
      loadDT(dt_ajax_table2, config2);
    }
    
  }


});