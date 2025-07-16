
$(document).ready(function() {
  // Handle create/join zoom meeting click
  $(document).on('click', '.create-admin-zoom-meeting', function(e) {
      e.preventDefault();
      
      var invigilatorId = $(this).data('invigilator-id');
      var button = $(this);
      var originalContent = button.html();
      
      // Show loading state
      button.prop('disabled', true);
      button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Checking Meeting...</span>');
      
      // First check if meeting exists
      checkExistingMeeting(invigilatorId, button, originalContent);
  });

  function checkExistingMeeting(invigilatorId, button, originalContent) {
      $.ajax({
          url: checkZoomMeetingUrl,
          type: 'GET',
          data: {
              exam_slot_invigilator_id: invigilatorId
          },
          success: function(response) {
              if (response.success && response.meeting_exists) {
                  // Meeting exists, get meeting details and join
                  getMeetingDetailsAndJoin(invigilatorId, button, originalContent);
              } else {
                  // Meeting doesn't exist, create new one
                  createNewZoomMeeting(invigilatorId, button, originalContent);
              }
          },
          error: function(xhr, status, error) {
              // If check fails, try to create new meeting
              createNewZoomMeeting(invigilatorId, button, originalContent);
          }
      });
  }

  function createNewZoomMeeting(invigilatorId, button, originalContent) {
      button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Creating Meeting...</span>');
      
      $.ajax({
          url: createZoomMeetingUrl,
          type: 'POST',
          data: {
              exam_slot_invigilator_id: invigilatorId,
              _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
              if (response.success) {
                  // After creating meeting, get the details and join
                  getMeetingDetailsAndJoin(invigilatorId, button, originalContent);
              } else {
                  showErrorMessage(response.message || 'Failed to create meeting');
                  resetButton(button, originalContent);
              }
          },
          error: function(xhr, status, error) {
              var errorMessage = 'An error occurred while creating the meeting.';
              if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMessage = xhr.responseJSON.message;
              } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                  errorMessage = Object.values(xhr.responseJSON.errors).join(', ');
              }
              showErrorMessage(errorMessage);
              resetButton(button, originalContent);
          }
      });
  }

  // Simplified function - directly get meeting details and open meeting
  function getMeetingDetailsAndJoin(invigilatorId, button, originalContent) {
      button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Preparing Meeting...</span>');
      
      $.ajax({
          url: getExamMeetingDetails,
          type: "POST",
          data: { 
              exam_slot_invigilator_id: invigilatorId,
              _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
              if (response.success && response.meeting_url) {
                  // Open the meeting URL directly - no session dependencies
                  window.open(response.meeting_url, "_blank");
                  showSuccessMessage('Meeting ready! Opening Zoom...');
                  resetButton(button, originalContent);
              } else {
                  showErrorMessage(response.message || 'Failed to prepare meeting');
                  resetButton(button, originalContent);
              }
          },
          error: function(xhr, status, error) {
              console.log("Error preparing meeting:", xhr.responseJSON);
              var errorMessage = 'Failed to prepare meeting session';
              if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMessage = xhr.responseJSON.message;
              }
              showErrorMessage(errorMessage);
              resetButton(button, originalContent);
          }
      });
  }

  function resetButton(button, originalContent) {
      button.prop('disabled', false);
      button.html(originalContent);
      button.removeClass('btn-success').addClass('text-decoration-none');
  }

  function showSuccessMessage(message) {
      if (typeof toastr !== 'undefined') {
          toastr.success(message);
      } else {
          var html = '<div class="alert alert-success alert-dismissible fade show" role="alert">';
          html += '<strong>Success!</strong> ' + message;
          html += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
          html += '</div>';
          
          $('.content-wrapper').prepend(html);
          setTimeout(function() {
              $('.alert-success').fadeOut();
          }, 5000);
      }
  }

  function showErrorMessage(message) {
      if (typeof toastr !== 'undefined') {
          toastr.error(message);
      } else {
          var html = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
          html += '<strong>Error!</strong> ' + message;
          html += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
          html += '</div>';
          
          $('.content-wrapper').prepend(html);
          setTimeout(function() {
              $('.alert-danger').fadeOut();
          }, 5000);
      }
  }

    var dt_ajax_table = '.datatables-ajax';
    var initializedTables = {};

    $(dt_ajax_table).each(function () {
        var invigilatorId = $(this).data('invigilator-id');
        if (invigilatorId) {
            initializeDataTable(this);
        }
    });

    function loadSlotsByFilter(filter) {
        $('#loading-indicator').removeClass('d-none');
        $('#exam-slots-container').addClass('d-none');
        $('#no-data-message').addClass('d-none');
        
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            data: {
                tab_filter: filter
            },
            success: function(response) {
                $('#loading-indicator').addClass('d-none');
                
                // Check if response has data
                if (response.hasData === false || (response.html && response.html.trim() === '')) {
                    // Show no data message
                    var message = response.message || 'No exam slots found for the selected filter.';
                    $('#no-data-message').html(
                        '<div class="text-center py-5">' +
                            '<div class="mb-3">' +
                                '<i class="ti ti-calendar-off ti-3x text-muted"></i>' +
                            '</div>' +
                            '<h5 class="text-muted">' + message + '</h5>' +
                            '<p class="text-muted">Please try selecting a different filter or check back later.</p>' +
                        '</div>'
                    ).removeClass('d-none');
                    $('#exam-slots-container').addClass('d-none');
                } else if (response.html && response.html.trim() !== '') {
                    // Show data
                    $('#exam-slots-container').html(response.html).removeClass('d-none');
                    $('#no-data-message').addClass('d-none');
                    
                    // Reset initialized tables tracking
                    initializedTables = {};
                    
                    // Initialize DataTable for the first accordion (which should be open)
                    setTimeout(function() {
                        $('.accordion-collapse.show').each(function() {
                            var table = $(this).find('.datatables-ajax');
                            if (table.length > 0) {
                                initializeDataTable(table[0]);
                            }
                        });
                    }, 100); // Small delay to ensure DOM is ready
                    
                    // Add event listener for when accordions are opened
                    $('.accordion-collapse').off('shown.bs.collapse').on('shown.bs.collapse', function() {
                        var table = $(this).find('.datatables-ajax');
                        if (table.length > 0) {
                            initializeDataTable(table[0]);
                        }
                    });
                } else {
                    // Fallback no data message
                    $('#no-data-message').html(
                        '<div class="text-center py-5">' +
                            '<div class="mb-3">' +
                                '<i class="ti ti-calendar-off ti-3x text-muted"></i>' +
                            '</div>' +
                            '<h5 class="text-muted">No exam slots found</h5>' +
                            '<p class="text-muted">There are no exam slots available for the selected filter.</p>' +
                        '</div>'
                    ).removeClass('d-none');
                    $('#exam-slots-container').addClass('d-none');
                }
            },
            error: function(xhr, status, error) {
                $('#loading-indicator').addClass('d-none');
                $('#exam-slots-container').removeClass('d-none');
                console.error('Error loading slots:', error);
                
                // Show error message
                toastr.error('Failed to load exam slots. Please try again.');
                
                // Also show error in the no-data-message div
                $('#no-data-message').html(
                    '<div class="text-center py-5">' +
                        '<div class="mb-3">' +
                            '<i class="ti ti-alert-triangle ti-3x text-danger"></i>' +
                        '</div>' +
                        '<h5 class="text-danger">Error Loading Data</h5>' +
                        '<p class="text-muted">Failed to load exam slots. Please refresh the page and try again.</p>' +
                        '<button class="btn btn-primary" onclick="loadSlotsByFilter(\'' + filter + '\')">Retry</button>' +
                    '</div>'
                ).removeClass('d-none');
            }
        });
    }

    // Handle tab changes
    $('#examTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var filter = $(e.target).data('filter');
        currentFilter = filter;
        loadSlotsByFilter(filter);
    });

    // Load initial data
    loadSlotsByFilter('today');

    function initializeDataTable(tableElement) {
        var invigilatorId = $(tableElement).data('invigilator-id');
            
        // Check if table is already initialized
        if (initializedTables[invigilatorId]) {
            return;
        }
        
        // Check if DataTable is already initialized on this element
        if ($.fn.DataTable.isDataTable(tableElement)) {
            return;
        }
            
        var config = {
            url: ajaxUrl + '?invigilator_id=' + invigilatorId,
            language: {
                searchPlaceholder: "Search " + (typeof page !== 'undefined' ? page.toLowerCase() : 'records') + " here",
                emptyTable: "No examinations found for this invigilator",
                zeroRecords: "No matching examinations found"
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
                        if (data && data.length > 50) {
                            return data.substr(0, 50) + '...';
                        } else {
                            return data || '';
                        }
                    }
                },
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
                        var $status_count = full['escalationRuploadcount'] || 0;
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
        
        // Initialize the DataTable
        try {
            loadDT($(tableElement), config);
            if (typeof loadSelect2 === 'function') {
                loadSelect2();
            }
            initializedTables[invigilatorId] = true;
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    }

    $(document).on('click', '.side_modal_open', function (event) {
        event.preventDefault();
        event.stopPropagation();

        var ajaxFormUrl = $(this).data('action');
        var invigilatorId = $(this).data('invigilator-id');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "get",
            url: ajaxFormUrl,
            data: {
                invigilator_id: invigilatorId
            },
            dataType: "json",
            beforeSend: function () {
                $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
            },
            success: function (data) {
                if (data.error) {
                    toastr.error(data.error);
                    $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
                } else {
                    $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
                    $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
                }
            },
            error: function () {
                toastr.error("Something went wrong! Please try again");
            }
        });
    });

});
