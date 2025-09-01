// loadSelect2();
// loadDateTimePicker();
// $(function () {
//   var dt_ajax_table = '.datatables-ajax';
//   if ($(dt_ajax_table).length>0) {
//     var page = $('.card-datatable').data('page'),
//         ajaxUrl = $('.card-datatable').data('ajax-url');
//     var config = {
//       url: ajaxUrl,
//       language: {
//         searchPlaceholder: "Search "+page.toLowerCase()+" here",
//       },
//       columns: [
//         {data: 'checkbox', name: 'checkbox', width: '5%', orderable: false, searchable: false},
//         {data: 'name', name: 'name', width: '30%'},
//       ],
      
//       order: [],
//       select: {
//         style: 'multi',
//         selector: 'td:first-child .dt-checkboxes'
//       }
//     };   
//       loadDT(dt_ajax_table, config);
//   }
// });
// $(document).ready(function () {
//     $('#btnNext').on('click', function () {
//         $(this).hide();

//         $('#dataTableCard').removeClass('d-none');
//         $('#submitDiv').removeClass('d-none');
//     });
// });
// $(document).ready(function () {
//     $('#btnSubmit').prop('disabled', true);

//     $(document).on('change', '.program-checkbox', function () {
//         let selectedPrograms = $('.program-checkbox:checked').length;
//         $('#btnSubmit').prop('disabled', selectedPrograms === 0);
//     });

//     $(document).on('click', '#btnSubmit', function () {
//         let selectedPrograms = [];
//         $('.program-checkbox:checked').each(function () {
//             selectedPrograms.push($(this).val());
//         });

//         if (selectedPrograms.length === 0) {
//             console.log("Please select at least one University Program");
//             return;
//         }

//         let data = {
//             term_id: $('#term_id').val(),
//             category_calender_activity_id: $('#category_calender_activity_id').val(),
//             program_ids: $('#program_id').val(),   
//             start_on: $('#start_on').val(),
//             end_at: $('#end_at').val(),
//             university_programs: selectedPrograms,
//             _token: $('meta[name="csrf-token"]').attr('content')
//         };

//         $.ajax({
//             url: storeUrl,
//             type: "POST",
//             data: data,
//             dataType: "json",
//             success: function (res) {
//                 if (res.success) {
//                     window.location.href = res.redirect_url; // redirect from backend
//                 } else {
//                     console.log(res.message || "Something went wrong");
//                 }
//             },
//             error: function (xhr) {
//                 console.log(xhr.responseJSON?.message || "Server error occurred");
//             }
//         });
//     });
// });
loadSelect2();
loadDateTimePicker();

$(function () {
    var dt_ajax_table = '.datatables-ajax';
    var table; 

    if ($(dt_ajax_table).length > 0) {
        var ajaxUrl = $('.card-datatable').data('ajax-url');

        var config = {
            processing: true,
            serverSide: true,
            ajax: {
                url: ajaxUrl,
                type: 'POST',
                data: function (d) {
                    d.term_id = $('#term_id').val();
                    d.category_calender_activity_id = $('#category_calender_activity_id').val();
                    d.program_ids = $('#program_id').val();
                    d.start_on = $('#start_on').val();
                    d.end_at = $('#end_at').val();
                    d.validate_form = true;
                    d._token = $('meta[name="csrf-token"]').attr('content');
                }
            },
          
            columns: [
                {data: 'checkbox', name: 'checkbox', width: '5%', orderable: false, searchable: false},
                {data: 'name', name: 'name', width: '30%'}

            ],
            order: [],
            select: {
                style: 'multi',
                selector: 'td:first-child .dt-checkboxes'
            }
        };

        $('#btnNext').on('click', function () {
            if (!$('#validation-form').valid()) {
                return; // stop here if form has errors
            }

            // if ($(this).text() === 'Restore') {
            //     $('#dataTableCard').addClass('d-none');
            //     $('#submitDiv').addClass('d-none');
            //     $(this).text('Next').removeClass('btn-secondary').addClass('btn-primary');
            //     if (table) {
            //         table.clear().destroy();
            //         table = null;
            //     }
            //     return;
            // }
            if ($(this).text() === 'Restore') {
                location.reload();
                return;
            }

            if (!table) {
                table = $(dt_ajax_table).DataTable(config);
            } else {
                table.ajax.reload();
            }

            $('#dataTableCard').removeClass('d-none');
            $('#submitDiv').removeClass('d-none');
            $('#btnNext').text('Restore').removeClass('btn-primary').addClass('btn-secondary');
        });


         $('#btnSubmit').prop('disabled', true);

        $(document).on('change', '.program-checkbox', function () {
            let selectedPrograms = $('.program-checkbox:checked').length;
            $('#btnSubmit').prop('disabled', selectedPrograms === 0);
        });
    }

    $('#validation-form').validate({
    rules: {
        term_id: { required: true },
        category_calender_activity_id: { required: true },
        "program_ids[]": { required: true },
        start_on: { required: true },
        end_at: { required: true }
    },
    messages: {
        term_id: { required: "Please select a term" },
        category_calender_activity_id: { required: "Please select a term activity" },
        "program_ids[]": { required: "Please select at least one semester" },
        start_on: { required: "Please select start date" },
        end_at: { required: "Please select end date" }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group, .mb-3, .mb-4').append(error);
    },
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
    }
});

});


// Submit handler (unchanged)
$(document).on('click', '#btnSubmit', function () {
    let selectedPrograms = [];
    $('.program-checkbox:checked').each(function () {
        selectedPrograms.push($(this).val());
    });

    if (selectedPrograms.length === 0) {
        alert("Please select at least one University Program");
        return;
    }

    let data = {
        term_id: $('#term_id').val(),
        category_calender_activity_id: $('#category_calender_activity_id').val(),
        program_ids: $('#program_id').val(),
        start_on: $('#start_on').val(),
        end_at: $('#end_at').val(),
        university_programs: selectedPrograms,
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    $.ajax({
        url: storeUrl,
        type: "POST",
        data: data,
        dataType: "json",
        success: function (res) {
            if (res.success) {
                window.location.href = res.redirect_url;
            } else {
                alert(res.message || "Something went wrong");
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';
                $.each(errors, function(field, messages) {
                    errorMessage += messages.join(', ') + '\n';
                });
                alert('Please fix the following errors:\n' + errorMessage);
            } else {
                alert(xhr.responseJSON?.message || "Server error occurred");
            }
        }
    });
});
