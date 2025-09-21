window.onload = function () {
  loadSelect2();

  let selectedRoleSingle = null;
  let selectedRoleMulti = null;
  let selectedRoleAll = null;

  $('#accordionTwo1').on('shown.bs.collapse', function () {
    $('.datatables-ajax').DataTable().columns.adjust().draw();
  });

  $('#accordionTwo2').on('shown.bs.collapse', function () {
    $('.datatables-ajax-1').DataTable().columns.adjust().draw();
  });

  $('#accordionTwo3').on('shown.bs.collapse', function () {
    $('.datatables-ajax-2').DataTable().columns.adjust().draw();
  });

  // ----- Role change for Single Teacher Table -----
  $(document).on("change", ".role-radio-single", function () {
    selectedRoleSingle = $("input[name='role_single']:checked").val();

    if (selectedRoleSingle) {
      $('.datatables-ajax').DataTable().ajax.url(ajaxUrlSingle + "?role=" + selectedRoleSingle + "&datatable_type=single").load();
      $("#bulk-save-btn-single").prop('disabled', false);
      
      // Auto-check thead checkbox when role is selected
      setTimeout(function() {
        $('#select-all-single').prop('checked', true);
      }, 500);
    } else {
      // Uncheck thead checkbox when no role is selected
      $('#select-all-single').prop('checked', false);
    }
  });

  // ----- Role change for Multi Teacher Table -----
  $(document).on("change", ".role-radio-multi", function () {
    selectedRoleMulti = $("input[name='role_multi']:checked").val();

    if (selectedRoleMulti) {
      $('.datatables-ajax-1').DataTable().ajax.url(ajaxUrlMulti + "?role=" + selectedRoleMulti + "&datatable_type=multi").load();
      $("#bulk-save-btn-multi").prop('disabled', false);
    }
  });

  // ----- Role change for All Teacher Table -----
  $(document).on("change", ".role-radio-all", function () {
    selectedRoleAll = $("input[name='role_all']:checked").val();

    if (selectedRoleAll) {
      $('.datatables-ajax-2').DataTable().ajax.url(ajaxUrlAll + "?role=" + selectedRoleAll + "&datatable_type=all").load();     
      $("#bulk-save-btn-all").prop('disabled', false);
    }
  });

  // ----- Bulk Save for Single Teacher Table -----
  $("#bulk-save-btn-single").on("click", function () {
    console.log('Button clicked!'); // এটি console এ দেখা যাচ্ছে কিনা
    console.log('Selected Role:', selectedRoleSingle);
    console.log('Bulk Assign URL:', bulkAssign);
    let selectedIds = $.map($('.datatables-ajax .dt-checkboxes:checked'), function (checkbox) {
      return $(checkbox).val();
    });

    if (selectedIds.length === 0) {
      toastr.warning("Please select at least one row!");
      return;
    }

    if (!selectedRoleSingle) {
      toastr.warning("Please select a role first!");
      return;
    }

    $.ajax({
      headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
      type: "POST",
      url: bulkAssign,
      data: { ids: selectedIds, role: selectedRoleSingle, teacher_type: 'single' },
      success: function (res) {
        toastr.success(res.message);
        $('.datatables-ajax').DataTable().ajax.reload();
      },
      error: function () {
        toastr.error("Something went wrong!");
      }
    });
  });

  // ----- Bulk Save for Multi Teacher Table -----
  $("#bulk-save-btn-multi").on("click", function () {
    let selectedIds = $.map($('.datatables-ajax-1 .dt-checkboxes:checked'), function (checkbox) {
      return $(checkbox).val();
    });

    if (selectedIds.length === 0) {
      toastr.warning("Please select at least one row!");
      return;
    }

    if (!selectedRoleMulti) {
      toastr.warning("Please select a role first!");
      return;
    }

    let teacherAssignments = {};
    let missingTeacher = false;

    selectedIds.forEach(function(id) {
      let teacherSelect = $('select[name="teacher_' + id + '"]');
      let teacherId = teacherSelect.val();
      
      if (!teacherId) {
        toastr.warning("Please select a teacher for all selected rows!");
        missingTeacher = true;
        return false;
      }
      
      teacherAssignments[id] = teacherId;
    });

    if (missingTeacher) {
      return;
    }

    $.ajax({
      headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
      type: "POST",
      url: bulkAssignMultiple,
      data: { 
        ids: selectedIds, 
        role: selectedRoleMulti,
        teacher_assignments: teacherAssignments
      },
      success: function (res) {
        toastr.success(res.message);
        $('.datatables-ajax-1').DataTable().ajax.reload();
      },
      error: function (xhr) {
        toastr.error("Something went wrong!");
      }
    });
  });

  // ----- Bulk Save for All Teacher Table -----
  $("#bulk-save-btn-all").on("click", function() {
    let selectedIds = $.map($('.datatables-ajax-2 .dt-checkboxes:checked'), function(checkbox) {
      return $(checkbox).val();
    });
    
    if (selectedIds.length === 0) {
      toastr.warning("Please select at least one row!");
      return;
    }
    
    if (!selectedRoleAll) {
      toastr.warning("Please select a role first!");
      return;
    }

    let teacherAssignments = {};
    let missingTeacher = false;

    selectedIds.forEach(function(id) {
      let teacherSelect = $('select[name="teacher_' + id + '"]');
      let teacherId = teacherSelect.val();
      
      if (!teacherId) {
        toastr.warning("Please select a teacher for all selected rows!");
        missingTeacher = true;
        return false;
      }
      
      teacherAssignments[id] = teacherId;
    });

    if (missingTeacher) {
      return;
    }
    
    $.ajax({
      headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
      type: "POST",
      url: bulkAssignAllTeacher,
      data: { 
        ids: selectedIds, 
        role: selectedRoleAll,
        teacher_assignments: teacherAssignments
      },
      success: function(res) {
        toastr.success(res.message);
        $('.datatables-ajax-2').DataTable().ajax.reload();
      },
      error: function(xhr) {
        toastr.error("Something went wrong!");
      }
    });
  });



  // ----- Initialize Single Teacher Table -----
  var dt_ajax_table_single = '.datatables-ajax';
  var ajaxUrlSingle = $(dt_ajax_table_single).closest('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table_single).length > 0) {
    var singleTeacherTable = loadDT(dt_ajax_table_single, {
      url: ajaxUrlSingle + "?datatable_type=single",
      language: { searchPlaceholder: "Search here" },
      columns: [
        { data: 'top_sheet_details_id', name: 'top_sheet_details_id', width: '5%' },
        { data: 'schedule_title', name: 'schedule_title', width: '20%' },
        { data: 'course_name', name: 'course_name', width: '20%' },
        { data: 'course_code', name: 'course_code', width: '20%' },
        { data: 'foil_number', name: 'foil_number', width: '10%' },
        { data: 'teacher_dropdown', name: 'teacher_dropdown', width: '20%' },
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="top_sheet_details_id[]" value="'+full.top_sheet_details_id+'" checked>';
          }
        }
      ],
      order: [],
      drawCallback: function() {
        let $table = $(this);
        
        setTimeout(function() {
          // Always check all row checkboxes by default
          $table.find('tbody .dt-checkboxes').prop("checked", true);
          
          // Header checkbox will be checked only if role is selected
          if (selectedRoleSingle) {
            $table.closest('.dataTables_wrapper').find('thead .dt-checkboxes').prop("checked", true);
          } else {
            $table.closest('.dataTables_wrapper').find('thead .dt-checkboxes').prop("checked", false);
          }
        }, 50);
      }
    });

    // Add header checkbox manually (unchecked by default)
    setTimeout(function() {
      if ($(dt_ajax_table_single + ' thead tr th:first-child input').length === 0) {
        $(dt_ajax_table_single + ' thead tr th:first-child').html('<input type="checkbox" class="dt-checkboxes form-check-input" id="select-all-single">');
      }
    }, 200);

    // Handle header checkbox click
    $(document).on("click", "#select-all-single", function (e) {
      e.preventDefault();
      let isChecked = !$(this).is(":checked");
      $(this).prop("checked", isChecked);
      
      $(dt_ajax_table_single + ' tbody .dt-checkboxes').prop("checked", isChecked);
    });

    // Handle individual checkbox clicks  
    $(document).on("click", dt_ajax_table_single + " tbody .dt-checkboxes", function (e) {
      // Let the default behavior happen first
      setTimeout(() => {
        let totalCheckboxes = $(dt_ajax_table_single + ' tbody .dt-checkboxes').length;
        let checkedCheckboxes = $(dt_ajax_table_single + ' tbody .dt-checkboxes:checked').length;
        
        // Update header checkbox only if role is selected
        if (selectedRoleSingle) {
          if (checkedCheckboxes === totalCheckboxes && totalCheckboxes > 0) {
            $('#select-all-single').prop('checked', true);
          } else {
            $('#select-all-single').prop('checked', false);
          }
        }
      }, 10);
    });
  }

  // ----- Initialize Multi Teacher Table -----
  var dt_ajax_table_multi = '.datatables-ajax-1';
  var ajaxUrlMulti = $(dt_ajax_table_multi).closest('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table_multi).length > 0) {
    loadDT(dt_ajax_table_multi, {
      url: ajaxUrlMulti + "?datatable_type=multi",
      language: { searchPlaceholder: "Search here" },
      columns: [
        { data: 'top_sheet_details_id', name: 'top_sheet_details_id', width: '5%' },
        { data: 'schedule_title', name: 'schedule_title', width: '20%' },
        { data: 'course_name', name: 'course_name', width: '20%' },
        { data: 'course_code', name: 'course_code', width: '20%' },
        { data: 'foil_number', name: 'foil_number', width: '10%' },
        { data: 'teacher_dropdown', name: 'teacher_dropdown', width: '20%', orderable: false, searchable: false },
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="top_sheet_details_id[]" value="'+full.top_sheet_details_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        }
      ],
      order: [],
      select: { style: 'multi', selector: 'td:first-child .dt-checkboxes' }
    });
  }

  // ----- Initialize All Teacher Table -----
  var dt_ajax_table_all = '.datatables-ajax-2';
  var ajaxUrlAll = $(dt_ajax_table_all).closest('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table_all).length > 0) {
    loadDT(dt_ajax_table_all, {
      url: ajaxUrlAll + "?datatable_type=all",
      language: { searchPlaceholder: "Search here" },
      columns: [
        { data: 'top_sheet_details_id', name: 'top_sheet_details_id', width: '5%' },
        { data: 'schedule_title', name: 'schedule_title', width: '20%' },
        { data: 'course_name', name: 'course_name', width: '20%' },
        { data: 'course_code', name: 'course_code', width: '20%' },
        { data: 'foil_number', name: 'foil_number', width: '10%' },
        { data: 'teacher_dropdown', name: 'teacher_dropdown', width: '20%', orderable: false, searchable: false },
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="top_sheet_details_id[]" value="'+full.top_sheet_details_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        }
      ],
      order: [],
      select: { style: 'multi', selector: 'td:first-child .dt-checkboxes' }
    });
  }

  // Handle dropdown change -> auto check/uncheck row checkbox
  $(document).on("change", ".teacher-dropdown", function () {
    let $row = $(this).closest("tr");
    let $checkbox = $row.find('.dt-checkboxes');

    if ($(this).val()) {
      $checkbox.prop("checked", true).trigger("change");
    } else {
      $checkbox.prop("checked", false).trigger("change");
    }
  });

  // Handle checkbox change -> auto select/unselect dropdown (only for multi and all teacher tables)
  $(document).on("change", ".datatables-ajax-1 .dt-checkboxes, .datatables-ajax-2 .dt-checkboxes", function () {
    let $row = $(this).closest("tr");
    let $dropdown = $row.find(".teacher-dropdown");

    if ($(this).is(":checked")) {
      if (!$dropdown.val()) {
        let firstVal = $dropdown.find("option[value!='']").first().val();
        $dropdown.val(firstVal).trigger("change");
      }
    } else {
      $dropdown.val("").trigger("change");
    }
  });
};