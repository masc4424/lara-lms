'use strict';
loadSelect2()
$(function () {
  var table = $('.attendanceTable').DataTable({
    order: [],
    columnDefs: [
        { targets: 0, orderDataType: 'dom-text' }
    ],
    searching: false,
    paging: false,
    info: false
  });

  $('#sortBy').on('change', function () {
    var val = $(this).val();
    if (val === 'name') {
      table.order([0, 'asc']).draw();
    } else if (val === 'id') {
      table.order([0, 'asc']).draw();
    } else {
      table.order([0, 'desc']).draw();
    }
  });

  $.fn.dataTable.ext.order['dom-text'] = function(settings, col) {
    return this.api().column(col, {order:'index'}).nodes().map(function(td, i){
      var name = $(td).find('.emp_name').text().trim();
      var id = $(td).find('.emp_post').text().replace('ID:', '').trim();
      var sortBy = $('#sortBy').val();
      return sortBy === 'id' ? id : name;
    });
  };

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