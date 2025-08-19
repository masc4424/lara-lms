'use strict';
var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-' + exam_type;
//Datatable
window.onload = (function () {
    if ($(dt_ajax_table).length > 0) {

        var page = $('.card-datatable').data('page'),
            ajaxUrl = $('.card-datatable').data('ajax-url');

        var config = {
            ajax: ajaxUrl,
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },

            searching: false,
            paging: false,

            columns: [
                { data: 'name', name: 'name', width: '20%' },
                { data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center" }
            ],
            columnDefs: [
                {
                    targets: [0, 1],
                    orderable: false
                }
            ],
            
            order: [],
            select: {
                style: 'multi',
                selector: 'td:first-child .dt-checkboxes'
            }
        };
        loadDT(dt_ajax_table, config);
    }



    $(document).on('click', '#search', function () {
        config.data = {

            exam_name: $('#exam_name').val(),
            sort_by: $('#sort_by').val(),
            status: $('#status').val(),
            exam_type: exam_type,

            datatable: true
        };
        loadDT(dt_ajax_table, config);
    });



    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        exam_type = $(e.target).data("exam-type");
        dt_ajax_table = '.datatables-ajax-' + exam_type;
        page = $('.card-datatable[data-exam-type="' + exam_type + '"]').data('page');
        config.url = $('.card-datatable[data-exam-type="' + exam_type + '"]').data('ajax-url')
        config.language = {
            searchPlaceholder: "Search " + page.toLowerCase() + " here",
        };
        config.data = {
            datatable: true,
            exam_type: exam_type,
        };
        loadDT(dt_ajax_table, config);
    });

    // Get Form
    $(document).on('click', '.form-open', function () {
        var id = $(this).data('id'),
            title = $(this).data('title'),
            ajaxFormUrl = $(this).data('action');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "get",
            url: ajaxFormUrl,
            data: { id: id },
            dataType: "json",
            beforeSend: function () {
                $('.modal[data-id="commonModal"] .modal-title').html(title);
                $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
                $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
                $('.modal[data-id="commonModal"]').modal('show');
            },
            success: function (data) {
                if (data.error) {
                    toastr.error(data.error);
                    $('.modal[data-id="commonModal"]').modal('hide');
                } else {
                    $('.modal[data-id="commonModal"] form').attr('action', data.action)
                    $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                    $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                    $('.modal[data-id="commonModal"]').modal('show');
                    loadDateTimePicker();
                }

            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                toastr.error("Something went wrong! Please try again");
            }
        });
    })

    // Change Status
    $(document).on('click', '.change-status', function () {
        var id = $(this).data('id');
        var status = $(this).data('inverse-status');
        if (id && status) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                url: ajaxUpdateStatusUrl,
                dataType: "json",
                data: { id: id, status: status },
                success: function (response) {
                    if (response.error) {
                        toastr.error(response.error);
                    } else {
                        toastr.success(response.success);
                        loadDT(dt_ajax_table, config);
                    }
                },
                error: function (XMLHttpRequest, textStatus, errorThrown) {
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
        submitHandler: function (form) {
            var data = $(form).serialize();
            $.ajax({
                url: $(form).attr('action'),
                data: data,
                type: 'POST',
                success: function (response) {
                    $('.modal[data-id="commonModal"]').modal('hide');
                    if (response.errors) {
                        Swal.fire({
                            title: 'Warning',
                            html: ajaxError(response.errors),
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
                            text: response.success_details,
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    }
                },
                error: function (XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Something went wrong! Please try again");
                }
            });
        }
    });

    $('#validation-form').validate({
        rules: {
            start_time: {
                required: true,
            },
            end_at: {
                required: true,
            },
            academic_group_id: {
                required: true,
            },
            academic_struct_id: {
                required: true,
            },
            course_template_header_id: {
                required: true,
            }
        },
        messages: {
            start_time: {
                required: "Please choose start date & time",
            },
            end_at: {
                required: "Please choose end date & time",
            },
            academic_group_id: {
                required: "Select atleast one group",
            },
            academic_struct_id: {
                required: "Select atleast one level",
            },
            course_template_header_id: {
                required: "Choose one template",
            }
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


    $(document).on('change', '.form-check-input', function () {
        var currentTab = $(this).data('tab');
        console.log(currentTab);
        btnEnableDisable(currentTab);
    });

    function btnEnableDisable(currentTab) {
        if ($(currentTab).find('input.dt-checkboxes:checked').length > 0) {
            if ($(currentTab).find('button.attenanceBtn').hasClass('attenanceBtn')) {
                $(currentTab).find('button.attenanceBtn').removeClass('btn-secondary').addClass('btn-primary');
            }
            $(currentTab).find('button.attenanceBtn').prop('disabled', false);
        } else {
            if ($(currentTab).find('button.attenanceBtn').hasClass('attenanceBtn')) {
                $(currentTab).find('button.attenanceBtn').removeClass('btn-primary').addClass('btn-secondary');
            }
            $(currentTab).find('button.attenanceBtn').prop('disabled', true);
        }
    }

    $(document).on('click', '.mark_attendance', function (e) {
        console.log(1);
        var examination_id = $(this).closest('tr').find('select').val();
        var attendence_status = $(this).val();
        var exam_schedule_foil_id = $(this).data('foil');
        if (examination_id != '') {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                url: attendanceMarkUrl,
                dataType: "json",
                data: { examination_id: examination_id, attendence_status: attendence_status, exam_schedule_foil_id: exam_schedule_foil_id },
                success: function (response) {
                    if (response.error) {
                        toastr.error(response.error);
                    } else {
                        toastr.success(response.success);
                        loadDT(dt_ajax_table, config);
                    }
                },
                error: function (XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Something went wrong! Please try again");
                }
            });
        } else {
            toastr.error("Please select exam paper.");
        }

    });
});