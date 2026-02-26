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
      const cards = document.querySelectorAll('.admit-card');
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
            @page {
                margin: 0 !important;
            }

            @media print {
                html, body {
                    margin: 0 !important;
                    padding: 0 !important;
                }

                #filters, #printbutton, .layout-demo-info, .accordion { 
                    display: none !important; 
                }

                /* Remove margin to avoid pushing to next page */
                .admit-card-print {
                    margin: 0 !important;
                    page-break-after: always !important;
                }

                /* LAST card must not break */
                .admit-card-print.last-card {
                    page-break-after: avoid !important;
                }

                /* Table styling */
                .admit-card-print .table-bordered {
                    font-size: 8pt !important;
                    margin: 0 !important;
                }

                .admit-card-print .table {
                    margin-bottom: 0 !important;
                }

                .admit-card-print .table-bordered td,
                .admit-card-print .table-bordered th {
                    padding: 0 10px !important;
                }

                .admit-card-print .table-bordered tr {
                    page-break-inside: avoid !important;
                }

                /* Footer fixed */
                .admit-card-print p.small {
                    margin-top: 25px !important;
                    margin-bottom: 0 !important;
                    padding: 0 !important;
                    font-size: 7pt !important;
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