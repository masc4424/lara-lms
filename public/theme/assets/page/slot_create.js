'use strict';
var totalSlots = $('.slot-item').length;
window.onload = (function () {
    loadSelect2();
    loadDatePicker();
    loadTimePicker();
    loadTimePicker24format();

    // Initialize jQuery Validation on the form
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
            $submitBtn.prop('disabled', true).html('Saving...');
            
            var formData = new FormData(form);
            var actionUrl = $(form).attr('data-action');
            
            if(!actionUrl) {
                console.error('Form action URL not defined');
                $submitBtn.prop('disabled', false).html('Save');
                return false;
            }
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $submitBtn.prop('disabled', false).html('Save');
                    
                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message || 'Timetable template created successfully',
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
                    $submitBtn.prop('disabled', false).html('Save');
                    
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];
                        
                        $.each(errors, function(key, value) {
                            // Handle array field errors (e.g., start_time.0, period_name.1, duration.2)
                            var match = key.match(/^(period_name|start_time|duration)\.(\d+)$/);
                            
                            if (match) {
                                var fieldName = match[1].replace(/_/g, ' ').replace(/\b\w/g, function(l){ return l.toUpperCase() });
                                var rowNum = parseInt(match[2]) + 1;
                                errorMessages.push('Row ' + rowNum + ' (' + fieldName + '): ' + value[0]);
                            } else {
                                // Handle non-array field errors
                                errorMessages.push(value[0]);
                            }
                        });
                        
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
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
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