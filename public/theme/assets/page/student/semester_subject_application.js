function refreshSelectedCourses() {
  let selected = [];

  $('.select-course-btn').each(function () {
    let $btn = $(this);
    let $checkbox = $('#' + $btn.attr('for'));

    if ($checkbox.is(':checked')) {
      $btn.removeClass('btn-outline-primary').addClass('btn-primary').text('Selected');
      selected.push($btn.data('course-id'));
    } else {
      if (!$btn.hasClass('disabled')) {
        $btn.removeClass('btn-primary').addClass('btn-outline-primary').text('Select');
      }
    }
  });

  if ($('#selected-courses').length === 0) {
    $('form').append('<input type="hidden" id="selected-courses" name="selected_courses" value="">');
  }
  $('#selected-courses').val(selected.join(','));

  $('.count-badge').each(function () {
    let $badge = $(this);
    let groupId = $badge.data('group-id');
    let max = parseInt($badge.data('max')) || 0;
    let preselected = parseInt($badge.data('preselected')) || 0;

    let selectedInGroup = $(`.select-course-btn[data-group-id="${groupId}"]`)
      .filter(function () {
        return $('#' + $(this).attr('for')).is(':checked');
      }).length;

    let totalSelected = selectedInGroup + preselected;

    $badge.text(`${totalSelected} / ${max} Selected`);

    if (totalSelected === max) {
      $badge.removeClass('bg-label-danger').addClass('bg-label-success');
    } else {
      $badge.removeClass('bg-label-success').addClass('bg-label-danger');
    }
  });
}

$(function () {
  $(document).on('click', '.select-course-btn', function (e) {
    let $btn = $(this);
    let groupId = $btn.data('group-id');
    let maxSelect = parseInt($btn.data('max-select')) || 0;

    let selectedInGroup = $(`.select-course-btn[data-group-id="${groupId}"]`)
      .filter(function () {
        return $('#' + $(this).attr('for')).is(':checked');
      }).length;

    if (maxSelect === 1 && selectedInGroup >= 1 && !$('#' + $btn.attr('for')).is(':checked')) {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        text: 'You can only select 1 course in this group.',
        confirmButtonText: 'OK'
      });
      return;
    }
    setTimeout(refreshSelectedCourses, 0);
  });

  refreshSelectedCourses();
});
