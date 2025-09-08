$(document).ready(function () {
    loadSelect2();
    initForms();

    var dt_ajax_table = '.datatables-ajax';
    var config = {};

    // Add helper function to check if any courses are selected
    function hasSelectedCourses(programStudentId) {
        var form = $('#academicForm_' + programStudentId);
        return form.find('.course-checkbox:checked').length > 0;
    }

    // ==========================
    // Init Form Handlers
    // ==========================
    function initForms() {
        initButtons();

        // Next button click
        $(document).on('click', '.next-button', function () {
            var programStudentId = $(this).data('program-student-id');
            loadCourseTable(programStudentId);
        });

        // Dropdown changes
        $(document).on('change', '.filter_data, .select2', function () {
            var programStudentId = $(this).closest('form').attr('id').split('_')[1];
            toggleNextButton(programStudentId);
        });
    }

    // Initialize button states
    function initButtons() {
        $('form[id^="academicForm_"]').each(function () {
            var programStudentId = $(this).attr('id').split('_')[1];
            var updateButton = $(this).find('.update-button');
            
            $(this).find('.next-button').hide();
            updateButton.hide().prop('disabled', true).addClass('disabled');
            $(this).find('button[type="submit"]').not('.next-button,.update-button').show();
            toggleNextButton(programStudentId);
        });
    }

    // Check required fields & toggle buttons
    function toggleNextButton(programStudentId) {
        var form = $('#academicForm_' + programStudentId);
        var termId = getValue(form, 'term_id');
        var universityProgramId = getValue(form, 'university_program_id');
        var programId = getValue(form, 'program_id');

        if (termId && universityProgramId && programId) {
            form.find('.next-button').show();
            form.find('button[type="submit"]').not('.next-button,.update-button').hide();
        } else {
            form.find('.next-button').hide();
            form.find('.update-button').hide().prop('disabled', true).addClass('disabled');
            form.find('button[type="submit"]').not('.next-button,.update-button').show();
            resetTable(programStudentId);
        }
    }

    // Extract value from field
    function getValue(form, name) {
        var el = form.find('[name="' + name + '"], #' + name + '_' + form.attr('id').split('_')[1] + ', #' + name);
        return el.val() || null;
    }

    // Load DataTable
    function loadCourseTable(programStudentId) {
        var form = $('#academicForm_' + programStudentId);
        var termId = getValue(form, 'term_id');
        var universityProgramId = getValue(form, 'university_program_id');
        var programId = getValue(form, 'program_id');
        var sectionId = getValue(form, 'section_id');

        if (!termId || !universityProgramId || !programId) {
            toastr.warning('Please select all required fields');
            return;
        }

        var ajaxUrl = form.find('.datatables-ajax').data('ajax-url') || form.attr('action');
        var table = form.find('.datatables-ajax');
        if (!table.length) return;

        var tableId = table.attr('id') || 'courseTable_' + programStudentId;
        table.attr('id', tableId);

        var userId = $('#user_id').val() || $('input[name="user_id"]').val();

        // Destroy old table
        if ($.fn.DataTable.isDataTable('#' + tableId)) {
            $('#' + tableId).DataTable().destroy();
        }

        config = {
            paging: false,
            info: false,
            searching: true,
            lengthChange: false,
            ajax: {
                url: ajaxUrl,
                type: 'GET',
                data: {
                    term_id: termId,
                    university_program_id: universityProgramId,
                    program_id: programId,
                    // section_id: sectionId,
                    program_student_id: programStudentId,
                    user_id: userId,
                    datatable: true,
                    ajax: true
                },
                dataSrc: function (json) {
                    if (json.success && json.data) {
                        toggleButtons(programStudentId, json.data.length > 0);
                        
                        // Initially disable update button when data loads
                        setTimeout(function() {
                            var form = $('#academicForm_' + programStudentId);
                            var updateButton = form.find('.update-button');
                            if (!hasSelectedCourses(programStudentId)) {
                                updateButton.prop('disabled', true).addClass('disabled');
                            }
                        }, 100);
                        
                        return json.data;
                    } else {
                        toggleButtons(programStudentId, false);
                        if (json.message) {
                            toastr.warning(json.message);
                        } else {
                            toastr.warning("No data found.");
                        }
                        return [];
                    }
                },
                error: function () {
                    toastr.error('Failed to load courses');
                    toggleButtons(programStudentId, false);
                }
            },
            columns: [
                { data: 'serial', title: '#', className: 'text-center', orderable: false },
                { data: 'course_name', title: 'Course Name' },
                { data: null, title: 'Select', className: 'text-center', orderable: false }
            ],
            columnDefs: [
                {
                    targets: 1,
                    render: function (data, type, full) {
                        var code = full.course_code ? ` (${full.course_code})` : '';
                        var mandatory = full.is_mandatory === 'y' ? ' <span class="badge bg-warning">Mandatory</span>' : '';
                        return data + code + mandatory;
                    }
                },
                {
                    targets: 2,
                    render: function (data, type, full) {
                        var checked = full.is_enrolled ? 'checked' : '';
                        var disabled = full.is_enrolled ? 'disabled' : '';
                        return `<input type="checkbox" name="courses[]" class="form-check-input course-checkbox" value="${full.course_id}" ${checked} ${disabled}>`;
                    }
                }
            ]
        };

        $('#' + tableId).DataTable(config);
    }

    // Show/Hide buttons after data load
    function toggleButtons(programStudentId, hasData) {
        var form = $('#academicForm_' + programStudentId);
        var updateButton = form.find('.update-button');
        
        if (hasData) {
            updateButton.show();
            
            // Enable/disable update button based on checkbox selection
            if (hasSelectedCourses(programStudentId)) {
                updateButton.prop('disabled', false).removeClass('disabled');
            } else {
                updateButton.prop('disabled', true).addClass('disabled');
            }
            
            form.find('.next-button, button[type="submit"]:not(.next-button,.update-button)').hide();
        } else {
            form.find('.next-button').show();
            updateButton.hide();
        }
    }

    // Reset table
    function resetTable(programStudentId) {
        var table = $('#academicForm_' + programStudentId).find('.datatables-ajax');
        if ($.fn.DataTable.isDataTable(table)) {
            table.DataTable().destroy();
        }
        table.find('tbody').html('<tr><td colspan="3" class="text-center text-muted">Click "Next" to load available courses</td></tr>');
    }

    // Reset form
    function resetForm(programStudentId) {
        var form = $('#academicForm_' + programStudentId);
        form[0].reset();
        form.find('.select2').val(null).trigger('change');
        form.find('.update-button,.next-button').hide();
        form.find('.update-button').prop('disabled', true).addClass('disabled');
        form.find('button[type="submit"]').not('.next-button,.update-button').show();
        resetTable(programStudentId);
        toggleNextButton(programStudentId);
    }
    window.resetForm = resetForm;

    // Remove small input styles
    setTimeout(() => {
        $('.dataTables_filter .form-control').removeClass('form-control-sm');
        $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 500);

    // ==========================
    // Form Validation & Submission
    // ==========================
    $('form[id^="academicForm_"]').each(function () {
        $(this).validate({
            rules: {
                term_id: { required: true },
                university_program_id: { required: true },
                program_id: { required: true },
                section_id: { required: true },
                'courses[]': { 
                    required: function () {
                        var form = $(this).closest('form');
                        var enabledCheckboxes = form.find('.course-checkbox:not(:disabled)').length > 0;
                        var checkedBoxes = form.find('.course-checkbox:checked').length > 0;
                        return enabledCheckboxes && !checkedBoxes;
                    }
                }
            },
            messages: {
                term_id: { required: "Select term" },
                university_program_id: { required: "Select university program" },
                program_id: { required: "Select program" },
                section_id: { required: "Select section" },
                'courses[]': { required: "Select at least one course" }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                if (element.hasClass('course-checkbox')) {
                    element.closest('td').append(error);
                } else {
                    element.closest('.form-group').append(error);
                }
            },
            highlight: function (element) {
                if ($(element).hasClass('course-checkbox')) {
                    $(element).closest('td').addClass('is-invalid');
                } else {
                    $(element).addClass('is-invalid');
                }
            },
            unhighlight: function (element) {
                if ($(element).hasClass('course-checkbox')) {
                    $(element).closest('td').removeClass('is-invalid');
                } else {
                    $(element).removeClass('is-invalid');
                }
            },
            submitHandler: function (form) {
                var $form = $(form);
                var url = $form.attr('action');
                var data = $form.serializeArray();

                // Remove any existing courses data from serializeArray
                data = data.filter(function(item) {
                    return item.name !== 'courses[]' && item.name !== 'courses';
                });

                // Collect only enabled and checked courses
                var courseIds = [];
                $form.find('.course-checkbox:checked:not(:disabled)').each(function () {
                    courseIds.push($(this).val());
                });
                
                // Only add courses data if there are selected courses
                if (courseIds.length > 0) {
                    data.push({ name: "courses", value: courseIds });
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    data: data,
                    success: function (response) {
                        $('.modal[data-id="commonModal"]').modal('hide');
                        if (response.errors) {
                            toastr.error(Object.values(response.errors)[0][0]);
                            $('.modal[data-id="commonModal"]').modal('show');
                        } else if (response.error) {
                            toastr.error(response.error);
                        } else if (response.success) {
                            toastr.success(response.message);
                            var table = $form.find('.datatables-ajax');
                            if ($.fn.DataTable.isDataTable(table)) {
                                table.DataTable().ajax.reload(null, false);
                            }
                        } else {
                            toastr.info("No changes were made.");
                        }
                    },
                    error: function () {
                        toastr.error("Something went wrong! Please try again");
                    }
                });
            }
        });
    });

    // Checkbox change handler
    $(document).on('change', '.course-checkbox', function () {
        var programStudentId = $(this).closest('form').attr('id').split('_')[1];
        var form = $(this).closest('form');
        var updateButton = form.find('.update-button');
        
        // Trigger validation for the courses field
        if (form.find('input[name="courses[]"]:first').length > 0) {
            form.find('input[name="courses[]"]:first').valid();
        }
        
        // Enable/disable update button based on selection
        if (hasSelectedCourses(programStudentId)) {
            updateButton.prop('disabled', false).removeClass('disabled');
        } else {
            updateButton.prop('disabled', true).addClass('disabled');
        }
        
        toggleButtons(programStudentId, true);
    });

    // ==========================
    // Delete Academic Info
    // ==========================

    // Function to delete academic info via programStudentId
    function deleteAcademicInfo(programStudentId, studentName) {
        Swal.fire({
            title: 'Are you sure you want to delete academic information for ' + studentName + '?',
            text: "This will deactivate the student's program enrollment and all related course enrollments.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger me-3',
                cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    url: ajax_route_delete || "{{ route('student.DeleteAcademicInfo') }}", // Set your route
                    type: 'POST',
                    data: {
                        program_student_id: programStudentId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.success_details || response.message,
                                icon: 'success',
                                customClass: {
                                    confirmButton: 'btn btn-success'
                                },
                                buttonsStyling: false
                            }).then(function() {
                                location.reload();
                            });
                        } else {
                            toastr.error(response.error || 'Delete operation failed');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Something went wrong! Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        }
                        toastr.error(errorMessage);
                    }
                });
            }
        });
    }
    window.deleteAcademicInfo = deleteAcademicInfo;

    // Optional: Delete via form submission pattern
    $(document).on('submit', '.form-delete-academic', function(event) {
        event.preventDefault();
        
        var studentName = $(this).data('student-name') || 'this student',
            data = $(this).serialize(),
            action = $(this).attr('action');
            
        Swal.fire({
            title: 'Are you sure you want to delete academic information for ' + studentName + '?',
            text: "This will deactivate the student's program enrollment and all related course enrollments.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger me-3',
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
                        if (response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.success_details || response.message,
                                icon: 'success',
                                customClass: {
                                    confirmButton: 'btn btn-success'
                                },
                                buttonsStyling: false
                            }).then(function() {
                                location.reload();
                            });
                        } else {
                            toastr.error(response.error || 'Delete operation failed');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Something went wrong! Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        }
                        toastr.error(errorMessage);
                    }
                });
            }
        });
    });

    $(document).on('change', '.section-required', function() {
        var form = $(this).closest('form');
        var programStudentId = form.attr('id').split('_')[1];

        var termId = form.find('[name="term_id"]').val();
        var universityProgramId = form.find('[name="university_program_id"]').val();
        var programId = form.find('[name="program_id"]').val();
        var sectionId = $(this).val();
        var userId = $('#user_id').val() || $('input[name="user_id"]').val();

        if (!termId || !universityProgramId || !programId || !sectionId) {
            toastr.warning('Please select Term, Program, Semester, and Section');
            return;
        }

        var table = form.find('.datatables-ajax');
        var ajaxUrl = table.data('ajax-url') || form.attr('action');

        // Destroy old table if exists
        if ($.fn.DataTable.isDataTable(table)) {
            table.DataTable().destroy();
        }

        // Initialize DataTable
        table.DataTable({
            paging: false,
            info: false,
            searching: true,
            lengthChange: false,
            ajax: {
                url: ajaxUrl,
                type: 'GET',
                data: {
                    term_id: termId,
                    university_program_id: universityProgramId,
                    program_id: programId,
                    section_id: sectionId,
                    program_student_id: programStudentId,
                    user_id: userId,
                    datatable: true,
                    ajax: true
                },
                dataSrc: function(json) {
                    if (json.success && json.data) {
                        return json.data;
                    } else {
                        toastr.warning(json.message || 'No courses found.');
                        return [];
                    }
                },
                error: function() {
                    toastr.error('Failed to load courses.');
                }
            },
            columns: [
                { data: 'serial', title: '#', className: 'text-center', orderable: false },
                { data: 'course_name', title: 'Course Name' },
                { data: 'section_name', title: 'Section' }
            ]
        });
    });

});