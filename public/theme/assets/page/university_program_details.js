'use strict';
$(function () {
    let editorsReady = 0;
    const totalEditors = 2;

    // Initialize CKEditor with proper configuration
    function initCkeditor(elementId, height = 285) {
        if (CKEDITOR.instances[elementId]) {
            CKEDITOR.instances[elementId].destroy();
        }
        
        CKEDITOR.replace(elementId, {
            height: height,
            toolbar: [
                { name: 'document', items: ['Source'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
                { name: 'insert', items: ['Link', 'Unlink'] },
                { name: 'styles', items: ['Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] }
            ],
            removePlugins: 'elementspath',
            resize_enabled: false,
            on: {
                instanceReady: function() {
                    editorsReady++;
                    if (editorsReady === totalEditors) {
                        // All editors are ready, enable form submission
                        $('#saveButton').prop('disabled', false);
                    }
                }
            }
        });
    }

    // Get CKEditor value safely
    function getCKEditorValue(editorName) {
        if (CKEDITOR.instances[editorName]) {
            return CKEDITOR.instances[editorName].getData();
        }
        return '';
    }

    // Set CKEditor value safely
    function setCKEditorValue(editorName, value) {
        if (CKEDITOR.instances[editorName]) {
            CKEDITOR.instances[editorName].setData(value);
        }
    }

    // Initialize editors
    initCkeditor('description', 285);
    initCkeditor('syllabusDetails', 285);

    // Disable save button until editors are ready
    $('#saveButton').prop('disabled', true);

    // Check if we're in update mode
    const isUpdateMode = $('#programDetailsForm').find('input[name="term_sell_program_id"]').length > 0 && 
                         $('#programDetailsForm').find('input[name="term_sell_program_id"]').val() !== '';

    // Image upload preview handling
    function handleImageUpload(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
                $('#previewImg').attr('src', e.target.result);
                $('#fileName').text(file.name);
                $('#fileSize').text(formatFileSize(file.size));

                $('#uploadArea').addClass('d-none');
                $('#imagePreviewArea').removeClass('d-none');
                $('#imageUploadContainer').removeClass('border-dashed bg-light').addClass('border-solid');
            };

            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        $('#productImage').val('');
        $('#previewImg').attr('src', '');
        $('#fileName').text('');
        $('#fileSize').text('');

        $('#uploadArea').removeClass('d-none');
        $('#imagePreviewArea').addClass('d-none');
        $('#imageUploadContainer').addClass('border-dashed bg-light').removeClass('border-solid');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Clear validation errors
    function clearValidationErrors() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        // Clear CKEditor validation errors
        $('.cke').removeClass('border-danger');
    }

    // Validation functions
    function validateRequired(value, fieldName) {
        if (!value || value.trim() === '') {
            return `${fieldName} is required.`;
        }
        return null;
    }

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return 'Please enter a valid email address.';
        }
        return null;
    }

    function validateNumber(value, fieldName, min = 0) {
        if (isNaN(value) || value < min) {
            return `${fieldName} must be a valid number${min > 0 ? ` (minimum ${min})` : ''}.`;
        }
        return null;
    }

    function validateFileSize(file, maxSizeMB = 5) {
        if (file && file.size > maxSizeMB * 1024 * 1024) {
            return `File size must be less than ${maxSizeMB}MB.`;
        }
        return null;
    }

    function validateImageFile(file) {
        if (file) {
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                return 'Please select a valid image file (JPEG, JPG, PNG, or GIF).';
            }
        }
        return null;
    }

    function validateDocumentFile(file) {
        if (file) {
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            if (!allowedTypes.includes(file.type)) {
                return 'Please select a valid document file (PDF, DOC, or DOCX).';
            }
        }
        return null;
    }

    function showFieldError(fieldId, errorMessage) {
        const $field = $(`#${fieldId}`);
        $field.addClass('is-invalid');
        
        // Remove existing error message
        $field.siblings('.invalid-feedback').remove();
        
        // Add new error message
        $field.after(`<div class="invalid-feedback d-block">${errorMessage}</div>`);
    }

    function showCKEditorError(editorName, errorMessage) {
        const editorId = editorName === 'description' ? 'description' : 'syllabusDetails';
        const $textarea = $(`#${editorId}`);
        
        // Add error styling to CKEditor container
        if (CKEDITOR.instances[editorName]) {
            const editorContainer = CKEDITOR.instances[editorName].container.$;
            $(editorContainer).addClass('border-danger');
        }
        
        $textarea.addClass('is-invalid');
        $textarea.siblings('.invalid-feedback').remove();
        $textarea.after(`<div class="invalid-feedback d-block">${errorMessage}</div>`);
    }

    function validateForm() {
        clearValidationErrors();
        
        let isValid = true;
        let errors = [];

        // Basic fields validation
        const displayName = $('#displayName').val().trim();
        const language = $('#language').val();
        const descriptionValue = getCKEditorValue('description').trim();
        const syllabusValue = getCKEditorValue('syllabusDetails').trim();

        // Required field validations
        const requiredFields = [
            { value: displayName, field: 'displayName', name: 'Display Name' },
            { value: language, field: 'language', name: 'Language' },
            { value: descriptionValue, field: 'description', name: 'Description', isCKEditor: true },
            { value: syllabusValue, field: 'syllabusDetails', name: 'Syllabus Details', isCKEditor: true }
        ];

        requiredFields.forEach(item => {
            const error = validateRequired(item.value, item.name);
            if (error) {
                if (item.isCKEditor) {
                    showCKEditorError(item.field, error);
                } else {
                    showFieldError(item.field, error);
                }
                errors.push(error);
                isValid = false;
            }
        });

        // Class Info validation (numeric fields)
        const numericFields = [
            { field: 'noOfTeacher', name: 'Number of Teachers', min: 1 },
            { field: 'noOfLessonPlan', name: 'Number of Lesson Plans', min: 1 },
            { field: 'noOfTotalVideo', name: 'Number of Total Videos', min: 0 },
            { field: 'noOfContent', name: 'Number of Content', min: 0 },
            { field: 'noOfMainExam', name: 'Number of Main Exams', min: 0 },
            { field: 'noOfQuiz', name: 'Number of Quizzes', min: 0 },
            { field: 'noOfAssessment', name: 'Number of Assessments', min: 0 },
            { field: 'noOfLiveClasses', name: 'Number of Live Classes', min: 0 }
        ];

        numericFields.forEach(item => {
            const value = $(`#${item.field}`).val().trim();
            
            // Check if required
            const requiredError = validateRequired(value, item.name);
            if (requiredError) {
                showFieldError(item.field, requiredError);
                errors.push(requiredError);
                isValid = false;
                return;
            }

            // Check if valid number
            const numericError = validateNumber(parseFloat(value), item.name, item.min);
            if (numericError) {
                showFieldError(item.field, numericError);
                errors.push(numericError);
                isValid = false;
            }
        });

        // Payment validation
        const actualAmount = $('#actualAmount').val().trim();
        const discountPercentage = $('#discountPercentage').val().trim();
        const discountAmount = $('#discountAmount').val().trim();

        // Actual amount is required
        const amountError = validateRequired(actualAmount, 'Actual Amount');
        if (amountError) {
            showFieldError('actualAmount', amountError);
            errors.push(amountError);
            isValid = false;
        } else {
            const amountNumericError = validateNumber(parseFloat(actualAmount), 'Actual Amount', 0.01);
            if (amountNumericError) {
                showFieldError('actualAmount', amountNumericError);
                errors.push(amountNumericError);
                isValid = false;
            }
        }

        // Discount percentage validation (optional but if provided should be valid)
        if (discountPercentage) {
            const discountError = validateNumber(parseFloat(discountPercentage), 'Discount Percentage', 0);
            if (discountError || parseFloat(discountPercentage) > 100) {
                showFieldError('discountPercentage', discountError || 'Discount percentage cannot exceed 100%');
                errors.push('Invalid discount percentage');
                isValid = false;
            }
        }

        // Discount amount validation (optional but if provided should be valid)
        if (discountAmount) {
            const discountAmountError = validateNumber(parseFloat(discountAmount), 'Discount Amount', 0);
            if (discountAmountError) {
                showFieldError('discountAmount', discountAmountError);
                errors.push(discountAmountError);
                isValid = false;
            }
        }

        // File validations
        const productImage = $('#productImage')[0].files[0];
        const syllabusDocument = $('#syllabusDocument')[0].files[0];

        // Image validation (optional but if provided should be valid)
        if (productImage) {
            const imageError = validateImageFile(productImage);
            if (imageError) {
                showFieldError('productImage', imageError);
                errors.push(imageError);
                isValid = false;
            }

            const imageSizeError = validateFileSize(productImage, 5);
            if (imageSizeError) {
                showFieldError('productImage', imageSizeError);
                errors.push(imageSizeError);
                isValid = false;
            }
        }

        // Document validation (optional but if provided should be valid)
        if (syllabusDocument) {
            const docError = validateDocumentFile(syllabusDocument);
            if (docError) {
                showFieldError('syllabusDocument', docError);
                errors.push(docError);
                isValid = false;
            }

            const docSizeError = validateFileSize(syllabusDocument, 10);
            if (docSizeError) {
                showFieldError('syllabusDocument', docSizeError);
                errors.push(docSizeError);
                isValid = false;
            }
        }

        return { isValid, errors };
    }

    window.handleImageUpload = handleImageUpload;
    window.removeImage = removeImage;

    // Drag-drop area handling
    const $dropArea = $('#imageUploadContainer');
    const $fileInput = $('#productImage');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        $dropArea.on(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
        });
        $(document.body).on(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    $dropArea.on('dragenter dragover', function () {
        if (!$('#imagePreviewArea').hasClass('d-none')) return;
        $(this).addClass('border-primary').removeClass('border-2').addClass('border-3');
    });

    $dropArea.on('dragleave drop', function () {
        $(this).removeClass('border-primary border-3').addClass('border-2');
    });

    $dropArea.on('drop', function (e) {
        const dt = e.originalEvent.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            $fileInput[0].files = files;
            handleImageUpload($fileInput[0]);
        }
    });

    $('#saveButton').on('click', function (e) {
        e.preventDefault();

        // Update CKEditor instances before validation
        for (let instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        // Validate form before submission
        const validation = validateForm();
        
        if (!validation.isValid) {
            // Show error toast with first error
            toastr.error(validation.errors[0] || 'Please fix the validation errors.');
            
            // Scroll to first error field
            const firstErrorField = $('.is-invalid').first();
            if (firstErrorField.length) {
                $('html, body').animate({
                    scrollTop: firstErrorField.offset().top - 100
                }, 500);
                firstErrorField.focus();
            }
            
            return false;
        }

        let formData = new FormData();

        formData.append('_token', $('input[name="_token"]').val());
        formData.append('term_sell_program_id', $('input[name="term_sell_program_id"]').val());

        // Basic fields
        formData.append('display_name', $('#displayName').val());
        formData.append('language', $('#language').val());
        
        // Get CKEditor values properly
        const descriptionValue = getCKEditorValue('description');
        const syllabusValue = getCKEditorValue('syllabusDetails');
        
        formData.append('description', descriptionValue);
        formData.append('syllabus_details', syllabusValue);

        // Debug: Log CKEditor values
        console.log('Description value:', descriptionValue);
        console.log('Syllabus value:', syllabusValue);

        // Class Info
        formData.append('no_of_teacher', $('#noOfTeacher').val());
        formData.append('no_of_lesson_plan', $('#noOfLessonPlan').val());
        formData.append('no_of_total_video', $('#noOfTotalVideo').val());
        formData.append('no_of_content', $('#noOfContent').val());
        formData.append('no_of_main_exam', $('#noOfMainExam').val());
        formData.append('no_of_quiz', $('#noOfQuiz').val());
        formData.append('no_of_assessment', $('#noOfAssessment').val());
        formData.append('no_of_live_classes', $('#noOfLiveClasses').val());

        // Payment
        formData.append('actual_amount', $('#actualAmount').val());
        formData.append('discount_percentage', $('#discountPercentage').val());
        formData.append('discount_amount', $('#discountAmount').val());

        // Files
        if ($('#productImage')[0].files.length > 0) {
            formData.append('program_img', $('#productImage')[0].files[0]);
        }
        if ($('#syllabusDocument')[0].files.length > 0) {
            formData.append('syllabus_doc', $('#syllabusDocument')[0].files[0]);
        }

        // Determine button text based on mode
        const savingText = isUpdateMode ? 'Updating...' : 'Saving...';
        const buttonText = isUpdateMode ? 'Update Product' : 'Save Product';

        $.ajax({
            url: $('#programDetailsForm').data('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $('#saveButton').prop('disabled', true).html(`<i class="fas fa-spinner fa-spin me-2"></i>${savingText}`);
            },
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    
                    // If it was a create operation, you might want to redirect or refresh
                    if (!isUpdateMode) {
                        setTimeout(function() {
                            // Redirect to edit mode or listing page
                            window.location.href = '/sell-program/' + term_id;
                            // location.reload();
                            // window.history.back();
                        }, 1500);
                    }
                } else {
                    toastr.error(response.message || 'An error occurred. Please try again.');
                }
            },
            error: function (xhr) {
                let errMsg = 'An error occurred. Please try again.';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    let errorMessages = [];
                    
                    for (const key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages.push(errors[key][0]);
                            
                            // Highlight the field with error
                            let $field = $(`[name="${key}"]`);
                            
                            // Special handling for CKEditor fields
                            if (key === 'description' || key === 'syllabus_details') {
                                const editorName = key === 'description' ? 'description' : 'syllabusDetails';
                                $field = $(`#${editorName}`);
                                
                                // Add error class to CKEditor container
                                if (CKEDITOR.instances[editorName]) {
                                    const editorContainer = CKEDITOR.instances[editorName].container.$;
                                    $(editorContainer).addClass('border-danger');
                                }
                            }
                            
                            if ($field.length) {
                                $field.addClass('is-invalid');
                                $field.after(`<div class="invalid-feedback d-block">${errors[key][0]}</div>`);
                            }
                        }
                    }
                    
                    errMsg = errorMessages.join('<br>');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                
                toastr.error(errMsg);
            },
            complete: function () {
                $('#saveButton').prop('disabled', false).html(`<i class="fas fa-save me-2"></i>${buttonText}`);
            }
        });
    });

    // Cancel button behavior
    $('#cancelButton').on('click', function () {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Any unsaved changes will be lost.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // You can redirect to a specific page or reload
                window.history.back();
                // Or: window.location.href = '/your-listing-page';
            }
        });
    });

    // Real-time validation on field changes
    $(document).on('input blur', '#displayName', function() {
        const value = $(this).val().trim();
        const error = validateRequired(value, 'Display Name');
        
        if (error) {
            showFieldError('displayName', error);
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    $(document).on('change', '#language', function() {
        const value = $(this).val();
        const error = validateRequired(value, 'Language');
        
        if (error) {
            showFieldError('language', error);
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    // Numeric fields validation
    $(document).on('input blur', '#noOfTeacher, #noOfLessonPlan, #noOfTotalVideo, #noOfContent, #noOfMainExam, #noOfQuiz, #noOfAssessment, #noOfLiveClasses', function() {
        const fieldId = $(this).attr('id');
        const value = $(this).val().trim();
        const fieldName = $(this).attr('data-field-name') || fieldId.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase());
        const minValue = fieldId === 'noOfTeacher' || fieldId === 'noOfLessonPlan' ? 1 : 0;
        
        const requiredError = validateRequired(value, fieldName);
        if (requiredError) {
            showFieldError(fieldId, requiredError);
            return;
        }

        const numericError = validateNumber(parseFloat(value), fieldName, minValue);
        if (numericError) {
            showFieldError(fieldId, numericError);
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    // Payment fields validation
    $(document).on('input blur', '#actualAmount', function() {
        const value = $(this).val().trim();
        const requiredError = validateRequired(value, 'Actual Amount');
        
        if (requiredError) {
            showFieldError('actualAmount', requiredError);
            return;
        }

        const numericError = validateNumber(parseFloat(value), 'Actual Amount', 0.01);
        if (numericError) {
            showFieldError('actualAmount', numericError);
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    $(document).on('input blur', '#discountPercentage', function() {
        const value = $(this).val().trim();
        
        if (value) {
            const numericError = validateNumber(parseFloat(value), 'Discount Percentage', 0);
            if (numericError || parseFloat(value) > 100) {
                showFieldError('discountPercentage', numericError || 'Discount percentage cannot exceed 100%');
            } else {
                $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
            }
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    $(document).on('input blur', '#discountAmount', function() {
        const value = $(this).val().trim();
        
        if (value) {
            const numericError = validateNumber(parseFloat(value), 'Discount Amount', 0);
            if (numericError) {
                showFieldError('discountAmount', numericError);
            } else {
                $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
            }
        } else {
            $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });

    // File validation
    $(document).on('change', '#productImage', function() {
        const file = this.files[0];
        let hasError = false;
        
        if (file) {
            const imageError = validateImageFile(file);
            if (imageError) {
                showFieldError('productImage', imageError);
                hasError = true;
            }

            const imageSizeError = validateFileSize(file, 5);
            if (imageSizeError) {
                showFieldError('productImage', imageSizeError);
                hasError = true;
            }

            if (!hasError) {
                $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
            }
        }
    });

    $(document).on('change', '#syllabusDocument', function() {
        const file = this.files[0];
        let hasError = false;
        
        if (file) {
            const docError = validateDocumentFile(file);
            if (docError) {
                showFieldError('syllabusDocument', docError);
                hasError = true;
            }

            const docSizeError = validateFileSize(file, 10);
            if (docSizeError) {
                showFieldError('syllabusDocument', docSizeError);
                hasError = true;
            }

            if (!hasError) {
                $(this).removeClass('is-invalid').siblings('.invalid-feedback').remove();
            }
        }
    });

    // CKEditor validation on content change
    $(document).on('input', '.cke_editable', function() {
        const editorId = $(this).closest('.cke').prev('textarea').attr('id');
        if (editorId) {
            const editorName = editorId === 'description' ? 'description' : 'syllabusDetails';
            const fieldName = editorId === 'description' ? 'Description' : 'Syllabus Details';
            const content = getCKEditorValue(editorName).trim();
            
            const error = validateRequired(content, fieldName);
            if (error) {
                showCKEditorError(editorName, error);
            } else {
                // Clear error
                if (CKEDITOR.instances[editorName]) {
                    const editorContainer = CKEDITOR.instances[editorName].container.$;
                    $(editorContainer).removeClass('border-danger');
                }
                $(`#${editorId}`).removeClass('is-invalid').siblings('.invalid-feedback').remove();
            }
        }
    });

    // Optional: Clear CKEditor validation errors on input
    $(document).on('input', '.cke_editable', function() {
        const editorId = $(this).closest('.cke').prev('textarea').attr('id');
        if (editorId) {
            const editorName = editorId === 'description' ? 'description' : 'syllabusDetails';
            if (CKEDITOR.instances[editorName]) {
                const editorContainer = CKEDITOR.instances[editorName].container.$;
                $(editorContainer).removeClass('border-danger');
            }
            $(`#${editorId}`).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    });
});