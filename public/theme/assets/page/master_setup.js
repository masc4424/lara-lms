'use strict';
var header_code = $('.card-datatable.active').data('header'),
    page = $('.card-datatable.active').data('page'),
    ajaxUrl = $('.card-datatable.active').data('ajax-url'),
    emptyTitle = $('.card-datatable.active').data('empty-title'),
    emptySubTitle = $('.card-datatable.active').data('empty-subtitle'),
    dt_ajax_table = '.datatables-'+header_code;

//Datatable
window.onload = (function () {
  if ($(dt_ajax_table).length>0) {
    var emptyTableHtml  = '<div class="card-body">';
        emptyTableHtml += (emptyTitle) ? '<h5 class="card-title">'+emptyTitle+'</h5>' : '';
        emptyTableHtml += (emptySubTitle) ? '<p class="card-text">'+emptySubTitle+'</p>' : '';
        emptyTableHtml += $('#add_button_'+header_code).html();
        emptySubTitle  += '</div>';
    var config = {
      url: ajaxUrl,
      language: {
        emptyTable: emptyTableHtml,
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      data: {
        datatable:true,
        header_code:header_code,
      }
    }
    if(header_code=='client_setting'){
      config.columns = [
        {data: 'prop_label', name: 'prop_label'},
        {data: 'prop_value', name: 'prop_value'},
        {data: 'is_active', name: 'is_active'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ]
    }
    else if(header_code=='master_setup_faq'){
      config.columns = [
        {data: 'name', name: 'name', className: 'text-wrap tooltip-cell'},
        {data: 'category_name', name: 'category_name'},
        {data: 'users_support', name: 'users_support', orderable: false},
        {data: 'platforms', name: 'platforms', orderable: false},        
        {data: 'is_active', name: 'is_active'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 0, // Target the name column (first column)
          render: function (data, type, full, meta) {
            if (type === 'display') {
              // Extract text content from HTML if present
              var textContent = data;
              if (typeof data === 'string' && data.includes('<')) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                textContent = tempDiv.textContent || tempDiv.innerText || '';
              }
              
              // Add tooltip attributes directly to the existing div if present
              if (typeof data === 'string' && data.includes('<div')) {
                return data.replace('<div class="truncate">', 
                  '<div class="truncate" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '">');
              } else {
                // If no div, wrap with span but with no extra styling
                return '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '" style="display: inline; padding: 0; margin: 0;">' + 
                      data + 
                      '</span>';
              }
            }
            return data;
          }
        },
        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var roles = [];

              if (full['users_support_staff'] == 'y') {
                roles.push("Staff");
              }
              if (full['users_support_teacher'] == 'y') {
                roles.push("Teacher");
              }
              if (full['users_support_students'] == 'y') {
                roles.push("Student");
              }

              return roles.join(', ');
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var platforms = [];

              if (full['platforms_website'] == 'y') {
                platforms.push("Website");
              }
              if (full['platforms_mobile'] == 'y') {
                platforms.push("Mobile");
              }

              return platforms.join(', ');
          }
        },
        { 
          targets: 5, 
          orderable:  false
        }
      ]
    }
    else if(header_code == 'master_setup_external_link') {
        config.columns = [
            {data: 'name', name: 'name', className: 'text-wrap'},
            {data: 'is_active', name: 'is_active'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
        ];
        config.columnDefs = [
            {
                targets: 1,
                render: function (data, type, full, meta) {
                    var $status_number = full['is_active'];
                    var $status = {
                        'y': { title: 'Active', class: ' bg-label-success' },
                        'n': { title: 'Inactive', class: ' bg-label-danger' },
                    };
                    if (typeof $status[$status_number] === 'undefined') {
                        return data;
                    }
                    return (
                      '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
                    );
                }
                
            },
            
            { 
                targets: 2, 
                orderable: false
            }
        ];
    }
  
    else if(header_code=='master_setup_po'){
      config.columns = [
        {data: 'name', name: 'name', className: 'text-wrap tooltip-cell'},
        {data: 'po_status_count', name: 'po_status_count'},
        {data: 'po_count', name: 'po_count', orderable: false}, 
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 0, // Target the name column (first column)
          render: function (data, type, full, meta) {
            if (type === 'display') {
              // Extract text content from HTML if present
              var textContent = data;
              if (typeof data === 'string' && data.includes('<')) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                textContent = tempDiv.textContent || tempDiv.innerText || '';
              }
              
              // Add tooltip attributes directly to the existing div if present
              if (typeof data === 'string' && data.includes('<div')) {
                return data.replace('<div class="truncate">', 
                  '<div class="truncate" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '">');
              } else {
                // If no div, wrap with span but with no extra styling
                return '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '" style="display: inline; padding: 0; margin: 0;">' + 
                      data + 
                      '</span>';
              }
            }
            return data;
          }
        },
        {/*
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }*/
        },
        { 
          targets: 1, 
          orderable:  false
        }
      ]
    }   
    else if(header_code=='master_setup_section' && client_setting == 'section_with_order'){
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'manual_order', name: 'manual_order', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 3, 
          orderable:  false
        }
      ]
    } 

    else if(header_code=='bulk_assign_grading_scheme'){
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'gd_name', name: 'gd_name', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ]
    } 

    else if(header_code=='master_setup_authority'){
      config.columns = [
        {data: 'authority_id', name: 'authority_id', width: '20%'},
        {data: 'code', name: 'code', width: '20%'},
        {data: 'name', name: 'name', width: '20%'},
        {data: 'signature', name: 'signature', width: '20%'},
        {data: 'start_date', name: 'start_date', width: '20%'},
        {data: 'end_date', name: 'end_date', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 3,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        {
          targets: 4,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        {
          targets: 5,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        { 
          targets: 6, 
          orderable:  false
        }
      ]
    } 

    else {
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];

      config.columnDefs= [
        {
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ],
      config.order = []
    }
    loadDT(dt_ajax_table, config);
  }

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    header_code = $(e.target).data("header");
    dt_ajax_table = '.datatables-'+header_code;
    page = $('.card-datatable[data-header="'+header_code+'"]').data('page');
    emptyTitle = $('.card-datatable[data-header="'+header_code+'"]').data('empty-title');
    emptySubTitle = $('.card-datatable[data-header="'+header_code+'"]').data('empty-subtitle');
    var emptyTableHtml  = '<div class="card-body">';
        emptyTableHtml += (emptyTitle) ? '<h5 class="card-title">'+emptyTitle+'</h5>' : '';
        emptyTableHtml += (emptySubTitle) ? '<p class="card-text">'+emptySubTitle+'</p>' : '';
        emptyTableHtml += $('#add_button_'+header_code).html();
        emptySubTitle  += '</div>';
    config.url = $('.card-datatable[data-header="'+header_code+'"]').data('ajax-url')
    config.language = {
      emptyTable: emptyTableHtml,
      searchPlaceholder: "Search "+page.toLowerCase()+" here",
    };
    config.data = {
      datatable:true,
      header_code:header_code,
    };
    //Aivie Ladge-webel 26.12.23
    if(header_code=='client_setting'){
      config.columns = [
        {data: 'prop_label', name: 'prop_label'},
        {data: 'prop_value', name: 'prop_value'},
        {data: 'is_active', name: 'is_active'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ]
    }
    else if(header_code=='master_setup_faq'){
      config.columns = [
        {data: 'name', name: 'name', className: 'text-wrap tooltip-cell'},
        {data: 'category_name', name: 'category_name'},
        {data: 'users_support', name: 'users_support', orderable: false},
        {data: 'platforms', name: 'platforms', orderable: false},        
        {data: 'is_active', name: 'is_active'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 0, // Target the name column (first column)
          render: function (data, type, full, meta) {
            if (type === 'display') {
              // Extract text content from HTML if present
              var textContent = data;
              if (typeof data === 'string' && data.includes('<')) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                textContent = tempDiv.textContent || tempDiv.innerText || '';
              }
              
              // Add tooltip attributes directly to the existing div if present
              if (typeof data === 'string' && data.includes('<div')) {
                return data.replace('<div class="truncate">', 
                  '<div class="truncate" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '">');
              } else {
                // If no div, wrap with span but with no extra styling
                return '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '" style="display: inline; padding: 0; margin: 0;">' + 
                      data + 
                      '</span>';
              }
            }
            return data;
          }
        },
        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var roles = [];

              if (full['users_support_staff'] == 'y') {
                roles.push("Staff");
              }
              if (full['users_support_teacher'] == 'y') {
                roles.push("Teacher");
              }
              if (full['users_support_students'] == 'y') {
                roles.push("Student");
              }

              return roles.join(', ');
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var platforms = [];

              if (full['platforms_website'] == 'y') {
                platforms.push("Website");
              }
              if (full['platforms_mobile'] == 'y') {
                platforms.push("Mobile");
              }

              return platforms.join(', ');
          }
        },
        { 
          targets: 5, 
          orderable:  false
        }
      ]
    }
    else if(header_code=='master_setup_po'){
      config.columns = [
        {data: 'name', name: 'name', className: 'text-wrap tooltip-cell'},
        {data: 'po_status_count', name: 'po_status_count'},
        {data: 'po_count', name: 'po_count', orderable: false}, 
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 0, // Target the name column (first column)
          render: function (data, type, full, meta) {
            if (type === 'display') {
              // Extract text content from HTML if present
              var textContent = data;
              if (typeof data === 'string' && data.includes('<')) {
                var tempDiv = document.createElement('div');
                tempDiv.innerHTML = data;
                textContent = tempDiv.textContent || tempDiv.innerText || '';
              }
              
              // Add tooltip attributes directly to the existing div if present
              if (typeof data === 'string' && data.includes('<div')) {
                return data.replace('<div class="truncate">', 
                  '<div class="truncate" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '">');
              } else {
                // If no div, wrap with span but with no extra styling
                return '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' + textContent + '" style="display: inline; padding: 0; margin: 0;">' + 
                      data + 
                      '</span>';
              }
            }
            return data;
          }
        },
        {/*
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }*/
        },
        { 
          targets: 1, 
          orderable:  false
        }
      ]
    } 
    else if(header_code=='master_setup_section' && client_setting == 'section_with_order'){
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'manual_order', name: 'manual_order', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 3, 
          orderable:  false
        }
      ]
    }
    
    else if(header_code=='bulk_assign_grading_scheme'){
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'gd_name', name: 'gd_name', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ]
    } 

    else if(header_code=='master_setup_authority'){
      config.columns = [
        {data: 'authority_id', name: 'authority_id', width: '20%'},
        {data: 'code', name: 'code', width: '20%'},
        {data: 'name', name: 'name', width: '20%'},
        {data: 'signature', name: 'signature', width: '20%'},
        {data: 'start_date', name: 'start_date', width: '20%'},
        {data: 'end_date', name: 'end_date', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];
      config.columnDefs= [
        {
          targets: 3,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        {
          targets: 4,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        {
          targets: 5,
            render: function (data, type, full, meta) {
              return data ? data : '-';
          }
        },
        { 
          targets: 6, 
          orderable:  false
        }
      ]
    }
    
    else{
      config.columns = [
        {data: 'name', name: 'name', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ];

      config.columnDefs= [
        {
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ]
    }
    // Get the current URL
    var currentUrl = new URL(window.location.href);
    // Modify the query parameters
    currentUrl.searchParams.set('code', header_code);
    // Update the browser's URL without reloading the page
    window.history.pushState({}, '', currentUrl);
    loadDT(dt_ajax_table, config);      
  });

  // Get Form
  $(document).on('click', '.form-open', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{header_code:header_code,id:id},
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadDateTimePicker();
          loadModalSelect2();
          // Wait for DOM update to finish
          setTimeout(function() {
            var dt_basic_table = '.datatables-basic';

            // Check if the datatable-basic class exists inside the loaded HTML
            if ($('.modal[data-id="commonModal"] ' + dt_basic_table).length > 0) {
              var config = {
                language: {
                  searchPlaceholder: "Search " + page.toLowerCase() + " here",
                },
                paging:false,
                searching:true,
                info:false,
                lengthChange:false,
                columnDefs: [
                  {
                    targets: 0,
                    className:'text-center',
                    orderable:false
                  }
                ],
                order: [1],
              };
              loadStaticDT(dt_basic_table, config);
            }
          }, 100); // small delay ensures modal content is inserted
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {header_code:header_code,id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      //var data = $(form).serialize();
      var data = new FormData($(form)[0]);//Aivie Ladge-webel 28.12.23
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        cache: false,//Aivie Ladge-webel 28.12.23
        contentType: false,//Aivie Ladge-webel 28.12.23
        processData: false,//Aivie Ladge-webel 28.12.23
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter name",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var text = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete '+text+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  $(document).on('submit', '.form-delete-for-allpo-by-degree', function(event) {
    event.preventDefault();
    var text = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are You Sure ?',
      html: '<p>Deleting POs will also remove COs mapped in the courses assigned in the programs of '+ text +' Degree.</p>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Remove it',
      cancelButtonText: 'No, Don’t Remove',
      customClass: {
        confirmButton: 'btn bg-label-primary',
        cancelButton: 'btn btn-primary me-3',
        title: 'text-danger'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  // Get Form /Aivie Ladge-webel 20.12.23
  $(document).on('click', '.form-open-setting', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action'),
        propkey = $(this).data('propkey');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{header_code:header_code,propkey:propkey,id:id},
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadDateTimePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $('#settings-form').validate({
    rules: {
      logo: {
        required: true,
        extension: "jpg|jpeg|png"
      },
    },
    messages: {
      logo: {
        required: "Please choose logo",
        extension: "Please upload file in these format only (jpg, jpeg, png)."
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $('input[name="colorOptions"]').on("click", function () {
    changeColor($(this).attr("onclick").match(/'(.*?)'/)[1]); // Extract color from onclick
});

$(document).on('change', '.checkall', function() {
    $('.multi_mst_course').prop('checked', $(this).prop('checked'));
});

$(document).on('change', '.multi_mst_course', function() {
  if ($('.multi_mst_course:checked').length === $('.multi_mst_course').length) {
      $('.checkall').prop('checked', true);
  } else {
      $('.checkall').prop('checked', false);
  }
});
});
function updateButtonText(text) {
  var button = document.getElementById('previewButton');
  
  button.innerHTML = '';
  
  var icon = document.createElement('i');
  icon.className = 'ti ti-arrow-up-right';
  button.appendChild(icon);
  
  var displayText = text || 'Display Text';
  button.appendChild(document.createTextNode(displayText));
}
function changeColor(color) {
  $("#previewButton").css("background-color", color);
  
  $(".color-option").removeClass("border-secondary shadow");
  
  let selectedColor = $('input[name="colorOptions"]:checked').attr("id");
  $(`label[for="${selectedColor}"]`).addClass("border-secondary shadow");
}
function validateFileSize(input) {
  const file = input.files[0];
  const maxFileUploadSize = 50; // in KB
  const maxSize = Number(maxFileUploadSize) * 1024;

  if (file.size > maxSize) {
    alert("File size exceeds "+maxFileUploadSize+" KB. Please upload a smaller file.");
    input.value = ''; // Clear the input
  }
}
