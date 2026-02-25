'use strict';
window.onload = (function () {

  function checkNextButtonState() {
    var courseSelected = $('#course_id').val();
    if (courseSelected && courseSelected !== '') {
      $('#next-btn').removeClass('disabled').prop('disabled', false);
    } else {
      $('#next-btn').addClass('disabled').prop('disabled', true);
    }
  }

  function loadTemplateMatrix(templateId) {
    if (!templateId) return;
    
    $('#timetable-matrix-container').removeClass('d-none');
    $('#timetable-matrix-loading').removeClass('d-none');
    $('#timetable-matrix-content').html('');
    
    $.ajax({
      url: getTemplateDetailsUrl,
      type: 'POST',
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        template_id: templateId
      },
      success: function(response) {
        $('#timetable-matrix-loading').addClass('d-none');
        
        if (response.success) {
          renderTimetableMatrix(response.template, response.periods, response.activeDays);
        } else {
          $('#timetable-matrix-content').html(
            '<div class="alert alert-danger">' + response.message + '</div>'
          );
        }
      },
      error: function() {
        $('#timetable-matrix-loading').addClass('d-none');
        $('#timetable-matrix-content').html(
          '<div class="alert alert-danger">Error loading template details</div>'
        );
      }
    });
  }

  // function renderTimetableMatrix(template, periods, activeDays) {
  //   if (periods.length === 0 || Object.keys(activeDays).length === 0) {
  //       $('#timetable-matrix-content').html(
  //           '<div class="alert alert-warning">No periods or active days found in this template</div>'
  //       );
  //       return;
  //   }
    
  //   let html = '<div class="table-responsive">';
  //   html += '<table class="table table-bordered timetable-matrix">';
  //   html += '<thead>';
  //   html += '<tr>';
  //   html += '<th class="timetable-header">Day/Period</th>';
    
  //   periods.forEach(period => {
  //       html += `<th class="period-cell">
  //                   <div>${period.name}</div>
  //                   <div class="period-time"><small>${period.start_time} - ${period.end_time}</small></div>
  //                </th>`;
  //   });
    
  //   html += '</tr>';
  //   html += '</thead>';
  //   html += '<tbody>';
    
  //   Object.entries(activeDays).forEach(([dayCode, dayName]) => {
  //       html += '<tr>';
  //       html += `<td class="day-header">${dayName}</td>`;
        
  //       periods.forEach(period => {
  //           const checkboxId = `period_${period.id}_day_${dayCode}`;
  //           const checkboxName = `schedule[${dayCode}][${period.id}]`;
            
  //           html += `<td class="checkbox-cell">`;
  //           html += `<div class="form-check d-flex justify-content-center">`;
  //           html += `<input type="checkbox" 
  //                          class="form-check-input period-checkbox" 
  //                          id="${checkboxId}" 
  //                          name="${checkboxName}" 
  //                          value="1"
  //                          data-day="${dayCode}"
  //                          data-period-id="${period.id}"
  //                          data-period-name="${period.name}"
  //                          data-day-name="${dayName}"
  //                          data-time="${period.start_time}-${period.end_time}">`;
  //           html += `<label class="form-check-label visually-hidden" for="${checkboxId}">Schedule ${period.name} on ${dayName}</label>`;
  //           html += `</div>`;
  //           html += `</td>`;
  //       });
        
  //       html += '</tr>';
  //   });
    
  //   html += '</tbody>';
  //   html += '</table>';
  //   html += '</div>';
        
  //   html += `<input type="hidden" id="selected_periods_data" name="selected_periods_data" value="">`;
    
  //   $('#timetable-matrix-content').html(html);

  //   showActionButtons();
    
  //   setupCheckboxEvents();
  // }

  function renderTimetableMatrix(template, periods, activeDays) {
    console.log('=== RENDER TIMETABLE START ===');
    
    let html = '<div class="table-responsive">';
    html += '<table class="table table-bordered timetable-matrix">';
    html += '<thead>';
    html += '<tr>';
    html += '<th class="timetable-header">Day/Period</th>';
    
    periods.forEach(period => {
        html += `<th class="period-cell">
                    <div>${period.name}</div>
                    <div class="period-time"><small>${period.start_time} - ${period.end_time}</small></div>
                 </th>`;
    });
    
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';
    
    Object.entries(activeDays).forEach(([dayCode, dayName]) => {
        html += '<tr>';
        html += `<td class="day-header">${dayName}</td>`;
        
        periods.forEach(period => {
            const checkboxId = `period_${period.id}_day_${dayCode}`;
            const checkboxName = `schedule[${dayCode}][${period.id}]`;
            
            html += `<td class="checkbox-cell" style="cursor: pointer; background: #f8f9fa;">`;
            html += `<div class="form-check d-flex justify-content-center">`;
            html += `<input type="checkbox" 
                           class="form-check-input period-checkbox" 
                           id="${checkboxId}" 
                           name="${checkboxName}" 
                           value="1"
                           data-day="${dayCode}"
                           data-period-id="${period.id}"
                           data-period-name="${period.name}"
                           data-day-name="${dayName}"
                           data-time="${period.start_time}-${period.end_time}"
                           style="width: 20px; height: 20px; cursor: pointer;">`;
            html += `<label class="form-check-label visually-hidden" for="${checkboxId}">Schedule ${period.name} on ${dayName}</label>`;
            html += `</div>`;
            html += `</td>`;
        });
        
        html += '</tr>';
    });
    
    html += '</tbody>';
    html += '</table>';
    html += '</div>';
    
    // Add a selection counter
    
    $('#timetable-matrix-content').html(html);
    
    // Show the matrix container
    $('#timetable-matrix-container').removeClass('d-none');
    
    // Initialize with a small delay to ensure DOM is ready
    setTimeout(function() {
        console.log('Initializing checkbox events...');
        
        // Initialize the hidden field
        $('#selected_periods_data').val('[]');
        
        // Setup checkbox events
        setupCheckboxEvents();
        
        // Show action buttons
        showActionButtons();
        
        console.log('=== RENDER TIMETABLE END ===');
        console.log('Total checkboxes:', $('.period-checkbox').length);
    }, 100);
  }

  function showActionButtons() {
    const actionButtonsHtml = `
        <div class="row mb-2" id="action-buttons">
            <div class="col-12">
                <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
                    Save Timetable
                </button>
                <a href="${ajaxUrl}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
            </div>
        </div>
    `;
    
    $('#action-buttons-placeholder').html(actionButtonsHtml);
}

// Setup checkbox events
  // function setupCheckboxEvents() {
  //     // Select all checkboxes
  //     $('#select-all-checkboxes').on('click', function() {
  //         $('.period-checkbox').prop('checked', true).trigger('change');
  //         updateSelectedPeriodsData();
  //     });
      
  //     // Deselect all checkboxes
  //     $('#deselect-all-checkboxes').on('click', function() {
  //         $('.period-checkbox').prop('checked', false).trigger('change');
  //         updateSelectedPeriodsData();
  //     });
      
  //     // Individual checkbox change
  //     $('.period-checkbox').on('change', function() {
  //         updateSelectedPeriodsData();
  //     });
  // }

  function setupCheckboxEvents() {
    console.log('Setting up checkbox events...');
    console.log('Found', $('.period-checkbox').length, 'checkboxes');
    
    // Use event delegation since checkboxes are dynamically created
    $(document).off('change', '.period-checkbox').on('change', '.period-checkbox', function() {
        console.log('Checkbox changed:', $(this).is(':checked'), $(this).data());
        updateSelectedPeriodsData();
    });
    
    // Update initial count
    updateSelectedPeriodsData();
  }

  // function updateSelectedPeriodsData() {
  //   const selectedPeriods = [];
    
  //   $('.period-checkbox:checked').each(function() {
  //       const dayCode = $(this).data('day');
  //       const periodId = $(this).data('period-id');
  //       const periodName = $(this).data('period-name');
  //       const dayName = $(this).data('day-name');
  //       const timeRange = $(this).data('time');
        
  //       selectedPeriods.push({
  //           day_code: dayCode,
  //           day_name: dayName,
  //           period_id: periodId,
  //           period_name: periodName,
  //           time_range: timeRange
  //       });
  //   });
    
  //   $('#selected_periods_data').val(JSON.stringify(selectedPeriods));
  // }

  function updateSelectedPeriodsData() {
    const selectedPeriods = [];
    
    $('.period-checkbox:checked').each(function() {
        const dayCode = $(this).data('day');
        const periodId = $(this).data('period-id');
        const periodName = $(this).data('period-name');
        const dayName = $(this).data('day-name');
        const timeRange = $(this).data('time');
        
        selectedPeriods.push({
            day_code: dayCode,
            day_name: dayName,
            period_id: periodId,
            period_name: periodName,
            time_range: timeRange
        });
    });
    
    // Update hidden field
    const jsonData = JSON.stringify(selectedPeriods);
    $('#selected_periods_data').val(jsonData);
    
    // Update counter display
    const count = selectedPeriods.length;
    $('#selected-count').text(count);
    
    // Change color based on selection
    if (count > 0) {
        $('#selection-counter').removeClass('alert-warning').addClass('alert-success');
    } else {
        $('#selection-counter').removeClass('alert-success').addClass('alert-warning');
    }
    
    console.log('Updated selected periods:', count, 'items');
    console.log('JSON data:', jsonData);
    
    return count;
  }

  function formatTime(timeString) {
    if (!timeString) return '';
    return timeString.substring(0, 5); 
  }

  checkNextButtonState();

  $('#course_id').on('change', function() {
    checkNextButtonState();
  });

  $('#term_id, #program_id, #university_program_id').on('change', function() {
    setTimeout(checkNextButtonState, 100);
  });

  function checkExistingMapping() {
    const termId = $('#term_id').val();
    const programId = $('#program_id').val();
    const universityProgramId = $('#university_program_id').val();
    
    if (!termId || !programId || !universityProgramId) {
        return;
    }
    
    $.ajax({
        url: checkExistingMappingUrl,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            term_id: termId,
            program_id: programId,
            university_program_id: universityProgramId
        },
        success: function(response) {
            if (response.success && response.exists) {
                handleExistingMapping(response.mapping);
            } else {
                handleNoExistingMapping();
            }
        },
        error: function() {
            handleNoExistingMapping();
        }
    });
}

  function handleExistingMapping(mapping) {
    // Set the template ID WITHOUT triggering change event
    $('#routine_tamplate_header_id').val(mapping.template_id);
    
    // Hide template selection if there are multiple templates
    if (templateCount > 1) {
        $('#routine_tamplate_header_id').closest('.col-md-4').addClass('d-none');
    }
    
    // Load matrix immediately if in template section
    if ($('#template-section').is(':visible')) {
        setTimeout(() => loadTemplateMatrix(mapping.template_id), 300);
    }
  }

  function handleNoExistingMapping() {    
    if (templateCount > 1) {
        $('#routine_tamplate_header_id').closest('.col-md-4').removeClass('d-none');
    }
  }

  $('#next-btn').on('click', function(e) {
    e.preventDefault();
    
    if ($(this).hasClass('disabled')) {
        return false;
    }

    if (templateCount === 0) {
        toastr.error('No timetable templates available. Please create a template first.');
        return false;
    }
    
    // Get current selections
    const termId = $('#term_id').val();
    const programId = $('#program_id').val();
    const universityProgramId = $('#university_program_id').val();
    
    $.ajax({
        url: checkExistingMappingUrl,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            term_id: termId,
            program_id: programId,
            university_program_id: universityProgramId
        },
        success: function(response) {
            $('#next-btn').html('Next').prop('disabled', false);
            
            // Always show template section
            $('#template-section').removeClass('d-none');
            $('#action-buttons').removeClass('d-none');
            
            if (response.success && response.exists) {
                // Handle existing mapping
                handleExistingMapping(response.mapping);
                
                // Load matrix immediately
                setTimeout(() => loadTemplateMatrix(response.mapping.template_id), 300);
            } else {
                // No existing mapping
                handleNoExistingMapping();
                
                // If single template, load matrix immediately
                if (templateCount === 1) {
                    const templateId = $('#routine_tamplate_header_id').val();
                    setTimeout(() => loadTemplateMatrix(templateId), 300);
                }
            }
        },
        error: function() {
            $('#next-btn').html('Next').prop('disabled', false);
            toastr.error('Error checking for existing mapping. Please try again.');
            
            // Still show template section on error
            $('#template-section').removeClass('d-none');
            $('#action-buttons').removeClass('d-none');
            
            // Try to proceed with single template if available
            if (templateCount === 1) {
                const templateId = $('#routine_tamplate_header_id').val();
                setTimeout(() => loadTemplateMatrix(templateId), 300);
            }
        }
    });
  });

  $('#term_id, #program_id, #university_program_id').on('change', function() {
    setTimeout(() => {
        checkExistingMapping();
        checkNextButtonState();
    }, 300);
  });

  $('#routine_tamplate_header_id').on('change', function() {
    const templateId = $(this).val();
    
    if (window.lastProcessedTemplateId === templateId) {
        return;
    }
    window.lastProcessedTemplateId = templateId;
    
    if (!templateId) {
        $('#timetable-matrix-container').addClass('d-none');
        $('#timetable-matrix-content').html('');
        return;
    }
    
    const termId = $('#term_id').val();
    const programId = $('#program_id').val();
    const universityProgramId = $('#university_program_id').val();
    
    if (termId && programId && universityProgramId) {
        $.ajax({
            url: checkExistingMappingUrl,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                term_id: termId,
                program_id: programId,
                university_program_id: universityProgramId
            },
            success: function(response) {
                if (response.success && response.exists) {
                    if (response.mapping.template_id != templateId) {
                        toastr.warning('A mapping already exists for this combination. Using existing template.');
                        $('#routine_tamplate_header_id').val(response.mapping.template_id);
                        handleExistingMapping(response.mapping);
                        loadTemplateMatrix(response.mapping.template_id);
                    } else {
                        loadTemplateMatrix(templateId);
                    }
                } else {
                    loadTemplateMatrix(templateId);
                }
            },
            error: function() {
                loadTemplateMatrix(templateId);
            }
        });
    } else {
        loadTemplateMatrix(templateId);
    }
  });

  function showActionButtons() {
    if ($('#action-buttons').hasClass('d-none')) {
        $('#action-buttons').removeClass('d-none');
    }
  }

  $('#start_date, #end_date').on('change', function() {
    const templateId = templateCount === 1 
      ? $('#routine_tamplate_header_id').val() 
      : $('#routine_tamplate_header_id').val();
    
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    
    if (templateId && startDate) {
      loadTemplateMatrix(templateId);
    }
  });

  if($('#term_id').val()) {
    $('#term_id').change();
  }

  $('input[name="allow_for_all_sections"]').on('change', function (e) {
    var afas = $('input[name="allow_for_all_sections"]:checked').val();
    (afas=='y') ? ($('#section_id').prop("disabled", true),$('#section_id').val([]).change(),$('#section_id').removeAttr('required')) : ($('#section_id').prop("disabled", false),$('#section_id').attr('required','required'));  
    (afas=='y') ? ($('#group_id').prop("disabled", true)) : ($('#group_id').prop("disabled", false));   
  })

  $('#section_id').on('change', function () {
    var Section_selected = $(this).val(); 
    if (Section_selected && Section_selected.length > 1) {
        $('#group_id').prop('disabled', true).val(null).trigger('change');
    } else {
        $('#group_id').prop('disabled', false);
    }
  });

  $('input[name="class_mode"]').on('change', function (e) {
    var cm = $('input[name="class_mode"]:checked').val();
    (cm=='on') ? ($(".online-fields").removeClass('d-none'),$('.offline-fields').addClass('d-none')) : ($(".online-fields").addClass('d-none'),$('.offline-fields').removeClass('d-none'));
    var op = $('input[name="online_platform"]:checked').val();
    (cm=='on' && op=='3') ? $(".custom-platform").removeClass('d-none') : $(".custom-platform").addClass('d-none');  
  })

  $('input[name="online_platform"]').on('change', function (e) {
    var op = $('input[name="online_platform"]:checked').val();
    (op=='3') ? $(".custom-platform").removeClass('d-none') : $(".custom-platform").addClass('d-none');  
  })

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadDatePicker();
  loadTimePicker();
  loadTimePicker24format();

  // $.validator.setDefaults({
  //   submitHandler: function(form, event) {
  //       if(event) event.preventDefault();

  //       var $submitBtn = $(form).find('button[type="submit"]');
        
  //       // Check if timetable is loaded
  //       if ($('#timetable-matrix-content').is(':empty')) {
  //           $submitBtn.prop('disabled', false).html('Save');
  //           Swal.fire({
  //               title: 'Timetable Not Loaded',
  //               text: 'Please click the Next button first to load the timetable template.',
  //               icon: 'warning',
  //               confirmButtonText: 'OK'
  //           });
  //           return false;
  //       }
        
  //       // Make sure selected periods data is populated
  //       updateSelectedPeriodsData();
        
  //       const selectedPeriodsData = $('#selected_periods_data').val();
  //       const selectedPeriods = JSON.parse(selectedPeriodsData || '[]');
        
  //       // Validate that at least one checkbox is selected
  //       if (selectedPeriods.length === 0) {
  //         $submitBtn.prop('disabled', false).html('Save');
  //         Swal.fire({
  //           title: 'Selection Required',
  //           text: 'Please select at least one time slot from the timetable.',
  //           icon: 'warning',
  //           confirmButtonText: 'OK'
  //         });
  //         return false;
  //       }
        
        
  //       // Validate that selected periods data is not empty
  //       // if (!selectedPeriodsData || selectedPeriodsData === '[]') {
  //       //     Swal.fire({
  //       //         title: 'Selection Required',
  //       //         text: 'Please select at least one time slot from the timetable.',
  //       //         icon: 'warning',
  //       //         confirmButtonText: 'OK',
  //       //         customClass: {
  //       //             confirmButton: 'btn btn-primary'
  //       //         }
  //       //     });
  //       //     return false;
  //       // }
        
  //       $submitBtn.prop('disabled', true).html('Creating Timetable...');
        
  //       var formData = new FormData(form);
  //       var actionUrl = $(form).attr('data-action');
        
  //       if(!actionUrl) {
  //           console.error('Form action URL not defined');
  //           $submitBtn.prop('disabled', false).html('Save');
  //           return false;
  //       }
        
  //       $.ajax({
  //           url: actionUrl,
  //           type: 'POST',
  //           data: formData,
  //           processData: false,
  //           contentType: false,
  //           success: function(response) {
  //               $submitBtn.prop('disabled', false).html('Save');
                
  //               if (response.success) {
  //                   let message = response.message || 'Timetable created successfully';
                    
  //                   Swal.fire({
  //                       title: 'Success!',
  //                       html: message.replace(/\n/g, '<br>'),
  //                       icon: 'success',
  //                       confirmButtonText: 'OK',
  //                       customClass: {
  //                           confirmButton: 'btn btn-primary'
  //                       }
  //                   }).then((result) => {
  //                       if (result.isConfirmed) {
  //                           window.location.href = response.redirect_url || ajaxUrl;
  //                       }
  //                   });
  //               } else {
  //                   Swal.fire({
  //                       title: 'Error!',
  //                       text: response.message || 'Something went wrong',
  //                       icon: 'error',
  //                       confirmButtonText: 'OK',
  //                       customClass: {
  //                           confirmButton: 'btn btn-primary'
  //                       }
  //                   });
  //               }
  //           },
  //           error: function(xhr) {
  //               $('button[type="submit"]').prop('disabled', false).html('Save');
                
  //               if (xhr.status === 422) {
  //                   var errors = xhr.responseJSON.errors;
  //                   var errorMessages = [];
                    
  //                   $.each(errors, function(key, value) {
  //                       if (key === 'selected_periods_data') {
  //                           errorMessages.push('Please select at least one time slot from the timetable.');
  //                       } else {
  //                           errorMessages.push(value[0]);
  //                       }
  //                   });
                    
  //                   Swal.fire({
  //                       title: 'Validation Error!',
  //                       html: errorMessages.join('<br>'),
  //                       icon: 'error',
  //                       confirmButtonText: 'OK',
  //                       customClass: {
  //                           confirmButton: 'btn btn-primary'
  //                       }
  //                   });
  //               } else {
  //                   Swal.fire({
  //                       title: 'Error!',
  //                       text: 'Something went wrong. Please try again.',
  //                       icon: 'error',
  //                       confirmButtonText: 'OK',
  //                       customClass: {
  //                           confirmButton: 'btn btn-primary'
  //                       }
  //                   });
  //               }
  //           }
  //       });
  //       return false;
  //   }
  // });
  
    $.validator.setDefaults({
      submitHandler: function(form, event) {
        if(event) event.preventDefault();
        
        console.log('=== FORM SUBMISSION VALIDATION ===');
        
        var $submitBtn = $(form).find('button[type="submit"]');
        var $form = $(form);
        
        // Check 1: Is timetable loaded?
        if ($('#timetable-matrix-container').hasClass('d-none') || 
            $('#timetable-matrix-content').is(':empty')) {
            console.log('ERROR: Timetable not loaded or empty');
            $submitBtn.prop('disabled', false).html('Save');
            Swal.fire({
                title: 'Timetable Not Loaded',
                text: 'Please click the Next button first to load the timetable template.',
                icon: 'warning',
                confirmButtonText: 'OK',
                customClass: { confirmButton: 'btn btn-primary' }
            });
            return false;
        }
        
        // Check 2: Force update selected periods data
        updateSelectedPeriodsData();
        
        // Check 3: Get the actual data
        const selectedPeriodsData = $('#selected_periods_data').val();
        console.log('Selected periods data from hidden field:', selectedPeriodsData);
        
        // Parse the JSON
        let selectedPeriods = [];
        try {
            selectedPeriods = JSON.parse(selectedPeriodsData || '[]');
        } catch (e) {
            console.error('Error parsing JSON:', e);
            selectedPeriods = [];
        }
        
        console.log('Parsed selected periods:', selectedPeriods);
        console.log('Selected count:', selectedPeriods.length);
        
        // Check 4: Validate selection
        if (selectedPeriods.length === 0) {
            console.log('VALIDATION FAILED: No time slots selected');
            $submitBtn.prop('disabled', false).html('Save');
            Swal.fire({
                title: 'Selection Required',
                text: 'Please select at least one time slot from the timetable.',
                icon: 'warning',
                confirmButtonText: 'OK',
                customClass: { confirmButton: 'btn btn-primary' }
            });
            return false;
        }
        
        console.log('VALIDATION PASSED: Proceeding with form submission');
        
        // Only disable button after validation passes
        $submitBtn.prop('disabled', true).html('Creating Timetable...');
        
        // Check if form is already being submitted
        if ($form.data('submitting')) {
            console.log('Form already submitting, skipping');
            return false;
        }
        $form.data('submitting', true);
        
        var formData = new FormData(form);
        var actionUrl = $form.attr('data-action');
        
        // Debug: Log what's in formData
        console.log('FormData contents:');
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        if(!actionUrl) {
            console.error('Form action URL not defined');
            $submitBtn.prop('disabled', false).html('Save');
            $form.data('submitting', false);
            return false;
        }
        
        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('AJAX Success:', response);
                $submitBtn.prop('disabled', false).html('Save');
                $form.data('submitting', false);
                
                if (response.success) {
                    let message = response.message || 'Timetable created successfully';
                    
                    if (response.warnings && response.warnings.length > 0) {
                        message += '\n\nSome issues occurred:';
                        response.warnings.forEach(warning => {
                            message += '\n• ' + warning;
                        });
                    }
                    
                    Swal.fire({
                        title: 'Success!',
                        html: message.replace(/\n/g, '<br>'),
                        icon: 'success',
                        confirmButtonText: 'OK',
                        customClass: { confirmButton: 'btn btn-primary' }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = response.redirect_url || ajaxUrl;
                        }
                    });
                } else {
                    // ADD THIS: Handle success: false responses
                    Swal.fire({
                        title: 'Error!',
                        html: (response.message || 'Something went wrong').replace(/\n/g, '<br>'),
                        icon: 'error',
                        confirmButtonText: 'OK',
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                }
            },
            error: function(xhr) {
                console.error('AJAX Error:', xhr);
                $submitBtn.prop('disabled', false).html('Save');
                $form.data('submitting', false);
                
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    console.log('Validation errors:', errors);
                    
                    var errorMessages = [];
                    
                    $.each(errors, function(key, value) {
                        if (key === 'selected_periods_data') {
                            errorMessages.push('Please select at least one time slot from the timetable.');
                        } else {
                            errorMessages.push(value[0]);
                        }
                    });
                    
                    Swal.fire({
                        title: 'Validation Error!',
                        html: errorMessages.join('<br>'),
                        icon: 'error',
                        confirmButtonText: 'OK',
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                } else {
                    // ADD THIS: Handle other error responses with message
                    var errorMessage = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    Swal.fire({
                        title: 'Error!',
                        html: errorMessage.replace(/\n/g, '<br>'),
                        icon: 'error',
                        confirmButtonText: 'OK',
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                }
            }
        });
        
        return false;
    }
  });
  
  $('#validation-form').validate({
    rules: {
      term_id: {
        required: true,
      },
      program_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
      instructor_id: {
        required: true,
      },
      class_mode: {
        required: true,
      },
      start_date: {
        required: true,
      },
      begin_at: {
        required: true,
      },
      duration: {
        required: true
      },
      program_id:{
        required:true
      },
    },
    messages: {
      term_id: {
        required: "Please choose a Term",
      },
      program_id: {
        required: "Please choose a program",
      },
      course_id: {
        required: "Please choose a course",
      },
      section_id: {
        required: "Please choose atleast one section",
      },
      instructor_id: {
        required: "Please choose one teacher",
      },
      class_mode: {
        required: "Please choose a class mode (online/offline)",
      },
      start_date: {
        required: "Please enter start date",
      },
      begin_at: {
        required: "Please enter start time",
      },
      duration: {
        required: "Please enter duration",
      },
      program_id:{
        required: "Please Select semester"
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