'use strict';

$(function () {
    // Function to calculate time remaining and update the counter
    function updateCounter() {
        // Get end time from the data attribute
        const endTimeStr = $('#rev_counter').data('end-time');
        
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
        
        // If countdown is finished
        if (diff <= 0) {
            $('#rev_counter').html('<span class="badge bg-danger">Class Ended</span>');
            clearInterval(counterInterval);
            return;
        }
        
        // Calculate hours, minutes, seconds
        const hoursRemaining = Math.floor(diff / (1000 * 60 * 60));
        diff -= hoursRemaining * (1000 * 60 * 60);
        
        const minutesRemaining = Math.floor(diff / (1000 * 60));
        diff -= minutesRemaining * (1000 * 60);
        
        const secondsRemaining = Math.floor(diff / 1000);
        
        // Format the time components to have leading zeros if needed
        const hoursStr = hoursRemaining.toString().padStart(2, '0');
        const minutesStr = minutesRemaining.toString().padStart(2, '0');
        const secondsStr = secondsRemaining.toString().padStart(2, '0');
        
        // Update the counter display with a more compact format for the badge
        $('#rev_counter').html(`
            <span class="me-2">${hoursStr}h</span>
            <span class="me-2">${minutesStr}m</span>
            <span>${secondsStr}s</span>
        `);
    }
    
    // Update immediately and then every second
    updateCounter();
    const counterInterval = setInterval(updateCounter, 1000);
});