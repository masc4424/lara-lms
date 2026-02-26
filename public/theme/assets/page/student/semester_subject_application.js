function refreshSelectedCourses() {
  let selected = [];

  $('.select-course-btn').each(function () {
    let $btn = $(this);
    let $checkbox = $('#' + $btn.attr('for'));
    let preselected = $btn.data('preselected') === 1;

    if ($checkbox.is(':checked') || preselected) {
      $btn.removeClass('btn-outline-primary').addClass('btn-primary').text('Selected');
      selected.push($btn.data('course-id'));
    } else {
      if (!$btn.hasClass('disabled')) {
        $btn.removeClass('btn-primary').addClass('btn-outline-primary bg-white').text('Select');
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

    let totalSelected = $(`.select-course-btn[data-group-id="${groupId}"]`)
      .filter(function () {
        let $btn = $(this);
        let $checkbox = $('#' + $btn.attr('for'));
        let preselected = $btn.data('preselected') === 1;
        return $checkbox.is(':checked') || preselected;
      }).length;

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
        let $btn = $(this);
        let $checkbox = $('#' + $btn.attr('for'));
        let preselected = $btn.data('preselected') === 1;
        return $checkbox.is(':checked') || preselected;
      }).length;

    if (selectedInGroup >= maxSelect && !$('#' + $btn.attr('for')).is(':checked')) {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        text: 'You cannot select more than ' + maxSelect + ' course(s) in this group.',
        confirmButtonText: 'OK'
      });
      return;
    }

    setTimeout(refreshSelectedCourses, 0);
  });

  refreshSelectedCourses();
});