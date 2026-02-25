$(document).ready(function() {
    // Auto-load 'today' tab data on page load
    loadTabData('today', '#today-pane');
    
    // Handle create/join zoom meeting click
    $(document).on('click', '.create-zoom-meeting', function(e) {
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
                    // Meeting exists, store details and proceed
                    storeMeetingDetailsAndJoin(response.meeting_details, button, originalContent);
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
                    storeMeetingDetailsAndJoin(response, button, originalContent);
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

    function storeMeetingDetailsAndJoin(meetingDetails, button, originalContent) {
        // Get the invigilator ID from the button's data attribute
        var invigilatorId = button.data('invigilator-id');
        
        // Store meeting details in session
        $.ajax({
            url: getExamMeetingDetails,
            type: "POST",
            data: { 
                exam_slot_invigilator_id: invigilatorId,
                meeting_details: meetingDetails,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log("Meeting details stored in session");
                
                // Open zoom meeting
                window.open(zoomPage, "_blank");
                
                // Clear session after 2 minutes
                setTimeout(function() {
                    $.ajax({
                        url: clearZoomSession,
                        type: "GET",
                        success: function() {
                            console.log("Zoom session cleared");
                            resetButton(button, originalContent);
                        }
                    });
                }, 2 * 60 * 1000);
                
                showSuccessMessage('Meeting ready! Opening Zoom...');
            },
            error: function(error) {
                console.log("Error storing meeting details:", error.responseJSON);
                showErrorMessage('Failed to prepare meeting session');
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
        // Use your existing notification system or create alerts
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

    // Function to load tab data
    function loadTabData(filterType, targetPane) {
        // Show loading indicator
        var container = $(targetPane + ' #accordion-container');
        container.html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
        
        // Make AJAX request
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            data: {
                filter_type: filterType
            },
            success: function(response) {
                if (response.success) {
                    container.html(response.html);
                    
                    // Only initialize DataTables if there's actual data
                    if (response.has_data) {
                        // Reinitialize DataTables for the new accordions
                        container.find('.datatables-ajax').each(function() {
                            var table = $(this);
                            var slotId = table.data('slot-id');
                            
                            // Initialize DataTable for this slot
                            table.DataTable({
                                processing: true,
                                serverSide: true,
                                searching: false,
                                ajax: {
                                    url: ajaxUrl,
                                    data: function(d) {
                                        d.slot_id = slotId;
                                        d.exam_name = $('#exam_name').val();
                                        d.status = $('#status').val();
                                        d.sort_by = $('#sort_by').val();
                                    }
                                },
                                columns: [
                                    {data: 'name', name: 'name'},
                                    {data: 'no_of_students', name: 'no_of_students', className: 'text-center'},
                                    {data: 'is_active', name: 'is_active'},
                                    {data: 'duration', name: 'duration'},
                                    {data: 'marks', name: 'marks'},  
                                    {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
                                ],
                                columnDefs: [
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
                                    }
                                ],
                                order: [[0, 'desc']],
                                pageLength: 10,
                                responsive: true,
                                language: {
                                    paginate: {
                                        previous: '<i class="ti ti-chevron-left ti-xs"></i>',
                                        next: '<i class="ti ti-chevron-right ti-xs"></i>'
                                    }
                                }
                            });
                        });
                    }
                } else {
                    container.html('<div class="text-center py-5"><div class="mb-4"><i class="ti ti-alert-circle display-1 text-warning"></i></div><h4 class="text-muted mb-2">No Data Found</h4><p class="text-muted mb-0">No exam slots found for this filter.</p></div>');
                }
            },
            error: function(xhr, status, error) {
                container.html('<div class="text-center py-5"><div class="mb-4"><i class="ti ti-alert-triangle display-1 text-danger"></i></div><h4 class="text-danger mb-2">Error Loading Data</h4><p class="text-muted mb-0">Please try again or contact support if the issue persists.</p></div>');
            }
        });
    }

    // Handle tab switching
    $('#examTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var filterType = $(e.target).data('filter');
        var targetPane = $(e.target).attr('data-bs-target');
        
        // Load data for the selected tab
        loadTabData(filterType, targetPane);
    });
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