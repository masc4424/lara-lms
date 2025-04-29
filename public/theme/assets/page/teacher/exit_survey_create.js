$(document).ready(function() {
    // Add option button
    $('#addOptionBtn').click(function() {
        const optionCount = $('.option-row').length + 1;
        const newOption = `
            <div class="row align-items-center option-row">
                <div class="col-md-9 mb-3">
                    <label for="option${optionCount}" class="form-label">Option ${optionCount}</label>
                    <input type="text" class="form-control" name="options[]" id="option${optionCount}" value="">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="marks${optionCount}" class="form-label">Marks</label>
                    <input type="number" class="form-control" name="marks[]" id="marks${optionCount}" min="0" value="${optionCount}" data-auto-value="true">
                </div>
                <div class="col-auto">
                    ${optionCount > 2 ? `
                        <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                            <i class="ti ti-x"></i>
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
        $('#answerOptions').append(newOption);
        updateOptionNumbers();
        
        // Add validation to new fields
        $('input[name="options[]"]:last').rules('add', {
            required: true,
            messages: {
                required: "Please enter an option"
            }
        });
        
        $('input[name="marks[]"]:last').rules('add', {
            required: true,
            number: true,
            min: 0,
            messages: {
                required: "Please enter marks",
                number: "Please enter a valid number",
                min: "Marks must be 0 or greater"
            }
        });
    });
    
    // Remove option button
    $(document).on('click', '.remove-option', function() {
        if ($('.option-row').length > 2) {
            $(this).closest('.option-row').remove();
            updateOptionNumbers();
        } else {
            // Use error styling instead of alert
            const errorMessage = $('<span class="invalid-feedback d-block">You must have at least two answer options!</span>');
            $(this).closest('.option-row').find('.col-md-9').append(errorMessage);
            setTimeout(function() {
                errorMessage.fadeOut(function() {
                    $(this).remove();
                });
            }, 3000);
        }
    });
    
    // Update option numbers
    function updateOptionNumbers() {
        $('.option-row').each(function(index) {
            const optionNum = index + 1;
            $(this).find('label:first').text('Option ' + optionNum);
            $(this).find('input[type="text"]').attr('id', 'option' + optionNum);
            $(this).find('label:last').attr('for', 'marks' + optionNum);
            const marksInput = $(this).find('input[type="number"]');
            marksInput.attr('id', 'marks' + optionNum);
            if (marksInput.data('auto-value') !== false) {
                marksInput.val(optionNum);
            }
            const removeButtonContainer = $(this).find('.col-auto');
            if (optionNum <= 2) {
                removeButtonContainer.empty(); // Remove the button for first two options
            } else if (removeButtonContainer.find('.remove-option').length === 0) {
                removeButtonContainer.html(`
                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                        <i class="ti ti-x"></i>
                    </button>
                `);
            }
        });
    }
    
    // Handle marks input
    $(document).on('input', 'input[name="marks[]"]', function() {
        $(this).data('auto-value', false);
    });
    
    // Initialize auto-value state
    $('input[name="marks[]"]').each(function(index) {
        if (parseInt($(this).val()) === index + 1) {
            $(this).data('auto-value', true);
        } else {
            $(this).data('auto-value', false);
        }
    });
    
    // Initialize remove buttons
    $('.option-row').each(function(index) {
        const removeButtonContainer = $(this).find('.col-auto');
        if (index < 2) {
            removeButtonContainer.empty(); // Remove buttons for first two options
        }
    });
    
    // Form validation
    $('#answerForm').validate({
        rules: {
            'options[]': {
                required: true
            },
            'marks[]': {
                required: true,
                number: true,
                min: 0
            }
        },
        messages: {
            'options[]': {
                required: "Please enter an option"
            },
            'marks[]': {
                required: "Please enter marks",
                number: "Please enter a valid number",
                min: "Marks must be 0 or greater"
            }
        },
        errorElement: 'span',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.mb-3').append(error);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
    
    // Add validation rules to each existing option field
    $('input[name="options[]"]').each(function() {
        $(this).rules('add', {
            required: true,
            messages: {
                required: "Please enter an option"
            }
        });
    });
    
    // Add validation rules to each existing marks field
    $('input[name="marks[]"]').each(function() {
        $(this).rules('add', {
            required: true,
            number: true,
            min: 0,
            messages: {
                required: "Please enter marks",
                number: "Please enter a valid number",
                min: "Marks must be 0 or greater"
            }
        });
    });
});