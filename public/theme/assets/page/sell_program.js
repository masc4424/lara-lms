'use strict'; 

loadSelect2();  
var dt_ajax_table = '.datatables-ajax'; 

//Datatable 
window.onload = (function () {  
    var page = $('.card-datatable').data('page'),       
        ajaxUrl = $('.card-datatable').data('ajax-url');
    
    // Debug: Log the URL to console
    console.log('DataTable AJAX URL:', ajaxUrl);
    
    if (dt_ajax_table.length) {     
        config = {       
            ajax: {
                url: ajaxUrl,
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: function(d) {
                    // Add custom search parameters
                    d.academic_struct_id = $('#academic_struct_id').val();
                    d.award_id = $('#award_id').val();
                    d.name = $('#name').val();
                    d.status = $('#status').val();
                    d.datatable = true;
                    return d;
                },
                error: function(xhr, error, thrown) {
                    console.error('DataTable AJAX Error:', error);
                    console.error('Status:', xhr.status);
                    console.error('Response:', xhr.responseText);
                    console.error('URL being called:', ajaxUrl);
                }
            },
            processing: true,
            serverSide: true,
            language: {         
                searchPlaceholder: "Search "+page.toLowerCase()+" here",       
            },       
            columns: [         
                {data: 'name', name: 'name', width: '25%'},         
                {data: 'department', name: 'department', width: '25%'},         
                {data: 'award_name', name: 'award_name', width: '25%'},         
                {data: 'duration', name: 'duration', width: '25%'},         
                {data: 'status', name: 'status', width: '15%', orderable: false, searchable: false},
                {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}       
            ],       
            columnDefs: [         
                {           
                    targets: 4, // Status column
                    render: function (data, type, full, meta) {             
                        return data; // HTML already formatted from backend
                    }         
                },         
                {            
                    targets: 5, // Action column
                    render: function (data, type, full, meta) {             
                        return data; // HTML already formatted from backend
                    }         
                }       
            ],       
            order: [[0, 'desc']], // Order by first column descending
            pageLength: 25,
            responsive: true
        };     
        
        // Initialize DataTable
        var table = $(dt_ajax_table).DataTable(config);
        
        // Store table instance globally for reloading
        window.programsTable = table;
    }    
    
    // Handle search button click
    $(document).on('click', '#search', function() {     
        if (window.programsTable) {
            window.programsTable.ajax.reload();
        }
    });    
    
    // Handle Add to Term button click   
  $(document).on('click', '.add-to-term', function () {
      var programId = $(this).data('program-id');
      var termId = $(this).data('term-id');
      var programName = $(this).data('program-name');
      var button = $(this);

      console.log('Button clicked with data:', {
          programId: programId,
          termId: termId,
          programName: programName,
          ajaxUrl: add_term_program
      });

      if (!programId || !termId) {
          Swal.fire({
              icon: 'warning',
              title: 'Missing Data',
              text: 'Program ID or Term ID is missing. Please try again.'
          });
          return;
      }

      Swal.fire({
          title: 'Are you sure?',
          text: 'Do you want to assign "' + programName + '" to this term?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes, assign it!',
          cancelButtonText: 'Cancel'
      }).then((result) => {
          if (result.isConfirmed) {
              button.prop('disabled', true).html('<i class="ti ti-loader"></i> Adding...');

              $.ajax({
                  url: add_term_program,
                  type: 'POST',
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                      'X-Requested-With': 'XMLHttpRequest'
                  },
                  data: {
                      term_id: termId,
                      program_id: programId
                  },
                  beforeSend: function () {
                      console.log('Sending AJAX request to:', add_term_program);
                      console.log('With data:', { term_id: termId, program_id: programId });
                  },
                  success: function (response) {
                      console.log('Raw success response:', response);

                      let parsedResponse = (typeof response === 'string') ? JSON.parse(response) : response;

                      if (parsedResponse.success) {
                          Swal.fire({
                              icon: 'success',
                              title: 'Assigned!',
                              text: 'Program successfully assigned to term.'
                          }).then(() => {
                              if (parsedResponse.term_sell_program_id) {
                                  let redirectUrl = program_details.replace('term_sell_program_id', parsedResponse.term_sell_program_id);
                                  window.location.href = redirectUrl;
                              } else {
                                  if (window.programsTable) {
                                      window.programsTable.ajax.reload();
                                  }
                              }
                          });
                      } else {
                          Swal.fire({
                              icon: 'error',
                              title: 'Error',
                              text: parsedResponse.message || 'Unknown error occurred.'
                          });
                          button.prop('disabled', false).html('<i class="ti ti-plus"></i> Assign');
                      }
                  },
                  error: function (xhr, status, error) {
                      console.error('AJAX Error:', {
                          status: xhr.status,
                          responseText: xhr.responseText,
                          error: error
                      });

                      let errorMessage = 'An error occurred while assigning the program.';

                      if (xhr.responseText) {
                          try {
                              let errorResponse = JSON.parse(xhr.responseText);
                              if (errorResponse.message) {
                                  errorMessage = errorResponse.message;
                              }
                          } catch (e) {
                              errorMessage = 'Server returned: ' + xhr.status + ' ' + xhr.statusText;
                          }
                      } else if (xhr.status === 419) {
                          errorMessage = 'CSRF token mismatch. Please refresh the page.';
                      } else if (xhr.status === 404) {
                          errorMessage = 'Route not found. Please check the route.';
                      }

                      Swal.fire({
                          icon: 'error',
                          title: 'Request Failed',
                          text: errorMessage
                      });

                      button.prop('disabled', false).html('<i class="ti ti-plus"></i> Assign');
                  }
              });
          }
      });
  });

  // Handle unassign program
  $(document).on('click', '.unassign-program', function(e) {
      e.preventDefault();
      
      var termSellProgramId = $(this).data('term-sell-program-id');
      var programName = $(this).data('program-name');
      var button = $(this);
      
      // Show confirmation dialog with SweetAlert2
      Swal.fire({
          title: 'Are you sure?',
          text: 'Do you want to unassign "' + programName + '"? This will delete all program details as well.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes, unassign it!'
      }).then((result) => {
          if (result.isConfirmed) {
              
              // Show loading state
              button.html('<i class="ti ti-loader me-2"></i>Unassigning...');
              button.prop('disabled', true);
              
              $.ajax({
                  url: sell_unassigned,
                  type: 'POST',
                  data: {
                      _token: $('meta[name="csrf-token"]').attr('content'),
                      term_sell_program_id: termSellProgramId
                  },
                  success: function(response) {
                      if (response.success) {
                          // Show success message
                          Swal.fire('Success!', response.message, 'success');
                          
                          // Refresh the DataTable using the global instance
                          if (window.programsTable) {
                              window.programsTable.ajax.reload();
                          }
                      } else {
                          // Show error message
                          Swal.fire('Error!', response.message, 'error');
                          
                          // Reset button state
                          button.html('<i class="ti ti-minus me-2"></i>Unassign');
                          button.prop('disabled', false);
                      }
                  },
                  error: function(xhr, status, error) {
                      // Parse error message
                      var errorMessage = 'Error occurred while unassigning program.';
                      if (xhr.responseJSON && xhr.responseJSON.message) {
                          errorMessage = xhr.responseJSON.message;
                      }
                      
                      // Show error message
                      Swal.fire('Error!', errorMessage, 'error');
                      
                      // Reset button state
                      button.html('<i class="ti ti-minus me-2"></i>Unassign');
                      button.prop('disabled', false);
                  }
              });
          }
      });
  });

});