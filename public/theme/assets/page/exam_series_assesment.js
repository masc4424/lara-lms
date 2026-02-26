'use strict';
var url = route_assesment;
var type = 'rpa';
window.onload = (function () {

    fetchRapaAssesment(url, type);

    var dt_ajax_table = '.datatables-ajax';

    if ($(dt_ajax_table).length > 0) {
        var page = $('.card-datatable').data('page'),
            ajaxUrl = $('.card-datatable').data('ajax-url');

        var config = {
            ajax: ajaxUrl, // Corrected ajax configuration
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },
            columns: [
                // { data: 'id', name: 'id', width: '5%' },
                { data: 'term', name: 'term', width: '20%' },
                { data: 'university_program', name: 'university_program', width: '20%' },
                { data: 'program_name', name: 'program_name', width: '20%' },
                { data: 'application_status', name: 'application_status', width: '20%' },
                { data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center" }
            ],
            columnDefs: [
            //     {
            //         // For Checkboxes
            //         targets: 0,
            //         searchable: false,
            //         orderable: false,
            //         render: function (data, type, full, meta) {
            //             return '<input type="checkbox" class="dt-checkboxes form-check-input" name="id[]" data-tab="#navs-justified-profile" value="' + data + '">';
            //         },
            //         checkboxes: {
            //             selectRow: false,
            //             selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
            //         }
            //     }
            {
                targets: 3, // Assuming the application_status is in the 4th column (0-based index)
                render: function (data, type, full, meta) {
                    var $status_number = full['application_status']; // Fetch the status value
                    var $status = {
                        'i': { title: 'In Progress', class: 'bg-label-warning' }, // Use 'warning' for in progress
                        'c': { title: 'Complete', class: 'bg-label-success' },     // Use 'success' for complete
                        'r': { title: 'Reject', class: 'bg-label-danger' }         // Use 'danger' for reject
                    };
            
                    // Check if the status is defined
                    if (typeof $status[$status_number] === 'undefined') {
                        return data; // Return raw data if no matching status found
                    }
            
                    // Return a badge with appropriate styling
                    return (
                        '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
                    );
                }
            }
            
            ],
            
            order: [],
            select: {
                style: 'multi',
                selector: 'td:first-child .dt-checkboxes'
            }
        };

        loadDT(dt_ajax_table, config); // Ensure loadDT is defined elsewhere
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
                        
                        if(response.redirect_url) {

                            Swal.fire({
                            title: response.success,
                            text: response.success_details,
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            confirmButtonText: 'Next',
                            buttonsStyling: false
                            }).then(function (result) {
                                if (result.value) {
                                window.location = response.redirect_url;
                                }
                            });
                        
                        } else {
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
                                    console.log(1212);
                                    $("#"+response.change_date).html(response.date);
                                    $("#"+response.change_date).removeClass('btn btn-primary');

                                }
                            });
                        }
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
            vertical_name: {
                required: true,
            },
            vertical_code: {
                required: true,
            },
            organization_code: {
                required: true,
            },
        },
        messages: {
            vertical_name: {
                required: "Please enter vertical name",
            },
            vertical_code: {
                required: "Please enter vertical code",
            },
            organization_code: {
                required: "Select at least one entity",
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
                    loadDatePicker();
                }
            },
            error: function () {
                toastr.error("Something went wrong! Please try again");
            }
        });
    });

    $(document).on('submit', '.form-delete', function (event) {
        event.preventDefault();
        var termText = $(this).data('title'),
            data = $(this).serialize(),
            action = $(this).attr('action');
        Swal.fire({
            title: 'Are you sure you want to delete ' + termText + ' ?',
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
                    success: function (response) {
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
                            });
                        }
                    },
                    error: function () {
                        toastr.error("Something went wrong! Please try again");
                    }
                });
            }
        });
    });

    function fetchRapaAssesment(url, type){
	console.log(url);    
    
	    $.ajax({
            url: url,
            method: 'GET',
            dataType:'json',
            success: function (result) {
                if(type == "rpa"){
                    if(result.status == 'error'){
                        $('#rpa-blnk').removeClass('d-none');
                        $('#rpa-tab').addClass('d-none');
                    } else {                   

                        $('#rpa-blnk').addClass('d-none');
                        $('#rpa-tab').removeClass('d-none');
                        $('#rpa-data').html(result.html);
                        //$('#rpa-gd_data').html(result.htmlgd);
                       // $('#rpa-pi_data').html(result.htmlpi);
                    }
                } else {
                    if(result.status == 'error'){
                        $('#ra-blnk').removeClass('d-none');
                        $('#ra-tab').addClass('d-none');
                    } else {                   

                        $('#ra-blnk').addClass('d-none');
                        $('#ra-tab').removeClass('d-none');
                        $('#ra-data').html(result.html);
                        //$('#ra-gd_data').html(result.htmlgd);
                        //$('#ra-pi_data').html(result.htmlpi);
                    }
                }
               
            },
            error: function (err) {
            // check the err for error details
            },
            complete:function(){
                loadTooltip();
            }
	    }); // ajax call closing
    }

    $(document).on('click','#rpa-btn', function(e){
        url = $(this).data('action');
        type = 'rpa';
        fetchRapaAssesment(url, type);
    });

    $(document).on('click','#ra-btn', function(e){
        url = $(this).data('action');
        type = 'ra';
        fetchRapaAssesment(url, type);
    });

    $(document).on('change', '#rapa_exam_type_id', function(e){
        const selectedText = $(this).find('option:selected').text();
        console.log(selectedText);
        $('#rapa_schedule_name').val(selectedText);
    });

    // Generate Assesment //
    




});