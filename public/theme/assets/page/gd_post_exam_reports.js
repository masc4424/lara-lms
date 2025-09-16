'use strict';

window.onload = (function () {

    var dt_ajax_table = '.datatables-ajax';

    if ($(dt_ajax_table).length > 0) {
        var page = $('.card-datatable').data('page'),
            ajaxUrl = $('.card-datatable').data('ajax-url');

        var config = {
            ajax: ajaxUrl,
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },
            columns: [
                { data: 'rapa_schedule_id', name: 'rapa_schedule_id', width: '5%' },
                { data: 'name', name: 'name', width: '25%' },
                { data: 'application_start_on', name: 'application_start_on', width: '20%' },
                { data: 'schedule', name: 'schedule', width: '20%' },
                { data: 'assessments', name: 'assessments', width: '20%' },
                { data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center" }
            ],
            columnDefs: [
                {
                    targets: 0,
                    searchable: false,
                    orderable: false,
                    render: function (data, type, full, meta) {
                        return '<input type="checkbox" class="dt-checkboxes form-check-input" name="id[]" data-tab="#navs-justified-profile" value="' + data + '">';
                    },
                    checkboxes: {
                        selectRow: false,
                        selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
                    }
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
        entity_name: $('#entity_name').val(),
        vertical_name: $('#vertical_name').val(),
        vertical_code: $('#vertical_code').val(),
        datatable: true
      };
      loadDT(dt_ajax_table, config);
    });

    // Validation
    $.validator.setDefaults({
        submitHandler: function (form) {
            var data = $(form).serialize();
            $.ajax({
                url: $(form).attr('action'),
                data: data,
                type: 'POST',
                success: function (response) {
                    $('.modal[data-id="commonModal"]').modal('hide');
                    if (response.error) {
                        toastr.error(response.error);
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
                        }).then(function () {
                            if (response.success) {
                                
                                loadDT(dt_ajax_table, config);
                                $('#slot-empty').addClass('d-none');
                                $('#slottable-div').removeClass('d-none');
                                window.location = response.redirect_url;
                            }
                        });
                    }
                },
                error: function () {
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
            application_start_on: {
                required: true,
            },
            application_end_at: {
                required: true,
            },
            exam_start_date: {
                required: true,
            },
            exam_end_date: {
                required: true,
            },
        },
        messages: {
            name: {
                required: "Please enter name",
            },
            application_start_on: {
                required: "Please enter application start date",
            },
            application_end_at: {
                required: "Please enter application end date",
            },
            exam_start_date: {
                required: "Please enter exam end date",
            },
            exam_end_date: {
                required: "Please enter exam end date",
            },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });

    // Get Form
    $(document).on('click', '.form-open', function () {
        var title = $(this).data('title'),
            ajaxFormUrl = $(this).data('action');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "GET",
            url: ajaxFormUrl,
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
                    $('.modal[data-id="commonModal"] form').attr('action', data.action);
                    $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                    $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                    $('.modal[data-id="commonModal"]').modal('show');
                    loadModalSelect2();
                    loadDateTimePicker();
                }
            },
            error: function () {
                toastr.error("Something went wrong! Please try again");
            }
        });
    });

    $(document).on('submit', '.form-delete', function(event) {
        event.preventDefault();
        var termText = $(this).data('title'),
            data = $(this).serialize(),
            action = $(this).attr('action');
        Swal.fire({
          title: 'Are you sure you want to delete '+termText+' ?',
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
                    window.location.href = response.redirect_url;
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
});