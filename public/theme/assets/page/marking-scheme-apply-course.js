'use strict';

window.onload = (function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';

  var dt_ajax_table3 = '.datatables-ajax-3';
  var dt_ajax_table4 = '.datatables-ajax-4';
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%'},
        {data: 'code', name: 'code', width: '20%'},
        {data: 'name', name: 'name', width: '20%'},
        {data: 'university_program', name: 'university_program', width: '20%'},
        {data: 'semester', name: 'semester', width: '25%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="gc_marking_scheme_course_id[]" value="'+full.id+'" data-tab="#navs-justified-home">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home">'
          }
        },
        
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      
    };

    var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%'},
        {data: 'code', name: 'code', width: '20%'},
        {data: 'name', name: 'name', width: '20%'},
        {data: 'university_program', name: 'university_program', width: '20%'},
        {data: 'semester', name: 'semester', width: '25%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="course_id[]" value="'+full.id+'" data-tab="#navs-justified-profile">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        { 
          targets: 4, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
    };

    if(tab_name == 'new')
    {
      loadDT(dt_ajax_table2, config2);

    }
    else
    {
      loadDT(dt_ajax_table1, config1);
    }
    
    
  }

  if (dt_ajax_table1.length) {
    var config3 = {
        url: ajaxUrlMstCourse,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        columns: [
          {data: 'id', name: 'id', width: '5%'},
          {data: 'code', name: 'code', width: '20%'},
          {data: 'name', name: 'name', width: '20%'},
        ],
        columnDefs  : [
          {
            // For Checkboxes
            targets: 0,
            searchable: false,
            orderable: false,
            render: function (data, type, full, meta) {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="gc_marking_scheme_mst_course_id[]" value="'+full.id+'" data-tab="#navs-justified-home1">';
            },
            checkboxes: {
              selectRow: false,
              selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home1">'
            }
          },
          { 
            targets: 2, 
            orderable:  false,
          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        },
    };

    var config4 = {
        url: ajaxUrlMstCourse2,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        columns: [
          {data: 'id', name: 'id', width: '5%'},
          {data: 'code', name: 'code', width: '20%'},
          {data: 'name', name: 'name', width: '20%'},
        ],
        columnDefs  : [
          {
            // For Checkboxes
            targets: 0,
            searchable: false,
            orderable: false,
            render: function (data, type, full, meta) {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="mst_courses_id[]" value="'+full.id+'" data-tab="#navs-justified-profile1">';
            },
            checkboxes: {
              selectRow: false,
              selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile1">'
            }
          },
          { 
            targets: 2, 
            orderable:  false,
          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        },
    };


    if(tab_name == 'new')
    {
      loadDT(dt_ajax_table4, config4);

    }
    else
    {
      loadDT(dt_ajax_table3, config3);
    }

  }



  $(document).on('click', '#get_courses', function() {

    config2.data = {
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
  });

  $(document).on('click', '#search', function() {

    config2.data = {
      name : $('#name').val(),
      
      
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
  });

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    if(table==2) {
      //loadDT(dt_ajax_table2, config2);
    } else if(table == 1) {
      loadDT(dt_ajax_table1, config1);
    }

    else if(table == 3) {
      loadDT(dt_ajax_table3, config3);
    } else if(table == 4){
      loadDT(dt_ajax_table4, config4);
    }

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
            loadDT(dt_ajax_table1, config1);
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

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table1, config1);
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
      }
    });    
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
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"] .modal-footer').html(`
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-label-primary">Remove</button>
          `);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDateTimePicker();
          loadDateTimePickerDisablePreviousDay();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  loadSelect2();

  $(document).on('change','.form-check-input', function() {
    var currentTab = $(this).data('tab');
    btnEnableDisable(currentTab);
  });


  $(document).on('submit', '#delete-courses-form', function(event) {
    event.preventDefault();
    const form = this; 
    Swal.fire({
      title: 'Are you sure ? The course marking scheme will have a reset and the gradebook will be deleted.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
        if (result.isConfirmed) {
            // If confirmed, submit the form programmatically
            form.submit();
        } else {
            // Re-enable the button if the user cancels
            $('#remove_coursebtn').prop('disabled', false);
        }
    });   
       
  });


    $(document).on('submit', '#delete-mst-courses-form', function(event) {
    event.preventDefault();
    const form = this; 
    Swal.fire({
      title: 'Are you sure ? The course marking scheme will have a reset and the gradebook will be deleted.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
        if (result.isConfirmed) {
            // If confirmed, submit the form programmatically
            form.submit();
        } else {
            // Re-enable the button if the user cancels
            $('#remove_mstcoursebtn').prop('disabled', false);
        }
    });   
       
  });

  // Side Modal //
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

  $('#reset').on('click', function(e){
    $('#university_program_id').val(null).trigger('change');
    $('#program_id').val(null).trigger('change');
  });


});




function btnEnableDisable(currentTab)
{
  if($(currentTab).find('input.dt-checkboxes:checked').length>0) {
    if($(currentTab).find('.action-button').hasClass('btn-secondary')) {
      $(currentTab).find('.action-button').removeClass('btn-secondary').addClass('btn-primary');
    }
    $(currentTab).find('.action-button').prop('disabled', false);
  } else {
    if($(currentTab).find('.action-button').hasClass('btn-primary')) {
      $(currentTab).find('.action-button').removeClass('btn-primary').addClass('btn-secondary');
    }
    $(currentTab).find('.action-button').prop('disabled', true);
  }
}


