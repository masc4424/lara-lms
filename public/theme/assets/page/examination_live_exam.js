'use strict';

window.onload = (function () {

  var dt_ajax_table = '.datatables-ajax';
  var initializedTables = {}; 

 function initializeDataTable(tableElement) {
    var invigilatorId = $(tableElement).data('invigilator-id');
      
      if (initializedTables[invigilatorId]) {
          return;
      }
      
      var config = {
          url: ajaxUrl + '?invigilator_id=' + invigilatorId,
          language: {
              searchPlaceholder: "Search " + page.toLowerCase() + " here",
          },
          columns: [
              {data: 'name', name: 'name', width: '25%'},
              {data: 'no_of_students', name: 'no_of_students', width: '15%'},
              {data: 'is_active', name: 'is_active', width: '15%'},
              {data: 'duration', name: 'duration', width: '10%'},
              {data: 'marks', name: 'marks', width: '10%'},
              {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
          ],
          columnDefs: [
              {
                  targets: 0, 
                  render: function (data, type, full, meta) {
                      if (data.length > 50) {
                          return data.substr(0, 50) + '...';
                      } else {
                          return data;
                      }
                  }
              },
              // {
              //     targets: 1,
              //     render: function (data, type, full, meta) {
              //         return data;
              //     }
              // },
              {
                  targets: 2,
                  render: function (data, type, full, meta) {
                      var $exam_timing_status = full['exam_timing_status'];
                      
                      // Exam timing status only
                      var $timing_status = {
                          'upcoming': { title: 'Upcoming', class: ' bg-label-info' },
                          'running': { title: 'Running', class: ' bg-label-success' },
                          'ended': { title: 'Ended', class: ' bg-label-secondary' },
                      };
                      
                      // Check if timing status exists
                      if (typeof $timing_status[$exam_timing_status] === 'undefined') {
                          return data;
                      }
                      
                      // Return only timing status badge
                      return (
                          '<div class="wrapper-status">' +
                          '<span class="badge ' + $timing_status[$exam_timing_status].class + '">' + $timing_status[$exam_timing_status].title + '</span>' +
                          '</div>'
                      );
                      
                      /* COMMENTED OUT - Paper checking logic
                      var $status_number = full['is_active'];
                      var $status_count = full['escalationRuploadcount'];
                      var $status = {
                          'c': { title: 'Marked for All', class: ' bg-label-success' },
                          'n': { title: 'Incomplete', class: ' bg-label-danger' },
                          'p': { title: 'Unmarked', class: ' bg-label-warning' },
                      };
                      
                      if (typeof $status[$status_number] === 'undefined') {
                          return data;
                      }
                      
                      // Hide icon and badge if status_count is 0
                      var iconAndBadge = '';
                      if ($status_count > 0) {
                          iconAndBadge = '<i class="ti ti-alert-triangle ti-sm"></i></div><span class="badge bg-danger rounded-pill badge-center status-round">' + $status_count + '</span>';
                      } else {
                          iconAndBadge = '</div>';
                      }
                      
                      return (
                          '<div class="wrapper-status"><div class="status-incomplete"><span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>' + iconAndBadge + '</div>'
                      );
                      */
                  }
              },
              { 
                  targets: 3, 
                  orderable: false,
              }
          ],
          order: []
      };
      
      loadDT($(tableElement), config);
      loadSelect2();
      
      // initializedTables[slotId] = true;
      initializedTables[invigilatorId] = true;
  }


 $(document).on('show.bs.collapse', '[id^="collapseSlot"]', function() {
    var $table = $(this).find(dt_ajax_table);
    
    if ($table.length > 0) {
        initializeDataTable($table[0]);
    }
});

$(document).ready(function() {
    $('[id^="collapseSlot"]').removeClass('show').removeClass('collapsing');
    $('[data-bs-target^="#collapseSlot"]').addClass('collapsed').attr('aria-expanded', 'false');
    
    var $firstAccordion = $('[id^="collapseSlot"]:first');
    $firstAccordion.addClass('show');
    $('[data-bs-target="#' + $firstAccordion.attr('id') + '"]').removeClass('collapsed').attr('aria-expanded', 'true');
    var $firstTable = $firstAccordion.find(dt_ajax_table);
    if ($firstTable.length > 0) {
        initializeDataTable($firstTable[0]);
    }
});
  // var dt_ajax_table = '.datatables-ajax';
  
  
  // if (dt_ajax_table.length) {
  //   $(dt_ajax_table).each(function() {
  //       var slotId = $(this).data('slot-id');
  //       var config = {
  //     url: ajaxUrl + '?slot_id=' + slotId,
  //     language: {
  //       searchPlaceholder: "Search "+page.toLowerCase()+" here",
  //     },
  //     columns: [
  //       {data: 'name', name: 'name', width: '25%'},
  //       {data: 'schedule', name: 'schedule', width: '20%'},
  //       {data: 'is_active', name: 'is_active', width: '15%'},
  //       {data: 'duration', name: 'duration', width: '10%'},
  //       {data: 'marks', name: 'marks', width: '10%'},
  //       {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
  //     ],
  //     columnDefs  : [
  //       {
  //         targets: 0, // Target the 'name' column
  //         render: function (data, type, full, meta) {
  //           if (data.length > 50) {
  //             return data.substr(0, 50) + '...';
  //           } else {
  //             return data;
  //           }
  //         }
  //       },
  //       {
  //         targets: 1, // Target the 'schedule' column
  //         render: function (data, type, full, meta) {
  //           // If you want to add custom formatting in JavaScript as well
  //           return data; // This will use the formatted data from PHP
           
  //         }
  //       },
  //       {
  //         targets: 2,
  //         render: function (data, type, full, meta) {
  //           var $status_number = full['is_active'];
  //           var $status_count = full['escalationRuploadcount'];
  //           var $status = {
  //             'c': { title: 'Marked for All', class: ' bg-label-success' },
  //             'n': { title: 'Incomplete', class: ' bg-label-danger' },
  //             'p': { title: 'Unmarked', class: ' bg-label-warning' },
  //           };
  //           if (typeof $status[$status_number] === 'undefined') {
  //             return data;
  //           }
            
  //           // Hide icon and badge if status_count is 0
  //           var iconAndBadge = '';
  //           if ($status_count > 0) {
  //             iconAndBadge = '<i class="ti ti-alert-triangle ti-sm"></i></div><span class="badge bg-danger rounded-pill badge-center status-round">' + $status_count + '</span>';
  //           } else {
  //             iconAndBadge = '</div>';
  //           }
            
  //           return (
  //             '<div class="wrapper-status"><div class="status-incomplete"><span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>' + iconAndBadge + '</div>'
  //           );
  //         }
  //       },
  //       { 
  //         targets: 3 , 
  //         orderable:  false,
  //       }
  //     ],
  //     order: []
  //   };
  //     // loadDT(dt_ajax_table, config);
  //     loadDT($(this), config);
  //     loadSelect2();
  //   });
 
    
  // }

  $(document).on('click', '#search', function() {
    config.data = {
 
      exam_name: $('#exam_name').val(),
      sort_by : $('#sort_by').val(),
      status : $('#status').val(),
    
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
      }
    });    
  });
});

// bootstrap-maxlength & repeater (jquery)

// get courses by term
$(function () {
  $(document).on('change', '.term', function() {
    var termId = $(this).attr('id');
    var termValue = $(this).val();
    if(termValue)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "/course-mgt/get-courses/"+termValue,
        dataType : "json",
        success:function(data){ 
          $('.course[data-ref-id="'+termId+'"]').select2({
            data: data
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      $('.course[data-ref-id="'+termId+'"]').empty();
    }
    
  })
});

// validation
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter program title",
      },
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
});