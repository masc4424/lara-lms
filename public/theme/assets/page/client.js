'use strict';


var dt_ajax_table = '.datatables-ajax',
page = $('.card-datatable').data('page'),
ajaxUrl = $('.card-datatable').data('ajax-url');


    $(function () {
        if (dt_ajax_table.length) {
            var config = {
                url: ajaxUrl,
                language: {
                    searchPlaceholder: "Search "+page.toLowerCase()+" here",
                },
                columns: [
                    // {data: 'client_id', width: '5%'},
                    {data: 'name', name: 'name', width: '15%'},
                    {data: 'code', name: 'code', width: '15%'},
                    {data: 'active_from', name: 'active_from', width: '15%'},
                    {data: 'active_to', name: 'active_to', width: '15%'},
                    {data: 'is_active', name: 'is_active', width: '10%'},
                    {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false}
                    //{data: 'terms', name: 'terms', width: '30%'},
                    //{data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
                ],
                columnDefs  : [
                    {
                    targets: 0,
                    searchable: false,
                    orderable: false,
                    // render: function (data, type, full, meta) {
                    //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
                    // },
                    // checkboxes: {
                    //     selectRow: true,
                    //     selectAllRender: '<input type="checkbox" class="form-check-input">'
                    // }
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
                    // { 
                    // targets: 3 , 
                    // orderable:  false,
                    // }
                ],
                order: [],
                select: {
                    style: 'multi'
                }
                };
                loadDT(dt_ajax_table, config);
        }

        // Change Status
        $(document).on('click', '.change-status', function() {
            var client_id = $(this).data('id'),
                status = $(this).data('inverse-status'),
                ajaxUpdateStatusUrl = $(this).data('action');
            if(client_id && status)
            {
            $.ajax({
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type:"post",
                url: ajaxUpdateStatusUrl,
                dataType : "json",
                data: {client_id:client_id,status:status},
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


      

    }   

    
);