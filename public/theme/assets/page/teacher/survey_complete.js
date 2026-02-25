$(document).ready(function() {
    // Only attach the handler if we're on a survey page
    if ($('form[action*="student.course.survey"]').length > 0) {
        // Handle survey form submission
        $('form[action*="student.course.survey"]').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const formData = form.serialize();
            const submitUrl = form.attr('action');
            
            // Show loading indicator
            const submitBtn = form.find('button[type="submit"]');
            const originalBtnText = submitBtn.html();
            submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...');
            submitBtn.prop('disabled', true);
            
            // Send AJAX request
            $.ajax({
                url: submitUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Check if the response contains survey data
                    if (response.success) {
                        showCompletionUI(response);
                    } else {
                        // If there's validation errors or other issues
                        handleErrors(response);
                        
                        // Reset button state
                        submitBtn.html(originalBtnText);
                        submitBtn.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    console.error('Error submitting survey:', xhr);
                    
                    // Show error message
                    const errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                        ? xhr.responseJSON.message 
                        : 'An error occurred while submitting your survey. Please try again.';
                    
                    // Display error alert
                    $('<div class="alert alert-danger mt-3">')
                        .text(errorMsg)
                        .insertBefore(form);
                    
                    // Reset button state
                    submitBtn.html(originalBtnText);
                    submitBtn.prop('disabled', false);
                    
                    // Auto-remove error message after 5 seconds
                    setTimeout(function() {
                        $('.alert-danger').fadeOut(500, function() {
                            $(this).remove();
                        });
                    }, 5000);
                }
            });
        });
    }
    
    // Function to display completion UI
    function showCompletionUI(response) {
        const form = $('form[action*="student.course.survey"]');
        const questions = response.questions || [];
        const options = response.options || [];
        const end_at = response.end_at || new Date().toISOString();
        
        // Format the date
        const formattedDate = formatDate(end_at);
        
        // Build the completion UI HTML
        let completionHtml = `
            <div class="card text-center mt-3">
                <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
                    <img src="/images/discussion/survey_complete.svg" alt="survey_complete" class="img-fluid mb-4">
                    <h6><img src="/images/discussion/done.svg" alt="survey_complete" class="img-fluid me-1">Your response has been recorded on ${formattedDate}</h6>
                    <table class="table table-bordered text-center align-middle mt-4 mb-4">
                        <thead>
                            <tr>
                                <th class="text-start">QUESTION</th>
        `;
        
        // Add headers for each option
        options.forEach(option => {
            completionHtml += `<th>${option.option_value} (${option.option_sequence})</th>`;
        });
        
        completionHtml += `
                            </tr>
                        </thead>
                        <tbody>
        `;
        
        // Add rows for each question
        questions.forEach(question => {
            completionHtml += `
                <tr>
                    <td class="text-start">${stripTags(question.question_txt)}</td>
            `;
            
            // Add radio buttons for each option
            options.forEach(option => {
                const isChecked = question.course_survey_answer_id == option.course_survey_answer_id;
                completionHtml += `
                    <td>
                        <input type="radio" 
                            name="answers[${question.student_examination_id}]" 
                            value="${option.course_survey_answer_id}" 
                            ${isChecked ? 'checked' : ''} 
                            disabled>
                    </td>
                `;
            });
            
            completionHtml += `</tr>`;
        });
        
        completionHtml += `
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        
        // Replace the form with the completion UI
        form.replaceWith(completionHtml);
    }
    
    // Function to handle validation errors
    function handleErrors(response) {
        // Clear any existing error messages
        $('.validation-error').remove();
        
        if (response.errors) {
            // Display validation errors
            Object.keys(response.errors).forEach(function(key) {
                const errorMsg = response.errors[key][0];
                
                // If it's a specific field error
                if (key.includes('answers')) {
                    const questionId = key.match(/\[([^\]]+)\]/)[1];
                    const errorElement = $(`<div class="text-danger validation-error">${errorMsg}</div>`);
                    $(`input[name="answers[${questionId}]"]`).first().closest('tr').find('td').first().append(errorElement);
                } else {
                    // General error
                    const errorElement = $(`<div class="alert alert-danger validation-error">${errorMsg}</div>`);
                    $('form[action*="student.course.survey"]').prepend(errorElement);
                }
            });
        }
    }
    
    // Helper function to strip HTML tags
    function stripTags(html) {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        return doc.body.textContent || '';
    }
    
    // Helper function to format date
    function formatDate(dateString) {
        const date = new Date(dateString);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return `${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
    }
});