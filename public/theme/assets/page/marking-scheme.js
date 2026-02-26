'use strict';

window.onload = (function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  if (dt_ajax_table1.length) {
    var dt_ajax_table = '.datatables-ajax';
    if ($(dt_ajax_table).length>0) {
      var page = $('.card-datatable').data('page'),
          ajaxUrl = $('.card-datatable').data('ajax-url');
      var config = {
        url: ajaxUrl,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        columns: [
          // {data: 'term_id', name: 'term_id', width: '5%'},
          {data: 'term_serial_id', name: 'term_serial_id', width: '10%'},
          {data: 'term_name', name: 'term_name', width: '30%'},
          {data: 'start_on', name: 'start_on', width: '25%'},
          {data: 'expires_on', name: 'expires_on', width: '20%'},
          {data: 'semester_type', name: 'semester_type', width: '15%'},
          {data: 'is_admission', name: 'is_admission', width: '20%'},
          {data: 'is_active', name: 'is_active', width: '20%'},

          {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
        ],
        columnDefs: [
          // {
          //   // For Checkboxes
          //   targets: 0,
          //   searchable: false,
          //   orderable: false,
          //   render: function (data, type, full, meta) {
          //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="term_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          //   },
          //   checkboxes: {
          //     selectRow: false,
          //     selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          //   }
          // },

          {
            targets: 5,
            render: function (data, type, full, meta) {
              var $status_number = full['is_admission'];
              var $status = {
                'y': { title: 'Active', class: ' bg-label-success' },
                'n': { title: 'Inactive', class: ' bg-label-danger' },
              };
              if (typeof $status[$status_number] === 'undefined') {
                return data;
              }
              return (
                '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
              );
            }
          },

          {
            targets: 6,
            render: function (data, type, full, meta) {
              var $status_number = full['is_active'];
              var $status = {
                'y': { title: 'Active', class: ' bg-label-success' },
                'n': { title: 'Inactive', class: ' bg-label-danger' },
              };
              if (typeof $status[$status_number] === 'undefined') {
                return data;
              }
              return (
                '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
              );
            }
          },
          
          { 
            targets: 6, 
            orderable:  false
          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        }
      };
      loadDT(dt_ajax_table, config);
    }  
  }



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

  $(document).on('click', '#edit_alredy_course', function(e) {
    e.preventDefault();
    toastr.error("Cannot edit this marking scheme as it is already applied to courses.");
  });

  loadSelect2();
  loadPophover();

  $('.delete_ms').on('click', function(e){
    e.preventDefault();
    var action = $(this).data('action');
    var title = $(this).data('title');
    var header_id = $(this).data('id');
    Swal.fire({
      title: 'Are you sure you want to delete ' + title + '?',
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
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: action,
          data: {header_id:header_id},
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 

              location.reload(true);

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

document.addEventListener("DOMContentLoaded", function () {
  //const form = document.querySelector("#validation-form");

  function calculateTotalWeightage() {
    let total = 0;
    const weightageInputs = document.querySelectorAll('.weightage_number');
    weightageInputs.forEach(input => {
      total += parseFloat(input.value || 0);
    });
    return total;
  }

  function updateWeightageDisplay() {
    const weightages = Array.from(document.querySelectorAll('.weightage_number'));
    const weightageValues = weightages
      .map((input) => input.value.trim())
      .filter((value) => value !== '');
    
    const weightageDisplay = weightageValues.length > 0 ? weightageValues.join(' + ') : '';
    const total = calculateTotalWeightage();

    
      document.querySelector('.weightage').textContent = weightageDisplay;
      if (show_percentage === 'with_percentage_value') {
        document.querySelector('.weightage_per').textContent = `${total}% allotted`;
      } else {
        document.querySelector('.weightage_per').textContent = `${total} allotted`;
      }
      if(total == 100){
        $(".weightage_per").removeClass("btn-label-danger").addClass("btn-label-success");
      } else {        
        $(".weightage_per").removeClass("btn-label-success").addClass("btn-label-danger");
      }

    
  }  
  
  // Attach event listeners to weightage inputs
  document.querySelectorAll('.weightage_number').forEach((input) => {
    input.addEventListener('input', updateWeightageDisplay);
  });
  

  function validateForm() {
    const errors = [];

    const cards = document.querySelectorAll('.card[id$="Card"]');
    if (cards.length === 0) {
      errors.push('At least one assessment type is required');
      return false;
    }

    const totalWeightage = calculateTotalWeightage();
    if (totalWeightage > 100 && totalWeightage !== 0) {
      toastr.error(`Weightage cannot be more than 100%.`);
      return false;
    }

    return true;
  }

  function prepareFormData() {
    const cardsData = [];

    // Collect exam card data
    document.querySelectorAll('#examCard').forEach(card => {
      cardsData.push({
        type: 'e',
        examination_name_id: card.querySelector('select').value,
        weightage: card.querySelector('input[type="number"]').value
      });
    });

    document.querySelectorAll('#quizCard').forEach(card => {
      cardsData.push({
        type: 'q',
        weightage: card.querySelector('input[type="number"]').value
      });
    });

    // Collect assignment card data
    document.querySelectorAll('#assignmentCard').forEach(card => {
      cardsData.push({
        type: 'a',
        weightage: card.querySelector('input[type="number"]').value
      });
    });

    // Collect custom card data
    document.querySelectorAll('#customCard').forEach(card => {
      cardsData.push({
        type: 'c',
        category_calender_activity_id: card.querySelector('select').value,
        weightage: card.querySelector('input[type="number"]').value
      });
    });

    return cardsData;
  }

  /*form.addEventListener("submit", function (e) {
    e.preventDefault();
    
    if (!validateForm()) {
      return false;
    }

    const cardsData = prepareFormData();
    document.getElementById('cardsData').value = JSON.stringify(cardsData);
    console.log(cardsData);
    // Submit the form
    this.submit();
  });*/

  document.addEventListener('input', function(e) {
    if (e.target.matches('input[type="number"]')) {
      updateWeightageDisplay();
    }
  });

  const cardTemplateMap = {
    exam: `
      <div class="card mb-3" id="examCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <span class="badge bg-info mb-2 m-1">Exams</span>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="examination_name_id" class="form-label">Exam Type <span class="text-danger">*</span></label>
                <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}" required>
                  <option value="">Select</option>
                  ${examData.map(exam => `
                    <option value="${exam.examination_name_id}">${exam.name}</option>
                  `).join('')}
                </select>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="weightage" name="e_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    quizzes: `
      <div class="card mb-3" id="quizCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <span class="badge bg-info mb-2 m-1">Quizzes</span>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="weightage" name="q_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    assignments: `
      <div class="card mb-3" id="assignmentCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <span class="badge bg-info mb-2 m-1">Assignments</span>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of assignments secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="weightage" name="a_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    custom: `
      <div class="card mb-3" id="customCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <span class="badge bg-info mb-2 m-1">Custom</span>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the score secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="category_calender_activity_id" class="form-label">Custom Name <span class="text-danger">*</span></label>
              <select id="category_calender_activity_id" name="category_calender_activity_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a Custom Name" required>
                <option value="">Select custom name</option>
                ${customData.map(custom => `
                  <option value="${custom.category_calender_activity_id}">${custom.name}</option>
                `).join('')}
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="weightage" name="c_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
              </div>
            </div>
          </div>
        </div>
      </div>`,
  };

  const handleDropdownAction = (action) => {
    const cardContainer = document.querySelector("#cardContainer");
    const cardIdMap = {
      //exam: "examCard",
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
          updateWeightageDisplay();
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
  
  setTimeout((e) => {
    updateWeightageDisplay();
  }, 500);

  $.validator.setDefaults({
    submitHandler: function(form, event){
      event.preventDefault();
      if(show_percentage === 'with_percentage_value' && calculateTotalWeightage() > 100)
      {
        toastr.error("The total allotted weightage should not exceed 100");
        $('#create-button').prop('disabled', false);
        return false;
      }
      const cardsData = prepareFormData();
      document.getElementById('cardsData').value = JSON.stringify(cardsData);
      var formData = new FormData(form);
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          
          if(response.errors) {
            $('#create-button').prop('disabled', false);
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
            $('#create-button').prop('disabled', false);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success)
              {
                window.location = create_url;
              }  
            });
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
          $('#create-button').prop('disabled', false);
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
     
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

