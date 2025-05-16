'use strict';
$(function () {
    loadSelect2();
    
    // Now you can use these variables in your JavaScript code
    const scoreSpan = `<span class="badge bg-label-primary">&nbsp;${scoreData.actual}/${scoreData.total}</span>`;
    const ratioSpan = `<span class="badge bg-label-primary">${passRatioData}%</span>`;
    
    // Example usage in accordion button
    const $accordionButton = $('#headingOne button');
    const $collapseOne = $('#collapseOne');
    
    // Set initial label
    if (!$collapseOne.hasClass('show')) {
        $accordionButton.html(`Average score &nbsp; ${scoreSpan}&nbsp; &bull; Pass Ratio &nbsp; ${ratioSpan}`);
    } else {
        $accordionButton.html('Performance');
    }

    // Trigger immediately before expand animation
    $collapseOne.on('show.bs.collapse', function () {
        $accordionButton.html('Performance');
    });

    // Trigger immediately before collapse animation
    $collapseOne.on('hide.bs.collapse', function () {
        $accordionButton.html(`Average score &nbsp; ${scoreSpan}&nbsp; &bull; Pass Ratio &nbsp; ${ratioSpan}`);
    });

    if($('#course_id').val()) {
        $('#course_id').change()
      } else if($('#term_id').val()) {
        $('#term_id').change()
      } else if($('#assessment_type').val()){
        $('#assessment_type').change()
      }
    
      $('#validation-form').validate({
        rules: {
            term_id: {
            required: true,
          },
          course_id: {
            required: true,
          },
          assessment_type_id: {
            required: true,
          },
          assessment_id: {
            required: true,
          }
        },
        messages: {
          term_name: {
            required: "Please select term",
          },
          semester_type_id: {
            required: "Please select course",
          },
          academic_group_id: {
            required: "Please select assessment type",
          },
          academic_struct_id: {
            required: "Please select assessment",
          }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
        }
      });
});
