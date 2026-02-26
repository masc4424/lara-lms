$(document).ready(function() {
    // Add option button
    $('#addOptionBtn').click(function() {
        const optionCount = $('.option-row').length + 1;
        const newOption = `
            <div class="row align-items-center option-row">
                <div class="col-md-9 mb-3">
                    <label for="option${optionCount}" class="form-label">Option ${optionCount}</label>
                    <input type="text" class="form-control" name="options[]" id="option${optionCount}" value="">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="marks${optionCount}" class="form-label">Marks</label>
                    <input type="number" class="form-control" name="marks[]" id="marks${optionCount}" min="0" value="${optionCount}" data-auto-value="true">
                    <div class="invalid-feedback"></div>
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
        
        // // Add validation to new fields
        // $('input[name="options[]"]:last').rules('add', {
        //     required: true,
        //     messages: {
        //         required: "Please enter an option"
        //     }
        // });
        
        // $('input[name="marks[]"]:last').rules('add', {
        //     required: true,
        //     number: true,
        //     min: 0,
        //     messages: {
        //         required: "Please enter marks",
        //         number: "Please enter a valid number",
        //         min: "Marks must be 0 or greater"
        //     }
        // });
    });
    
    // Remove option button
    $(document).on('click', '.remove-option', function() {
        if ($('.option-row').length > 2) {
            $(this).closest('.option-row').remove();
            updateOptionNumbers();
        } else {
             showErrorMessage('You must have at least two answer options!');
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
     function showErrorMessage(message) {

        $('.error-alert').remove();

        

        const errorAlert = `

            <div class="alert alert-danger error-alert mt-3" role="alert">

                <i class="ti ti-alert-circle me-2"></i>

                ${message}

            </div>

        `;

        

        $('#answerOptions').after(errorAlert);

        

        setTimeout(function() {

            $('.error-alert').fadeOut();

        }, 5000);

    }

    

    function clearValidationErrors() {

        $('.is-invalid').removeClass('is-invalid');

        $('.invalid-feedback').text('').hide();

        $('.error-alert').remove();

    }

    

    $(document).on('input', 'input[name="options[]"], input[name="marks[]"]', function() {

        $(this).removeClass('is-invalid');

        $(this).siblings('.invalid-feedback').text('').hide();

        

        if ($(this).attr('name') === 'marks[]') {

            $(this).data('auto-value', false);

        }

    });
    
    // Handle marks input
    // $(document).on('input', 'input[name="marks[]"]', function() {
    //     $(this).data('auto-value', false);
    // });
    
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
    
     $('#answerForm').submit(function(e) {
        clearValidationErrors();
        
        const options = $('input[name="options[]"]');
        const marks = $('input[name="marks[]"]');
        let valid = true;
        
        options.each(function(index) {
            const $this = $(this);
            const value = $this.val().trim();
            
            if (value === '') {
                valid = false;
                $this.addClass('is-invalid');
                $this.siblings('.invalid-feedback')
                    .text('This field is required')
                    .show();
            }
        });
        
        marks.each(function(index) {
            const $this = $(this);
            const value = $this.val().trim();
            
            if (value === '' || isNaN(value) || parseInt(value) <= 0) {
                valid = false;
                $this.addClass('is-invalid');
                $this.siblings('.invalid-feedback')
                    .text('Please enter a valid positive number')
                    .show();
            }
        });
        
        if (!valid) {
            e.preventDefault();
            
            $(this).find('button[type="submit"]').prop('disabled', false);
            
            $(this).off('submit.disabled');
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