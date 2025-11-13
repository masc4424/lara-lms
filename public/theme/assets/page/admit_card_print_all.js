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

  $('#printbutton').on('click', function() {
      const cards = document.querySelectorAll('.container-fluid.bg-white.p-3.p-md-4.mb-5');
      console.log('Total admit cards found:', cards.length);
      
      cards.forEach((card, index) => {
          card.classList.add('admit-card-print');
          if (index === cards.length - 1) {
              card.classList.add('last-card');
          }
      });
      
      const style = document.createElement('style');
      style.id = 'print-styles';
      style.innerHTML = `
          @media print {
              /* Hide non-printable elements */
              #filters, 
              #printbutton, 
              .layout-demo-info,
              .accordion { 
                  display: none !important; 
              }
              
              /* Reset body and html - remove all margins */
              html, body { 
                  margin: 0 !important; 
                  padding: 0 !important; 
                  background: white !important;
                  width: 100% !important;
                  height: 100% !important;
              }
              
              /* Page settings - minimal margins */
              @page { 
                  size: A4 portrait; 
                  margin: 0mm !important; 
              }
              
              /* Each admit card - full page with extreme margins */
              .admit-card-print {
                  page-break-after: always !important;
                  page-break-inside: avoid !important;
                  display: block !important;
                  margin: 0 !important;
                  padding: 0 !important;
                  width: 100vw !important;
                  min-height: 100vh !important;
                  height: auto !important;
                  box-sizing: border-box !important;
                  background: white !important;
              }
              
              /* Last card - no page break after */
              .admit-card-print.last-card {
                  page-break-after: avoid !important;
              }
              
              /* Inner border container - extreme margins */
              .admit-card-print > .border.border-dark {
                  margin: 0 !important;
                  padding: 3mm !important;
                  min-height: calc(100vh - 6mm) !important;
                  box-sizing: border-box !important;
              }
              
              /* Remove all Bootstrap container padding/margin */
              .container-fluid {
                  padding-left: 0 !important;
                  padding-right: 0 !important;
                  margin-left: 0 !important;
                  margin-right: 0 !important;
                  max-width: 100% !important;
              }
              
              /* Table controls */
              .table-responsive {
                  overflow: visible !important;
              }
              
              table {
                  page-break-inside: avoid !important;
              }
              
              tr, td, th {
                  page-break-inside: avoid !important;
              }
              
              /* Prevent content breaking */
              .row {
                  page-break-inside: avoid !important;
              }
              
              h4, h5, h6 {
                  page-break-after: avoid !important;
              }
              
              /* Image sizing */
              img {
                  max-width: 100% !important;
                  height: auto !important;
              }
          }
      `;
      
      document.head.appendChild(style);
      
      setTimeout(() => {
          window.print();
          
          setTimeout(() => {
              const printStyle = document.getElementById('print-styles');
              if (printStyle) {
                  printStyle.remove();
              }
              cards.forEach(card => {
                  card.classList.remove('admit-card-print', 'last-card');
              });
          }, 500);
      }, 200);
  });
});