$(function () {
    loadSelect2();
    loadDatePicker();

    var dt_static_table = '.datatables-static'
    loadStaticDT(dt_static_table, config)

    initCkeditor('basic-default-message')

    $('input[name="send_option"]').on('change', function() {
        if ($('#send_e').is(':checked')) {
            $('#typeDropdown').removeClass('d-none');
        } else {
            $('#typeDropdown').addClass('d-none');
        }
    });

    const $allUsersRadio = $('#all_users');
    const $specificUserRadio = $('#specific_user');
    const $userCheckboxes = $('#userCheckboxes');
    const $typeDropdown = $('#usertypeDropdown');

    $allUsersRadio.on('click', function() {
        $userCheckboxes.removeClass('d-none');
        $typeDropdown.addClass('d-none');
        $('#course_select').addClass('d-none');
        $('#program_select').addClass('d-none');
        $('#account_select').addClass('d-none');
        $('#email_select').addClass('d-none');
    });

    $specificUserRadio.on('click', function() {
        $userCheckboxes.addClass('d-none');
        $typeDropdown.removeClass('d-none');
    });

    // Trigger click on the allUsersRadio to set the default view
    $allUsersRadio.trigger('click');

    $('#userselectType').on('change', function() {
        if ($(this).val() === 'course') {
            $('#course_select').removeClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');
        } 
        else if($(this).val() === 'program'){
            $('#program_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');
        }
        else if($(this).val() === 'account'){
            $('#account_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#email_select').addClass('d-none');
        }
        else if($(this).val() === 'email'){
            $('#email_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');
        }
        else {
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');
        }
    });

    $('#publish-button').on('click', function() {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
        
        var formData = new FormData($('#notification-form')[0]);
    
        $.ajax({
            url: notificationUrl,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    // Optionally, redirect or update the page content
                } else {
                    alert('Something went wrong. Please try again.');
                }
            },
            error: function(response) {
                console.log('Error:', response);
                alert('An error occurred. Please try again.');
            }
        });
    });

    $(document).on('click', '.remove-course', function() {
        $(this).closest('li').remove();
    });
    
    let counter = 1;
    // Load the default form on page load
    $.ajax({
        url: courseFormUrl,
        type: 'GET',
        data: { counter: counter },
        success: function(response) {
            $('#course_select .col-md-12 .list-group').append(response.html);
            loadSelect2();
            counter = response.counter; // Update the counter
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });

    // Add more forms on click
    $('#addnew_course').on('click', function(event) {
        event.preventDefault();

        // Make an AJAX request to fetch the course selection form
        $.ajax({
            url: courseFormUrl,
            type: 'GET',
            data: { counter: counter },
            success: function(response) {
                $('#course_select .col-md-12 .list-group').append(response.html);
                loadSelect2();
                counter = response.counter; // Update the counter
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Load the default form on page load
    $.ajax({
        url: programFormUrl,
        type: 'GET',
        data: { counter: counter },
        success: function(response) {
            $('#program_select .col-md-12 .list-group').append(response.html);
            loadSelect2();
            counter = response.counter; // Update the counter
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });

    // Add more forms on click
    $('#addnew_program').on('click', function(event) {
        event.preventDefault();

        $.ajax({
            url: programFormUrl,
            type: 'GET',
            data: { counter: counter },
            success: function(response) {
                $('#program_select .col-md-12 .list-group').append(response.html);
                loadSelect2();
                counter = response.counter; // Update the counter
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Load the default form on page load
    $.ajax({
        url: accountFormUrl,
        type: 'GET',
        data: { counter: counter },
        success: function(response) {
            $('#account_select .col-md-12 .list-group').append(response.html);
            loadSelect2();
            counter = response.counter; // Update the counter
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });

    // Add more forms on click
    $('#addnew_account').on('click', function(event) {
        event.preventDefault();

        $.ajax({
            url: accountFormUrl,
            type: 'GET',
            data: { counter: counter },
            success: function(response) {
                $('#account_select .col-md-12 .list-group').append(response.html);
                loadSelect2();
                counter = response.counter; // Update the counter
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });
})
