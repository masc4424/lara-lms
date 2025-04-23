$(document).ready(function() {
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
    });
    
    $(document).on('click', '.remove-option', function() {
        if ($('.option-row').length > 2) {
            $(this).closest('.option-row').remove();
            updateOptionNumbers();
        } else {
            alert('You must have at least two answer options!');
        }
    });
    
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
    
    $(document).on('input', 'input[name="marks[]"]', function() {
        $(this).data('auto-value', false);
    });
    
    $('input[name="marks[]"]').each(function(index) {
        if (parseInt($(this).val()) === index + 1) {
            $(this).data('auto-value', true);
        } else {
            $(this).data('auto-value', false);
        }
    });
    
    $('.option-row').each(function(index) {
        const removeButtonContainer = $(this).find('.col-auto');
        if (index < 2) {
            removeButtonContainer.empty(); // Remove buttons for first two options
        }
    });
    
    $('#answerForm').submit(function(e) {
        const options = $('input[name="options[]"]');
        let valid = true;
        
        options.each(function() {
            if ($(this).val().trim() === '') {
                valid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('All option fields are required!');
        }
    });
});