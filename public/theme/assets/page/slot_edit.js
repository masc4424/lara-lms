'use strict'; 
var totalSlots = $('.slot-item').length; 

$(document).ready(function() { 
    loadSelect2(); 
    loadDatePicker(); 
    loadTimePicker(); 
    loadTimePicker24format(); 
 
    $('#validation-form').validate({ 
        rules: { 
            name: { 
                required: true 
            } 
        }, 
        messages: { 
            name: { 
                required: "Please enter a timetable name" 
            } 
        }, 
        errorElement: 'span', 
        errorPlacement: function (error, element) { 
            error.addClass('invalid-feedback'); 
            element.closest('.mb-3').append(error); 
        }, 
        highlight: function (element, errorClass, validClass) { 
            $(element).addClass('is-invalid'); 
        }, 
        unhighlight: function (element, errorClass, validClass) { 
            $(element).removeClass('is-invalid'); 
        }, 
        submitHandler: function(form, event) { 
            if(event) event.preventDefault(); 
             
            var $submitBtn = $(form).find('button[type="submit"]'); 
            $submitBtn.prop('disabled', true).html('Update'); 
             
            // Get the CSRF token from the meta tag
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            if (!csrfToken) {
                // Fallback to form input
                csrfToken = $('input[name="_token"]').val();
            }
            
            console.log('CSRF Token:', csrfToken ? 'Found' : 'NOT FOUND');
            
            // Create FormData properly
            var formData = new FormData(form);
            
            // Manually append CSRF token to FormData
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }
            
            var actionUrl = $(form).attr('data-action'); 
             
            if(!actionUrl) { 
                console.error('Form action URL not defined'); 
                $submitBtn.prop('disabled', false).html('Update'); 
                Swal.fire({ 
                    title: 'Error!', 
                    text: 'Form action URL is not defined', 
                    icon: 'error', 
                    confirmButtonText: 'OK' 
                });
                return false; 
            } 
             
            // Debug: Show what's in FormData
            console.log('Sending to:', actionUrl);
            for (var pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
            
            $.ajax({ 
                url: actionUrl, 
                type: 'POST',  
                data: formData, 
                processData: false, 
                contentType: false, 
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(response) { 
                    console.log('Success Response:', response);
                    $submitBtn.prop('disabled', false).html('Update'); 
                     
                    if (response.success) { 
                        Swal.fire({ 
                            title: 'Success!', 
                            text: response.message || 'Timetable template updated successfully', 
                            icon: 'success', 
                            confirmButtonText: 'OK', 
                            customClass: { 
                                confirmButton: 'btn btn-primary' 
                            } 
                        }).then((result) => { 
                            if (result.isConfirmed) { 
                                window.location.href = ajaxUrl; 
                            } 
                        }); 
                    } else { 
                        Swal.fire({ 
                            title: 'Error!', 
                            text: response.message || 'Something went wrong', 
                            icon: 'error', 
                            confirmButtonText: 'OK', 
                            customClass: { 
                                confirmButton: 'btn btn-primary' 
                            } 
                        }); 
                    } 
                }, 
                error: function(xhr) { 
                    console.log('Error Status:', xhr.status);
                    console.log('Error Response:', xhr.responseText);
                    
                    $submitBtn.prop('disabled', false).html('Update'); 
                     
                    if (xhr.status === 419) {
                        // CSRF token mismatch
                        Swal.fire({ 
                            title: 'Session Expired!', 
                            text: 'Your session has expired. Please refresh the page and try again.', 
                            icon: 'error', 
                            confirmButtonText: 'OK', 
                            customClass: { 
                                confirmButton: 'btn btn-primary' 
                            } 
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload();
                            }
                        });
                    } else if (xhr.status === 422) { 
                        var errors = xhr.responseJSON?.errors; 
                        var errorMessages = xhr.responseJSON?.error_messages || [];
                        
                        // If error_messages array is provided from server, use it
                        if (errorMessages.length > 0) {
                            Swal.fire({ 
                                title: 'Validation Error!', 
                                html: errorMessages.join('<br>'), 
                                icon: 'error', 
                                confirmButtonText: 'OK', 
                                customClass: { 
                                    confirmButton: 'btn btn-primary' 
                                } 
                            });
                        } else {
                            // Fallback to parsing errors object
                            var parsedErrors = []; 
                             
                            $.each(errors || {}, function(key, value) { 
                                var match = key.match(/^(period_name|start_time|duration)\.(\d+)$/); 
                                 
                                if (match) { 
                                    var fieldName = match[1].replace(/_/g, ' ').replace(/\b\w/g, function(l){ return l.toUpperCase() }); 
                                    var rowNum = parseInt(match[2]) + 1; 
                                    parsedErrors.push('Row ' + rowNum + ' (' + fieldName + '): ' + value[0]); 
                                } else { 
                                    parsedErrors.push(value[0]); 
                                } 
                            }); 
                             
                            Swal.fire({ 
                                title: 'Validation Error!', 
                                html: parsedErrors.join('<br>'), 
                                icon: 'error', 
                                confirmButtonText: 'OK', 
                                customClass: { 
                                    confirmButton: 'btn btn-primary' 
                                } 
                            });
                        }
                    } else if (xhr.status === 404) {
                        Swal.fire({ 
                            title: 'Not Found!', 
                            text: 'The timetable template you are trying to edit was not found.', 
                            icon: 'error', 
                            confirmButtonText: 'OK', 
                            customClass: { 
                                confirmButton: 'btn btn-primary' 
                            } 
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = ajaxUrl;
                            }
                        });
                    } else { 
                        // Try to parse error message
                        var errorMsg = 'Something went wrong. Please try again.';
                        try {
                            var jsonResponse = JSON.parse(xhr.responseText);
                            if (jsonResponse && jsonResponse.message) {
                                errorMsg = jsonResponse.message;
                            }
                        } catch (e) {
                            // Not JSON
                            if (xhr.responseText && xhr.responseText.length < 1000) {
                                errorMsg = xhr.responseText;
                            }
                        }
                        
                        Swal.fire({ 
                            title: 'Error ' + xhr.status + '!', 
                            text: errorMsg, 
                            icon: 'error', 
                            confirmButtonText: 'OK', 
                            customClass: { 
                                confirmButton: 'btn btn-primary' 
                            } 
                        }); 
                    } 
                } 
            }); 
            return false; 
        } 
    }); 
 
    $('#add-slot').on('click', function () {
        $.ajax({
            url: createSlot + '?index=' + totalSlots,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                const newItem = $(response.html)
                $('#evaluation-container').append(newItem);
                loadSelect2();
                loadDatePicker();
                loadTimePicker();
                loadTimePicker24format();

                totalSlots++;
            },
            error: function () {
                alert('Unable to add');
            }
        });
    });
    
    $(document).on('click', '.remove-row', function (e) {
        e.preventDefault();
        var $row = $(this).closest('.slot-item');
        $row.remove();
        totalSlots = $('.slot-item').length;
        
    });
});