'use strict';

$(function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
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
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="gc_marking_scheme_course_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    // $('#delete-courses-form').on('submit', function (e) {
    //   e.preventDefault();

    //   var form = $(this);
    //   $.ajax({
    //       url: form.attr('action'),
    //       type: 'POST',
    //       data: form.serialize(),
    //       beforeSend: function () {
    //           // Optional: Show a loading spinner or disable the button
    //       },
    //       success: function (response) {
    //           if (response.success) {
    //               toastr.success(response.message);
    //               table.ajax.reload();
    //           } else {
                
    //               toastr.error(response.message || 'An error occurred.');
    //           }
    //       },
    //       error: function () {
    //           toastr.error('Something went wrong! Please try again.');
    //       }
    //   });
    // });

  //   $('#delete-courses-form').on('submit', function (e) {
  //     e.preventDefault();
  //     console.log('Form submission prevented.');
  
  //     var form = $(this);
  //     console.log('Form object:', form);
  
  //     $.ajax({
  //         url: form.attr('action'),
  //         type: 'POST',
  //         data: form.serialize(),
  //         beforeSend: function () {
  //             console.log('AJAX request is about to be sent.');
  //             // Optional: Show a loading spinner or disable the button
  //         },
  //         success: function (response) {
  //             console.log('AJAX request succeeded.');
  //             console.log('Response:', response);
  
  //             if (response.success) {
  //                 console.log('Response indicates success.');
  //                 toastr.success(response.message);
  //                 console.log('Reloading DataTable.');
  //                 table.ajax.reload();
  //             } else {
  //                 console.log('Response indicates failure.');
  //                 console.log('Error message:', response.message);
  //                 toastr.error(response.message || 'An error occurred.');
  //             }
  //         },
  //         error: function (xhr, status, error) {
  //             console.log('AJAX request failed.');
  //             console.log('XHR object:', xhr);
  //             console.log('Status:', status);
  //             console.log('Error:', error);
  //             toastr.error('Something went wrong! Please try again.');
  //         }
  //     });
  // });
  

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
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="course_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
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
      }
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
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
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
});



document.addEventListener("DOMContentLoaded", function () {
  const cardTemplateMap = {
    exam: `
      <div class="card mb-3" id="examCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Exams</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Exam Type <span class="text-danger">*</span></label>
                <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    quizzes: `
      <div class="card mb-3" id="quizCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Quizzes</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    assignments: `
      <div class="card mb-3" id="assignmentCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Assignments</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of assignments secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    custom: `
      <div class="card mb-3" id="customCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Custom</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the score secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter a title" value="">
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
  };

  const handleDropdownAction = (action) => {
    const cardContainer = document.querySelector("#cardContainer");
    const cardIdMap = {
      exam: "examCard",
      quizzes: "quizCard",
      assignments: "assignmentCard",
    };

    const cardId = cardIdMap[action];
    const existingCard = document.getElementById(cardId);

    if (!existingCard) {
      // Only append if the card does not already exist
      cardContainer.insertAdjacentHTML("beforeend", cardTemplateMap[action]);
      attachDeleteEventListeners();
    } else {
      // Dynamically change the error message based on the selected card type
      const cardName = action.charAt(0).toUpperCase() + action.slice(1); // Capitalizes the first letter of the action
      toastr.error(`${cardName} card already exists.`);
    }
  };

  const attachDeleteEventListeners = () => {
    const deleteButtons = document.querySelectorAll(".delete-card");
    deleteButtons.forEach((button) => {
      button.addEventListener("click", function () {
        const card = this.closest(".card");
        if (card) {
          card.remove();
        }
      });
    });
  };

  const dropdownItems = document.querySelectorAll(".dropdown-item");
  dropdownItems.forEach((item) => {
    item.addEventListener("click", function () {
      const action = this.dataset.action;
      handleDropdownAction(action);
    });
  });

  attachDeleteEventListeners();
});