'use strict';

$(function () {
    const $submitBtn = $('.modal-footer button[type="submit"]');

    function calculateTotalMarks() {
        let total = 0;
        $('.marks-input').each(function () {
            const value = $(this).val();
            // Only add to total if the field has a value (including 0)
            if (value !== '' && value !== null && value !== undefined) {
                total += parseFloat(value) || 0;
            }
        });
        return total;
    }

    function updateCalculatedMarks() {
        const calculatedTotal = calculateTotalMarks();
        $('#calculatedMarks').text(calculatedTotal);

        // Only update totalMarksInput if it exists
        if ($('#totalMarksInput').length) {
            $('#totalMarksInput')
                .data('expected-score', calculatedTotal)
                .attr('data-expected-score', calculatedTotal);
        }

        // Run all validations to determine submit button state
        updateSubmitButtonState();
    }

    function validateTotalMarks() {
        // If totalMarksInput doesn't exist, return true (skip validation)
        if (!$('#totalMarksInput').length) {
            return true;
        }

        const calculatedTotal = calculateTotalMarks();
        const totalInput = parseFloat($('#totalMarksInput').val()) || 0;
        const maxTotal = parseFloat($('#totalMarks').text()) || 0;
        const expectedStudentScore = parseFloat($('#totalMarksInput').data('expected-score')) || 0;

        $('#totalMarksInput').removeClass('is-invalid is-valid');

        if (totalInput > maxTotal) {
            $('#totalMarksInput').addClass('is-invalid');
            return false;
        }

        if (calculatedTotal === totalInput && totalInput === expectedStudentScore) {
            $('#totalMarksInput').addClass('is-valid');
            return true;
        } else {
            $('#totalMarksInput').addClass('is-invalid');
            return false;
        }
    }

    function validateMarksInput() {
        let isValid = true;
        let errorMessages = [];
        let allSectionsComplete = true;

        $('.validation-message').hide().text('');
        $('.marks-input').removeClass('is-invalid');

        $('[data-section]').each(function () {
            const sectionDiv = $(this);
            const sectionName = sectionDiv.data('section');
            const maxAttempt = parseInt(sectionDiv.data('max-attempt'));

            if (!maxAttempt) return;

            const marksInputs = sectionDiv.find('.marks-input');
            let filledCount = 0;
            let invalidInputs = [];

            marksInputs.each(function () {
                const input = $(this);
                const value = input.val();
                const numericValue = parseFloat(value) || 0;
                const maxMarks = parseFloat(input.data('max-marks')) || 0;

                // Count as filled if value is not empty/null/undefined (including 0)
                if (value !== '' && value !== null && value !== undefined) {
                    filledCount++;
                    if (numericValue > maxMarks) {
                        invalidInputs.push(input);
                        input.addClass('is-invalid');
                    }
                }
            });

            // Check if filled count exceeds max attempt
            if (filledCount > maxAttempt) {
                isValid = false;
                const message = `Section "${sectionName}": Only ${maxAttempt} questions should have marks, but ${filledCount} questions have marks.`;
                errorMessages.push(message);
                sectionDiv.find('.validation-message').text(message).show();
                marksInputs.each(function () {
                    const inputValue = $(this).val();
                    if (inputValue !== '' && inputValue !== null && inputValue !== undefined) {
                        $(this).addClass('is-invalid');
                    }
                });
            }
            // UPDATED: Check if section is not complete (not exactly max-attempt filled)
            else if (filledCount !== maxAttempt) {
                allSectionsComplete = false;
                // If some marks are filled but not complete, it's not an error but not complete
                if (filledCount > 0) {
                    // Section partially filled - no error message but not complete
                } else {
                    // Section completely empty - not complete
                }
            }

            if (invalidInputs.length > 0) {
                isValid = false;
                invalidInputs.forEach(input => {
                    input.addClass('is-invalid');
                });
            }
        });

        // UPDATED: Only valid if no errors AND all sections are complete
        isValid = isValid && allSectionsComplete;

        return { isValid, errorMessages, allSectionsComplete };
    }

    // NEW: Centralized function to manage submit button state
    function updateSubmitButtonState() {
        const allEmpty = $('.marks-input').toArray().every(input => {
            const val = $(input).val();
            return val === '' || val === null || val === undefined;
        });

        if (allEmpty) {
            $submitBtn.addClass('disabled');
            return;
        }

        const marksValidation = validateMarksInput();
        // Only validate total marks if the input exists (when exam_method !== 'on')
        const totalValidation = $('#totalMarksInput').length ? validateTotalMarks() : true;
        
        // Check if any validation fails
        if (!marksValidation.isValid || !totalValidation) {
            $submitBtn.addClass('disabled');
        } else {
            $submitBtn.removeClass('disabled');
        }
    }

    $(document).on('input', '.marks-input', function () {
        const input = $(this);
        const value = input.val();
        const numericValue = parseFloat(value) || 0;
        const maxMarks = parseFloat(input.data('max-marks')) || 0;

        input.removeClass('is-invalid');

        // Only validate if there's a value entered
        if (value !== '' && value !== null && value !== undefined && numericValue > maxMarks) {
            input.addClass('is-invalid');
            input.attr('title', `Maximum marks allowed: ${maxMarks}`);
        } else {
            input.removeAttr('title');
        }

        updateCalculatedMarks();

        // FIXED: Run validation immediately instead of with delay
        // This ensures real-time validation of section limits
        clearTimeout(window.validationTimeout);
        window.validationTimeout = setTimeout(function () {
            updateSubmitButtonState();
        }, 300); // Reduced delay for better responsiveness
    });

    $(document).on('input change', '#totalMarksInput', function () {
        if (!$(this).length) return; // Skip if element doesn't exist
        
        const input = $(this);
        const enteredValue = parseFloat(input.val()) || 0;
        const expectedScore = parseFloat(input.data('expected-score')) || 0;

        input.removeClass('is-invalid is-valid');

        if (enteredValue > expectedScore) {
            input.addClass('is-invalid');
            input.attr('title', `You cannot enter more than ${expectedScore} marks.`);
        } else {
            input.removeClass('is-invalid');
            input.addClass('is-valid');
            input.removeAttr('title');
        }

        // FIXED: Use centralized function instead of individual validations
        updateSubmitButtonState();
    });

    $(document).on('submit', '#marksEditForm', function (e) {
        const marksValidation = validateMarksInput();
        const totalValidation = validateTotalMarks();
        const calculatedTotal = calculateTotalMarks();
        
        // Only check total marks validation if totalMarksInput exists
        let totalMarksValid = true;
        let totalInputValid = true;
        let expectedScoreValid = true;
        
        if ($('#totalMarksInput').length) {
            const totalInput = parseFloat($('#totalMarksInput').val()) || 0;
            const expectedScore = parseFloat($('#totalMarksInput').data('expected-score')) || 0;
            
            totalInputValid = calculatedTotal === totalInput;
            expectedScoreValid = totalInput === expectedScore;
        }

        // UPDATED: Check if all sections are complete
        if (!marksValidation.isValid || !totalValidation || !totalInputValid || !expectedScoreValid) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            $('#marksEditForm .alert-danger').remove();

            let errorHtml = '<div class="alert alert-danger"><strong>Validation Errors:</strong><ul class="mb-0 mt-2">';

            marksValidation.errorMessages.forEach(message => {
                errorHtml += `<li>${message}</li>`;
            });

            // Add error for incomplete sections
            if (!marksValidation.allSectionsComplete) {
                errorHtml += `<li>All sections must have exactly their maximum attempt number of questions filled with marks.</li>`;
            }

            // Only add total marks errors if totalMarksInput exists
            if ($('#totalMarksInput').length) {
                const totalInput = parseFloat($('#totalMarksInput').val()) || 0;
                const expectedScore = parseFloat($('#totalMarksInput').data('expected-score')) || 0;
                
                if (!totalInputValid) {
                    errorHtml += `<li>Total marks (${totalInput}) must match calculated marks (${calculatedTotal})</li>`;
                }
                if (!expectedScoreValid) {
                    errorHtml += `<li>Total marks (${totalInput}) must match expected score (${expectedScore})</li>`;
                }
            }

            errorHtml += '</ul></div>';
            $('#marksEditForm').prepend(errorHtml);
            $('#marksEditForm')[0].scrollIntoView({ behavior: 'smooth' });

            $submitBtn.addClass('disabled');
            return false;
        }

        $('#marksEditForm .alert-danger').remove();
        $submitBtn.removeClass('disabled');
        return true;
    });

    function highlightFilledQuestions(sectionName) {
        const section = $(`[data-section="${sectionName}"]`);
        const inputs = section.find('.marks-input');

        inputs.each(function () {
            const input = $(this);
            const value = input.val();
            const questionDiv = input.closest('.col');

            // Highlight if input has any value (including 0) and is not empty
            if (value !== '' && value !== null && value !== undefined) {
                questionDiv.addClass('border-primary bg-light');
            } else {
                questionDiv.removeClass('border-primary bg-light');
            }
        });
    }

    $(document).on('input', '.marks-input', function () {
        const sectionName = $(this).data('section');
        highlightFilledQuestions(sectionName);
    });

    $('.marks-input').each(function () {
        const sectionName = $(this).data('section');
        highlightFilledQuestions(sectionName);
    });

    updateCalculatedMarks();

    $(document).on('keypress', '.marks-input, #totalMarksInput', function (e) {
        // Only apply to existing elements
        if ($(this).attr('id') === 'totalMarksInput' && !$('#totalMarksInput').length) return;
        
        const charCode = e.which || e.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
            e.preventDefault();
            return false;
        }
        if (charCode === 46 && $(this).val().indexOf('.') !== -1) {
            e.preventDefault();
            return false;
        }
    });

    $(document).on('blur', '.marks-input, #totalMarksInput', function () {
        const value = parseFloat($(this).val());
        if (value < 0) {
            $(this).val(0);
            if ($(this).hasClass('marks-input')) {
                updateCalculatedMarks();
            } else if ($(this).attr('id') === 'totalMarksInput' && $('#totalMarksInput').length) {
                updateSubmitButtonState();
            }
        }
    });

    $(document).on('click', '#view-question', function(e) {
        e.preventDefault();      // prevent accordion toggle
        e.stopPropagation();     // stop bubbling up to accordion
        window.open($(this).attr('href'), '_blank'); // open in new tab
    });

    // Save Scrutinizer Marks
    $(document).on('click', '.save-scrutinizer-marks', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const originalText = button.html();
        const topsheetId = button.data('topsheet-id');
        
        // Validate topsheet ID
        if (!topsheetId) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Topsheet ID not found');
            } else {
                alert('Topsheet ID not found');
            }
            return;
        }
        
        // Disable button and show loading state
        button.prop('disabled', true).html('<i class="ti ti-loader ti-spin me-1"></i>Saving Scrutinizer Marks...');
        
        // Collect marks data from the scrutinizer table
        const marksData = [];
        const scrutinizerTable = $('#datatable_scrutinizer');
        
        scrutinizerTable.find('tbody tr').each(function() {
            const row = $(this);
            const studentId = row.data('student-id');
            const questions = [];
            
            // Get marks from display spans
            row.find('.marks-display').each(function() {
                const span = $(this);
                const questionId = span.data('question-id');
                const marksObtain = parseFloat(span.data('marks-value')) || 0;
                const configDetailsId = span.data('config-details-id');
                
                questions.push({
                    question_id: questionId,
                    marks_obtain: marksObtain,
                    examination_configuration_details_id: configDetailsId
                });
            });
            
            if (questions.length > 0) {
                marksData.push({
                    assign_exam_student_id: studentId,
                    questions: questions
                });
            }
        });
        
        // Validate we have data to save
        if (marksData.length === 0) {
            if (typeof toastr !== 'undefined') {
                toastr.warning('No scrutinizer marks data found to save');
            } else {
                alert('No scrutinizer marks data found to save');
            }
            button.prop('disabled', false).html(originalText);
            return;
        }
        
        // Make AJAX request to save marks
        $.ajax({
            url: saveRoleMarksUrl,
            method: 'POST',
            data: {
                topsheet_id: topsheetId,
                marks_data: JSON.stringify(marksData),
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'Scrutinizer marks saved successfully');
                    } else {
                        alert(response.message || 'Scrutinizer marks saved successfully');
                    }
                    
                    // Reload the page to show updated data
                    setTimeout(function() {
                        window.location.reload();
                    }, 1500);
                    
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Failed to save scrutinizer marks');
                    } else {
                        alert(response.message || 'Failed to save scrutinizer marks');
                    }
                    button.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr, status, error) {
                console.error('Save scrutinizer marks error:', xhr.responseText);
                let errorMessage = 'An error occurred while saving scrutinizer marks';
                
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMessage = response.message;
                    }
                } catch (e) {
                    // Use default error message
                }
                
                if (typeof toastr !== 'undefined') {
                    toastr.error(errorMessage);
                } else {
                    alert(errorMessage);
                }
                button.prop('disabled', false).html(originalText);
            }
        });
    });

    // Save Head Examiner Marks
    $(document).on('click', '.save-head-examiner-marks', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const originalText = button.html();
        const topsheetId = button.data('topsheet-id');
        
        // Validate topsheet ID
        if (!topsheetId) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Topsheet ID not found');
            } else {
                alert('Topsheet ID not found');
            }
            return;
        }
        
        // Disable button and show loading state
        button.prop('disabled', true).html('<i class="ti ti-loader ti-spin me-1"></i>Saving Head Examiner Marks...');
        
        // Collect marks data from the head examiner table
        const marksData = [];
        const headExaminerTable = $('#datatable_head_examiner');
        
        headExaminerTable.find('tbody tr').each(function() {
            const row = $(this);
            const studentId = row.data('student-id');
            const questions = [];
            
            // Get marks from display spans
            row.find('.marks-display').each(function() {
                const span = $(this);
                const questionId = span.data('question-id');
                const marksObtain = parseFloat(span.data('marks-value')) || 0;
                const configDetailsId = span.data('config-details-id');
                
                questions.push({
                    question_id: questionId,
                    marks_obtain: marksObtain,
                    examination_configuration_details_id: configDetailsId
                });
            });
            
            if (questions.length > 0) {
                marksData.push({
                    assign_exam_student_id: studentId,
                    questions: questions
                });
            }
        });
        
        // Validate we have data to save
        if (marksData.length === 0) {
            if (typeof toastr !== 'undefined') {
                toastr.warning('No head examiner marks data found to save');
            } else {
                alert('No head examiner marks data found to save');
            }
            button.prop('disabled', false).html(originalText);
            return;
        }
        
        // Make AJAX request to save marks
        $.ajax({
            url: saveRoleMarksUrl,
            method: 'POST',
            data: {
                topsheet_id: topsheetId,
                marks_data: marksData,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'Head examiner marks saved successfully');
                    } else {
                        alert(response.message || 'Head examiner marks saved successfully');
                    }
                    
                    // Reload the page to show updated data
                    setTimeout(function() {
                        window.location.reload();
                    }, 1500);
                    
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Failed to save head examiner marks');
                    } else {
                        alert(response.message || 'Failed to save head examiner marks');
                    }
                    button.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr, status, error) {
                console.error('Save head examiner marks error:', xhr.responseText);
                let errorMessage = 'An error occurred while saving head examiner marks';
                
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMessage = response.message;
                    }
                } catch (e) {
                    // Use default error message
                }
                
                if (typeof toastr !== 'undefined') {
                    toastr.error(errorMessage);
                } else {
                    alert(errorMessage);
                }
                button.prop('disabled', false).html(originalText);
            }
        });
    });
});