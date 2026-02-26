'use strict';

window.onload = (function () {
    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
        var dt_basic = dt_basic_table.DataTable({
            responsive: true,
            pageLength: 25,
            ordering: true,
            autoWidth: false,
            columnDefs: [
                { orderable: false, targets: [1, 2] },
                { width: "40%", targets: 0 },
                { width: "15%", targets: [1, 2], className: "text-center" }
            ],
            language: {
                search: "Search students:",
                lengthMenu: "Show _MENU_ students per page",
                info: "Showing _START_ to _END_ of _TOTAL_ students",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-5"i><"col-sm-7"p>>',
            drawCallback: function () {
                this.api().columns.adjust();
            }
        });
    }

    $('#marksForm').validate({
        rules: (function () {
            let rules = {};
            $('input[name^="marks["]').each(function () {
                let total = parseFloat($(this).data('total'));
                let name = $(this).attr('name');
                rules[name] = {
                    // required: true,
                    number: true,
                    min: 0,
                    max: total
                };
            });
            return rules;
        })(),
        
        messages: (function () {
            let messages = {};
            $('input[name^="marks["]').each(function () {
                let total = parseFloat($(this).data('total'));
                let name = $(this).attr('name');
                messages[name] = {
                    // required: "Marks are required",
                    number: "Please enter a valid number",
                    min: "Marks cannot be negative",
                    max: `Marks cannot exceed ${total}`
                };
            });
            return messages;
        })(),
        
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('td').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        
        submitHandler: function (form) {
            form.submit();
        }
    });

    $('form#marksForm button[type="submit"]').on('click', function (e) {
        if (!$('#marksForm').valid()) {
            e.preventDefault();
            return false;
        }
    });
});