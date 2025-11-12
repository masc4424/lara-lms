'use strict';

loadSelect2();

window.onload = (function () {

  $('#search').on('click', function() {
      const universityProgramId = $('#university_program_id').val();
      const programId = $('#program_id').val();
      
      // Build the new URL with filters using the route (already includes examination_schedule_id)
      const newUrl = `${admitCardPrintAll}/${universityProgramId}/${programId}`;
      
      // Redirect to the new URL
      window.location.href = newUrl;
  });

  // Reset button functionality
  $('#reset').on('click', function(e) {
      e.preventDefault();
      
      // Redirect to base URL without filters (admitCardPrintAll already includes examination_schedule_id)
      window.location.href = admitCardPrintAll;
  });
});