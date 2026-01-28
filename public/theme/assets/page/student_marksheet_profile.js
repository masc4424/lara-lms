'use strict';

// Initialize components
loadSelect2();
let currentDataTable = null;

$(function () {
  initializeDataTable();
  
  // Handle student selection change
  $('#student_id').on('change', function () {
    const studentId = $(this).val();
    if (!studentId) return;
    const { term_id, university_program_id, program_id } = window.marksheetParams;
    const baseUrl = window.location.origin + '/grading-certificate/marksheet/student_marksheet_profile';
    window.location.href = `${baseUrl}/${studentId}/${term_id}/${university_program_id}/${program_id}`;
  });
});

function initializeDataTable() {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page');
    var ajaxUrl = $('.card-datatable').data('ajax-url');
    
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'course', name: 'course', width: '20%'},
        {data: 'type', name: 'type', width: '10%'},
        {data: 'credit', name: 'credit', width: '10%'},
        {data: 'marks', name: 'marks', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%'}
      ],
      columnDefs: [        
        { 
          targets: 1, 
          orderable: false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    
    currentDataTable = loadDT(dt_ajax_table, config);
  }
}

function loadStudentData(programStudentId) {
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: window.location.origin + `/grading-certificate/marksheet/student-data/${programStudentId}`,
    dataType: "json",
    success: function(response) {
      if (response.success) {
        updateStudentInfo(response.student);
        updatePerformanceMetrics(response.gradecard);
        updateDataTable(programStudentId);
      } else {
        toastr.error(response.message || 'Failed to load student data');
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    },
  });
}

function updateStudentInfo(student) {
  // Update student avatar
  const avatarContainer = $('.customer-avatar-section .avatar-wrapper, .customer-avatar-section img, .customer-avatar-section .d-flex.align-items-center.justify-content-center').first().parent();
  
  let avatarHtml = '';
  if (student.user_img && student.user_img.trim() !== '') {
    avatarHtml = `<img src="${window.AWS_PATH_SHOW}/profile_img/${student.user_img}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">`;
  } else {
    avatarHtml = `<div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
      ${student.student_short_name.toUpperCase()}
    </div>`;
  }
  
  avatarContainer.html(avatarHtml);
  
  // Update student name and ID
  $('.customer-info h4').text(student.student_name);
  $('.customer-info small').text(student.identification_number);
}

function updatePerformanceMetrics(gradecard) {
  $('.badge.bg-label-primary').eq(0).text(gradecard.sgpa);
  if (gradecard.cgpa && gradecard.cgpa !== 'N/A') {
    $('.badge.bg-label-primary').eq(1).text(gradecard.cgpa);
  }
  
  if (gradecard.score && gradecard.score !== 'N/A') {
    $('.badge.bg-label-primary').eq(2).text(gradecard.score);
  }
}

function updateDataTable(programStudentId) {
  if (currentDataTable) {
    // Update the AJAX URL for the DataTable
    const newAjaxUrl = `/grading-certificate/marksheet/student-marksheet-profile/${programStudentId}`;
    $('.card-datatable').data('ajax-url', newAjaxUrl);
  }
}

$(document).on('click', '.side_modal_open', function() {
  var ajaxFormUrl = $(this).data('action');
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "get",
    url: ajaxFormUrl,
    dataType: "json",
    beforeSend: function() {         
      $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
    },
    success: function(data) {
      if (data.error) {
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