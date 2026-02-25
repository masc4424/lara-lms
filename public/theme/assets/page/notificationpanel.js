window.onload = (function () {
    loadSelect2();
    loadDatePicker();
    var counter = 1;

    var dt_static_table = '.datatables-static'

    if ($(dt_static_table).length>0) {
        
      var config = {
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
      };
      loadStaticDT(dt_static_table, config)
    }

    initCkeditor('basic-default-message')

    $('#schedule_date_time').focus(function() {
        this.showPicker();  
    });

    $('input[name="platform"]').on('change', function() {
        if ($('#send_e').is(':checked')) {
            $('#typeDropdown').removeClass('d-none');
        } else {
            $('#typeDropdown').addClass('d-none');
        }
    });

    $('#is_specific_role').on('change', function() {
        if ($(this).is(':checked')) {
            $('#specific_role_user').removeClass('d-none');
            loadSelect2();
        } else {
            $('#specific_role_user').addClass('d-none');
            $('#specific_role_user_email').val(null).trigger('change');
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

        $('#chk_staff').prop('checked', true);
    });

    $specificUserRadio.on('click', function() {
        $userCheckboxes.addClass('d-none');
        $typeDropdown.removeClass('d-none');
        $('#chk_staff').prop('checked', false);
    });

    // Trigger click on the allUsersRadio to set the default view
    $allUsersRadio.trigger('click');

    $('#userselectType').on('change', function() {
        if ($(this).val() === 'course') {
            counter = 1;            

            $('#course_select .col-md-12 .list-group').html('');
            $('#program_select .col-md-12 .list-group').html('');
            $('#account_select .col-md-12 .list-group').html('');
            //$('#email_select .col-md-12 .list-group').html('');

            $('#course_select').removeClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');


            loadCourseSelect();
        } 
        else if($(this).val() === 'program'){
            counter = 1;            

            $('#course_select .col-md-12 .list-group').html('');
            $('#program_select .col-md-12 .list-group').html('');
            $('#account_select .col-md-12 .list-group').html('');
            //$('#email_select .col-md-12 .list-group').html('');

            $('#program_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');

            loadProgramSelect();
        }
        else if($(this).val() === 'account'){
            counter = 1;
                        
            $('#course_select .col-md-12 .list-group').html('');
            $('#program_select .col-md-12 .list-group').html('');
            $('#account_select .col-md-12 .list-group').html('');
            //$('#email_select .col-md-12 .list-group').html('');

            $('#account_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#email_select').addClass('d-none');

            loadAccountSelect();
        }
        else if($(this).val() === 'email'){
            counter = 1;
            $('#email_select').removeClass('d-none');
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');

            $('#course_select .col-md-12 .list-group').html('');
            $('#program_select .col-md-12 .list-group').html('');
            $('#account_select .col-md-12 .list-group').html('');
            //$('#email_select .col-md-12 .list-group').html('');
        }
        else {
            $('#course_select').addClass('d-none');
            $('#program_select').addClass('d-none');
            $('#account_select').addClass('d-none');
            $('#email_select').addClass('d-none');

            $('#course_select .col-md-12 .list-group').html('');
            $('#program_select .col-md-12 .list-group').html('');
            $('#account_select .col-md-12 .list-group').html('');
            //$('#email_select .col-md-12 .list-group').html('');
        }
    });

    

    $(document).on('click', '.remove-course', function() {
        $(this).closest('li').remove();
    });
    
    
    // Load the default form on page load course
    function loadCourseSelect() {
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
    }
    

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

    // Load the default form on page load program
    function loadProgramSelect() {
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
 
    }
    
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

    // Load the default form on page load account
    function loadAccountSelect() {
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
    }
    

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



    function toggleDateTimeInput() {
    if ($('#later').is(':checked')) {
        $('#schedule_date_time').prop('disabled', false);
    } else {
        $('#schedule_date_time').prop('disabled', true);
        }
    }

    // Initial check on page load
    toggleDateTimeInput();

    // Event listener for changes to the radio buttons
    $('input[name="is_scheduled"]').change(function() {
        toggleDateTimeInput();
    });


})
