$(document).ready(function() {
  $('#search_attempted').on('keyup', function() {
    const searchStudent = $(this).val().toLowerCase();
    filterStudents(searchStudent, '#attempted_students .col-6');
  });
  
  $('#search_not_attempted').on('keyup', function() {
    const searchStudent = $(this).val().toLowerCase();
    filterStudents(searchStudent, '#not_attempted_students .col-6');
  });
  
  function filterStudents(searchStudent, selector) {
    $(selector).each(function() {
      const studentName = $(this).find('.student_name').text().toLowerCase();
      if (studentName.includes(searchStudent)) {
          $(this).show();
      } else {
          $(this).hide();
      }
    });
  }
});