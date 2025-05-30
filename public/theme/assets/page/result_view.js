'use strict';

//Datatable
$(function () {
  const previewTemplate = `<div class="dz-preview dz-file-preview">
    <div class="dz-details">
      <div class="dz-thumbnail">
        <img data-dz-thumbnail>
        <span class="dz-nopreview">No preview</span>
        <div class="dz-success-mark"></div>
        <div class="dz-error-mark"></div>
        <div class="dz-error-message"><span data-dz-errormessage></span></div>
        <div class="progress">
          <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
        </div>
      </div>
      <div class="dz-filename" data-dz-name></div>
      <div class="dz-size" data-dz-size></div>
    </div>
  </div>`;

  // Function to initialize dropzone
  // function initializeDropzone(element) {
  //   return new Dropzone(element, {
  //     url: "/upload",
  //     previewTemplate: previewTemplate,
  //     parallelUploads: 1,
  //     maxFilesize: 5,
  //     maxFiles: 5,
  //     addRemoveLinks: true,
  //     init: function() {
  //       this.on("maxfilesexceeded", function(file) {
  //         this.removeFile(file);
  //         toastr.error("You can only upload 5 files.");          
  //       });
  //     }
  //   });
  // }

  // Initialize the first dropzone
  //var myDropzone = initializeDropzone(".dropzone");

  // Add More
 /* $('#add_qua').click(function () {
    let i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
    $("#rem_qua").prop("disabled", false);

    $.ajax({
      url: getResultViewRow,
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        i: i
      },
      success: function (response) {
        $('#dynamic_table tbody').append(response);
        
        // Initialize dropzone for the newly added row
        initializeDropzone("#dropzone-multi-" + i);
      },
      error: function (xhr) {
        console.error(xhr.responseText);
      }
    });
  });*/

  // Remove last
 /* $('#rem_qua').click(function () {
    let rowCount = $('#dynamic_table tbody tr').length;
    if (rowCount > 1) {
      // Get the dropzone instance and destroy it before removing the row
      let lastRowIndex = parseInt($('#i').val());
      let dropzoneElement = document.querySelector("#dropzone-multi-" + lastRowIndex);
      if (dropzoneElement && dropzoneElement.dropzone) {
        dropzoneElement.dropzone.destroy();
      }
      
      $('#dynamic_table tbody tr:last').remove();
      let i = parseInt($('#i').val()) - 1;
      $('#i').val(i);
      if (i == 1) {
        $("#rem_qua").prop("disabled", true);
      }
    }
  }); */

  $('.accordion-item').each(function () {
    const groupId = $(this).find('button.accordion-button').data('bs-target').split('-').pop();
    const addBtn = $(`#add_qua_${groupId}`);
    const remBtn = $(`#rem_qua_${groupId}`);
    const indexInput = $(`#i_${groupId}`);
    const tableBody = $(`#dynamic_table_${groupId} tbody`);


    addBtn.on('click', function () {
      let i = parseInt(indexInput.val()) + 1;
      indexInput.val(i);
      remBtn.prop("disabled", false);
      $.ajax({
        url: getResultViewRow,
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          i: i,
          group_id: groupId
        },
        success: function (response) {
          tableBody.append(response);
        },
        error: function (xhr) {
          console.error(xhr.responseText);
        }
      });
    });

    remBtn.on('click', function () {
      let rowCount = tableBody.find('tr').length;
      if (rowCount > 1) {
        tableBody.find('tr:last').remove();
        let newIndex = parseInt(indexInput.val()) - 1;
        indexInput.val(newIndex);

        if (newIndex === 1) {
          remBtn.prop("disabled", true);
        }
      }
    });

    document.querySelectorAll('.accordion-button').forEach(button => {
      button.addEventListener('click', () => {
        const icon = button.querySelector('.accordion-toggle-icon');
        const isExpanded = button.getAttribute('aria-expanded') === 'true';

        setTimeout(() => {
          icon.innerHTML = isExpanded ? '&#8250;' : '&#8250;';
        }, 200);
      });
    });
  });
});