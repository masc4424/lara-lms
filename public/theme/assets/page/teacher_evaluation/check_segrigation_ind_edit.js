'use strict';

$(function () {
    const $submitBtn = $('.modal-footer button[type="submit"]');

    function calculateMaxPossibleMarks() {
        let maxTotal = 0;
        
        // Calculate max possible marks based on max-attempt and highest weightage questions
        $('[data-section]').each(function () {
            const sectionDiv = $(this);
            const maxAttempt = parseInt(sectionDiv.data('max-attempt')) || 0;
            
            if (maxAttempt > 0) {
                const sectionMarks = [];
                
                sectionDiv.find('.marks-input').each(function () {
                    const maxMarks = parseFloat($(this).data('max-marks')) || 0;
                    sectionMarks.push(maxMarks);
                });
                
                // Sort in descending order and take top 'maxAttempt' questions
                sectionMarks.sort((a, b) => b - a);
                const topMarks = sectionMarks.slice(0, maxAttempt);
                
                topMarks.forEach(mark => {
                    maxTotal += mark;
                });
            } else {
                // If no max-attempt, sum all max marks in section
                sectionDiv.find('.marks-input').each(function () {
                    maxTotal += parseFloat($(this).data('max-marks')) || 0;
                });
            }
        });
        
        return maxTotal;
    }

    function calculateTotalMarks() {
        let total = 0;
        const processedSections = new Set();
        
        // Process each section only once
        $('[data-section]').each(function () {
            const sectionDiv = $(this);
            const sectionName = sectionDiv.data('section');
            
            // Skip if already processed
            if (processedSections.has(sectionName)) {
                return;
            }
            processedSections.add(sectionName);
            
            const maxAttempt = parseInt(sectionDiv.data('max-attempt')) || 0;
            const sectionMarks = [];
            
            // Collect all filled marks in this section
            sectionDiv.find('.marks-input').each(function () {
                const input = $(this);
                const value = input.val();
                
                if (value !== '' && value !== null && value !== undefined) {
                    sectionMarks.push(parseFloat(value) || 0);
                }
            });
            
            if (sectionMarks.length > 0) {
              sectionMarks.forEach(mark => {
                total += mark;
              });
                // if (maxAttempt > 0) {
                //     // Sort descending and take only top N marks
                //     sectionMarks.sort((a, b) => b - a);
                //     const topMarks = sectionMarks.slice(0, maxAttempt);
                    
                //     topMarks.forEach(mark => {
                //         total += mark;
                //     });
                // } else {
                //     // No max-attempt limit, sum all marks
                //     sectionMarks.forEach(mark => {
                //         total += mark;
                //     });
                // }
            }
        });
        
        return total;
    }

    function updateCalculatedMarks() {
        const calculatedTotal = calculateTotalMarks();
        $('#calculatedMarks').text(calculatedTotal);

        if ($('#totalMarksInput').length) {
            $('#totalMarksInput')
                .data('expected-score', calculatedTotal)
                .attr('data-expected-score', calculatedTotal);
        }

        updateSubmitButtonState();
    }

    function validateTotalMarks() {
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

    function areAllMarksFilled() {
        let allFilled = true;

        $('.marks-input').each(function () {
            const val = $(this).val();

            if (val === '' || val === null || val === undefined) {
                allFilled = false;
                $(this).addClass('is-invalid');
            }
        });
        return allFilled;
    }

    function validateMarksInput() {
        let isValid = true;
        let errorMessages = [];
        let allSectionsComplete = true;

        $('.validation-message').hide().text('');
        $('.marks-input').removeClass('is-invalid');

        if (!areAllMarksFilled()) {
            return {
                isValid: false,
                allSectionsComplete: false
            };
        }

        // Validate only individual marks against max marks (max-attempt validation removed)
        $('.marks-input').each(function () {
            const input = $(this);
            const value = input.val();
            const numericValue = parseFloat(value) || 0;
            const maxMarks = parseFloat(input.data('max-marks')) || 0;

            // Only validate if there's a value and check if it exceeds max marks
            if (value !== '' && value !== null && value !== undefined) {
                if (numericValue > maxMarks) {
                    isValid = false;
                    input.addClass('is-invalid');
                }
            }
        });

        /* COMMENTED OUT: Max attempt validation - Allow marks entry for all questions
        $('[data-section]').each(function () {
            const sectionDiv = $(this);
            const sectionName = sectionDiv.data('section');
            const maxAttempt = parseInt(sectionDiv.data('max-attempt'));

            // Skip if no max-attempt constraint
            if (!maxAttempt || maxAttempt === 0) return;

            const marksInputs = sectionDiv.find('.marks-input');
            let filledCount = 0;
            let invalidInputs = [];

            marksInputs.each(function () {
                const input = $(this);
                const value = input.val();
                const numericValue = parseFloat(value) || 0;
                const maxMarks = parseFloat(input.data('max-marks')) || 0;

                // Count filled inputs
                if (value !== '' && value !== null && value !== undefined) {
                    filledCount++;
                    // Check if value exceeds max marks
                    if (numericValue > maxMarks) {
                        invalidInputs.push(input);
                        input.addClass('is-invalid');
                    }
                }
            });

            // Check if filled count exceeds max attempt
            if (filledCount > maxAttempt) {
                isValid = false;
                const message = `Section "${sectionName}": Only ${maxAttempt} question(s) should have marks, but ${filledCount} question(s) have marks.`;
                errorMessages.push(message);
                sectionDiv.find('.validation-message').text(message).show();
                
                // Mark all filled inputs as invalid
                marksInputs.each(function () {
                    const inputValue = $(this).val();
                    if (inputValue !== '' && inputValue !== null && inputValue !== undefined) {
                        $(this).addClass('is-invalid');
                    }
                });
            }
            // Check if section is incomplete (less than max-attempt filled)
            else if (filledCount > 0 && filledCount < maxAttempt) {
                allSectionsComplete = false;
                const message = `Section "${sectionName}": Please fill exactly ${maxAttempt} question(s). Currently ${filledCount} filled.`;
                sectionDiv.find('.validation-message').text(message).show().css('color', 'orange');
            }
            // Section is complete
            else if (filledCount === maxAttempt) {
                // Valid section
            }

            // Handle inputs that exceed max marks
            if (invalidInputs.length > 0) {
                isValid = false;
                invalidInputs.forEach(input => {
                    input.addClass('is-invalid');
                });
            }
        });

        // Only valid if no errors AND all sections with constraints are complete
        isValid = isValid && allSectionsComplete;
        */

        return { isValid, errorMessages, allSectionsComplete };
    }

    function updateSubmitButtonState() {
        // If ANY marks input is empty → disable submit
        if (!areAllMarksFilled()) {
            $submitBtn.addClass('disabled');
            return;
        }

        // Check if all inputs are empty
        const allEmpty = $('.marks-input').toArray().every(input => {
            const val = $(input).val();
            return val === '' || val === null || val === undefined;
        });

        if (allEmpty) {
            $submitBtn.addClass('disabled');
            return;
        }

        const marksValidation = validateMarksInput();
        const totalValidation = $('#totalMarksInput').length ? validateTotalMarks() : true;
        
        if (!marksValidation.isValid || !totalValidation) {
            $submitBtn.addClass('disabled');
        } else {
            $submitBtn.removeClass('disabled');
        }
    }

    // Input event handler for marks inputs
    $(document).on('input', '.marks-input', function () {
        const input = $(this);
        const value = input.val();
        const numericValue = parseFloat(value) || 0;
        const maxMarks = parseFloat(input.data('max-marks')) || 0;

        input.removeClass('is-invalid');

        if (value !== '' && value !== null && value !== undefined && numericValue > maxMarks) {
            input.addClass('is-invalid');
            input.attr('title', `Maximum marks allowed: ${maxMarks}`);
        } else {
            input.removeAttr('title');
        }

        updateCalculatedMarks();

        // Real-time validation with slight delay
        clearTimeout(window.validationTimeout);
        window.validationTimeout = setTimeout(function () {
            updateSubmitButtonState();
        }, 300);
    });

    $(document).on('input change', '#totalMarksInput', function () {
        if (!$(this).length) return;
        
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

        updateSubmitButtonState();
    });

    $(document).on('submit', '#marksEditForm', function (e) {
        const marksValidation = validateMarksInput();
        const totalValidation = validateTotalMarks();
        const calculatedTotal = calculateTotalMarks();
        
        let totalMarksValid = true;
        let totalInputValid = true;
        let expectedScoreValid = true;

        if (!areAllMarksFilled()) {
            $submitBtn.addClass('disabled');
            return false;
        }

        if ($('#totalMarksInput').length) {
            const totalInput = parseFloat($('#totalMarksInput').val()) || 0;
            const expectedScore = parseFloat($('#totalMarksInput').data('expected-score')) || 0;
            
            totalInputValid = calculatedTotal === totalInput;
            expectedScoreValid = totalInput === expectedScore;
        }

        if (!marksValidation.isValid || !totalValidation || !totalInputValid || !expectedScoreValid) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            $('#marksEditForm .alert-danger').remove();

            let errorHtml = '<div class="alert alert-danger alert-dismissible"><button type="button" class="btn-close" data-bs-dismiss="alert"></button><strong>Validation Errors:</strong><ul class="mb-0 mt-2">';

            marksValidation.errorMessages.forEach(message => {
                errorHtml += `<li>${message}</li>`;
            });

            if (!marksValidation.allSectionsComplete) {
                errorHtml += `<li>All sections with attempt limits must have exactly the specified number of questions filled.</li>`;
            }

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
            $('#marksEditForm')[0].scrollIntoView({ behavior: 'smooth', block: 'start' });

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

            if (value !== '' && value !== null && value !== undefined) {
                questionDiv.addClass('border-primary bg-light');
            } else {
                questionDiv.removeClass('border-primary bg-light');
            }
        });
    }

    $(document).on('input', '.marks-input', function () {
        const sectionName = $(this).data('section');
        if (sectionName) {
            highlightFilledQuestions(sectionName);
        }
    });

    // Initialize highlighting
    $('.marks-input').each(function () {
        const sectionName = $(this).data('section');
        if (sectionName) {
            highlightFilledQuestions(sectionName);
        }
    });

    updateCalculatedMarks();

    // Restrict input to numbers and decimal
    $(document).on('keypress', '.marks-input, #totalMarksInput', function (e) {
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

    // Prevent negative values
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
        e.preventDefault();
        e.stopPropagation();
        window.open($(this).attr('href'), '_blank');
    });

    // Save Scrutinizer Marks
    $(document).on('click', '.save-scrutinizer-marks', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const originalText = button.html();
        const topsheetId = button.data('topsheet-id');
        
        if (!topsheetId) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Topsheet ID not found');
            } else {
                alert('Topsheet ID not found');
            }
            return;
        }
        
        button.prop('disabled', true).html('<i class="ti ti-loader ti-spin me-1"></i>Saving Scrutinizer Marks...');
        
        const marksData = [];
        const scrutinizerTable = $('#datatable_scrutinizer');
        
        scrutinizerTable.find('tbody tr').each(function() {
            const row = $(this);
            const studentId = row.data('student-id');
            const questions = [];
            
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
        
        if (marksData.length === 0) {
            if (typeof toastr !== 'undefined') {
                toastr.warning('No scrutinizer marks data found to save');
            } else {
                alert('No scrutinizer marks data found to save');
            }
            button.prop('disabled', false).html(originalText);
            return;
        }
        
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
                } catch (e) {}
                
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
        
        if (!topsheetId) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Topsheet ID not found');
            } else {
                alert('Topsheet ID not found');
            }
            return;
        }
        
        button.prop('disabled', true).html('<i class="ti ti-loader ti-spin me-1"></i>Saving Head Examiner Marks...');
        
        const marksData = [];
        const headExaminerTable = $('#datatable_head_examiner');
        
        headExaminerTable.find('tbody tr').each(function() {
            const row = $(this);
            const studentId = row.data('student-id');
            const questions = [];
            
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
        
        if (marksData.length === 0) {
            if (typeof toastr !== 'undefined') {
                toastr.warning('No head examiner marks data found to save');
            } else {
                alert('No head examiner marks data found to save');
            }
            button.prop('disabled', false).html(originalText);
            return;
        }
        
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
                } catch (e) {}
                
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