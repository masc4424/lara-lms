'use strict';

$(function () {
    // Function to calculate time remaining and update the main class counter
    function updateMainCounter() {
        // Get end time from the data attribute
        const endTimeStr = $('#rev_counter').data('end-time');
        
        if (!endTimeStr) {
            return; // Exit if no end time is provided
        }
        
        // Parse the end time
        // First convert to a format JavaScript understands reliably
        const [datePart, timePart] = endTimeStr.split(' ');
        const [year, month, day] = datePart.split('-');
        const [hours, minutes, seconds] = timePart.split(':');
        
        // JavaScript months are 0-indexed (0 = January, 11 = December)
        const endTime = new Date(year, month - 1, day, hours, minutes, seconds);
        const now = new Date();
        
        // Calculate time difference in milliseconds
        let diff = endTime - now;
        
        // If countdown is finished routine counter
        if (diff <= 0) {
            $('#rev_counter').html('<p class="text-danger m-0 p-0">Class Ended</p>');
            clearInterval(counterInterval);
            return;
        }
        
        // Calculate hours, minutes, seconds
        const daysRemaining = Math.floor(diff / (1000 * 60 * 60 * 24));
        diff -= daysRemaining * (1000 * 60 * 60 * 24);

        const hoursRemaining = Math.floor(diff / (1000 * 60 * 60));
        diff -= hoursRemaining * (1000 * 60 * 60);
        
        const minutesRemaining = Math.floor(diff / (1000 * 60));
        diff -= minutesRemaining * (1000 * 60);
        
        const secondsRemaining = Math.floor(diff / 1000);
        
        // Format the time components to have leading zeros if needed
        const daysStr = daysRemaining > 0 ? `${daysRemaining}` : '0';
        const hoursStr = hoursRemaining.toString().padStart(2, '0');
        const minutesStr = minutesRemaining.toString().padStart(2, '0');
        const secondsStr = secondsRemaining.toString().padStart(2, '0');
        
        // Update the counter display with a more compact format for the badge
        $('#rev_counter').html(`
            <span class="me-2">${daysStr}d</span>
            <span class="me-2">${hoursStr}h</span>
            <span class="me-2">${minutesStr}m</span>
            <span>${secondsStr}s</span>
        `);
    }
    
    // Function to update all quiz countdowns
    function updateQuizCountdowns() {
        // Get all quiz countdown elements
        $('.quiz-countdown').each(function() {
            const $this = $(this);
            const quizId = $this.data('quiz-id');
            const endTimeStr = $this.data('end-time');
            
            if (!endTimeStr || endTimeStr === '') {
                $this.html('<span class="text-warning">No deadline</span>');
                return; // Skip this element if no end time
            }
            
            // Parse the end time
            const [datePart, timePart] = endTimeStr.split(' ');
            const [year, month, day] = datePart.split('-');
            const [hours, minutes, seconds] = timePart.split(':');
            
            // JavaScript months are 0-indexed (0 = January, 11 = December)
            const endTime = new Date(year, month - 1, day, hours, minutes, seconds);
            const now = new Date();
            
            // Calculate time difference in milliseconds
            let diff = endTime - now;
            
            // If countdown is finished for quiz
            if (diff <= 0) {
                // Only reload if we haven't marked this quiz as expired yet
                if (!$this.data('expired')) {
                    $this.data('expired', true);
                    $this.html('<span class="text-danger">Expired</span>');
                    
                    // Reload the page once
                    location.reload();
                    
                    // Return early to prevent multiple reloads
                    return;
                } else {
                    // Just update the UI if we've already marked it as expired
                    $this.html('<span class="text-danger">Expired</span>');
                    return;
                }
            }
            
            // Calculate days, hours, minutes, seconds
            const daysRemaining = Math.floor(diff / (1000 * 60 * 60 * 24));
            diff -= daysRemaining * (1000 * 60 * 60 * 24);
            
            const hoursRemaining = Math.floor(diff / (1000 * 60 * 60));
            diff -= hoursRemaining * (1000 * 60 * 60);
            
            const minutesRemaining = Math.floor(diff / (1000 * 60));
            diff -= minutesRemaining * (1000 * 60);
            
            const secondsRemaining = Math.floor(diff / 1000);
            
            // Format the time components to have leading zeros if needed
            const daysStr = daysRemaining.toString();
            const hoursStr = hoursRemaining.toString().padStart(2, '0');
            const minutesStr = minutesRemaining.toString().padStart(2, '0');
            const secondsStr = secondsRemaining.toString().padStart(2, '0');
            
            // Update the counter display with a format appropriate to time remaining
            if (daysRemaining > 0) {
                $this.html(`${daysStr}d ${hoursStr}h ${minutesStr}m`);
            } else if (hoursRemaining > 0) {
                $this.html(`${hoursStr}h ${minutesStr}m ${secondsStr}s`);
            } else {
                $this.html(`${minutesStr}m ${secondsStr}s`);
            }
        });
    }
    
    // Initialize counters if elements exist
    let counterInterval;
    if ($('#rev_counter').length > 0) {
        // Update main counter immediately and then every second
        updateMainCounter();
        counterInterval = setInterval(updateMainCounter, 1000);
    }
    
    // Only start quiz countdowns if any exist
    if ($('.quiz-countdown').length > 0) {
        // Update quiz countdowns immediately and then every second
        updateQuizCountdowns();
        const quizCountdownInterval = setInterval(updateQuizCountdowns, 1000);
        
        // Track if we've already reloaded the page
        $(document).data('page-reloaded', false);
    }
});