'use strict';

window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax',
        page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');

    if ($(dt_ajax_table).length) {
        var config = {
            processing: true,
            serverSide: true,
            ajax: {
                url: ajaxUrl,
                type: "GET"
            },
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },
            searching: false,
            columns: [
                { data: 'full_name', name: 'full_name' },
                { data: 'course_name', name: 'course_name' },
                { data: 'classes_attended', name: 'classes_attended' },
                { data: 'attendance', name: 'attendance' },
            ],
            columnDefs: [
              {
                targets: 1,
                render: function ( data, type, row ) {
                  if(data) {
                    var course_array = data.split(',');
                    return course_array.length > 1 ? course_array[0]+'<a href="javascript:void(0);" aria-controls="offcanvasEnd1" class="side_modal_open" data-action="'+semesterAttendanceCourseUrl+'" data-bs-html="true" data-bs-content="'+course_array.join(', ')+'" data-bs-original-title="COURSE"> +'+(course_array.length-1)+' more</a>' : data;
                  } else {
                    return data;
                  }
                }
              },
            ],
            order: [],
            dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',  // Ensures buttons show up
            buttons: [
                {
                    extend: 'collection',
                    className: 'btn btn-label-primary dropdown-toggle',
                    text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export Detailed Report</span>',
                    buttons: [
                        // {
                        //     extend: 'csv',
                        //     text: '<i class="ti ti-file-text me-1"></i>CSV',
                        //     className: 'dropdown-item',
                        //     exportOptions: { columns: [0, 1, 2] }
                        // },
                        // {
                        //     extend: 'excel',
                        //     text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                        //     className: 'dropdown-item',
                        //     exportOptions: { columns: [0, 1, 2] }
                        // },
                        // {
                        //     extend: 'pdf',
                        //     text: '<i class="ti ti-file-description me-1"></i>PDF',
                        //     className: 'dropdown-item',
                        //     exportOptions: { columns: [0, 1, 2] },
                        //     customize: function (doc) {
                        //         doc.styles.tableHeader.alignment = 'center';
                        //         doc.content[1].table.body.forEach(function (row) {
                        //             row.forEach(function (cell) {
                        //                 cell.alignment = 'center';
                        //             });
                        //         });
                        //         doc.content[1].margin = [80, 20, 80, 20];
                        //         doc.styles.tableHeader.fontSize = 12;
                        //         doc.styles.tableHeader.bold = true;
                        //         doc.content[1].table.widths = ['30%', '30%', '40%'];
                        //     }
                        // }
                    ]
                }
            ]
        };

        var table = $(dt_ajax_table).DataTable(config);
    }

    loadSelect2();

    $(document).on('click', '.side_modal_open', function() {
      var ajaxFormUrl = $(this).data('action');
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        dataType : "json",
        beforeSend:function(){         
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
          } else {
            $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });   
    });
});