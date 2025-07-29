'use strict';

$(function () {
  togglePresentAbsent();
  $('input[name="all_present_absent"]').on('change', function() {
    if($(this).val()==1) {
      $('.present').prop('checked',true);
    } else {
      $('.absent').prop('checked',true);
    }
  })
  $('.attendance').on('change', function() {
      togglePresentAbsent();
  });
  function togglePresentAbsent() {
    var totalStudent = $('tbody').find('tr').length;
    var totalPresent = $('input.present:checked').length;
    var totalAbsent = $('input.absent:checked').length;
    if(totalPresent == totalStudent) {
      $('.all-present').prop('checked',true);
    } else if(totalAbsent == totalStudent) {
      $('.all-absent').prop('checked',true);
    } else {
      $('input[name="all_present_absent"]').prop('checked',false);
    }
  }
});