'use strict';
loadSelect2();
loadTimePicker();

var dt_ajax_table = '.datatables-ajax';

window.onload = (function () {
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
      var config = {
          url: ajaxUrl,
          language: {
              searchPlaceholder: "Search "+page.toLowerCase()+" here",
          },
          columns: [
              // {data: 'client_id', width: '5%'},
              {data: 'name', name: 'name', width: '15%'},
              {data: 'code', name: 'code', width: '15%'},
              {data: 'active_from', name: 'active_from', width: '15%'},
              {data: 'active_to', name: 'active_to', width: '15%'},
              {data: 'is_active', name: 'is_active', width: '10%'},
              {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false}
              //{data: 'terms', name: 'terms', width: '30%'},
              //{data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
          ],
          columnDefs  : [
              {
              targets: 0,
              searchable: false,
              orderable: false,
              // render: function (data, type, full, meta) {
              //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
              // },
              // checkboxes: {
              //     selectRow: true,
              //     selectAllRender: '<input type="checkbox" class="form-check-input">'
              // }
              },
              {
              targets: 4,
              render: function (data, type, full, meta) {
                  var $status_number = full['is_active'];
                  var $status = {
                  'y': { title: 'Active', class: ' bg-label-success' },
                  'n': { title: 'Inactive', class: ' bg-label-danger' },
                  };
                  if (typeof $status[$status_number] === 'undefined') {
                  return data;
                  }
                  return (
                  '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
                  );
              }
              },
              // { 
              // targets: 3 , 
              // orderable:  false,
              // }
          ],
          order: [],
          select: {
              style: 'multi'
          }
          };
          loadDT(dt_ajax_table, config);
  }
  // Change Status
  $(document).on('click', '.change-status', function() {
      var client_id = $(this).data('id'),
          status = $(this).data('inverse-status'),
          ajaxUpdateStatusUrl = $(this).data('action');
      if(client_id && status)
      {
      $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"post",
          url: ajaxUpdateStatusUrl,
          dataType : "json",
          data: {client_id:client_id,status:status},
          success:function(response){
            if(response.error) {
                toastr.error(response.error);
            } else { 
                toastr.success(response.success);
                loadDT(dt_ajax_table, config);
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
      });
      }   
  });
  $(document).on('submit', '.form-delete', function(event) {
      event.preventDefault();
      var text = $(this).data('title'),
          data = $(this).serialize(),
          action = $(this).attr('action');
      Swal.fire({
        title: 'Are you sure you want to delete '+text+' ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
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
              if(response.error) {
                toastr.error(response.error);
              } else {
                loadDT(dt_ajax_table, config);
                Swal.fire({
                  title: response.success,
                  text:  response.success_details,
                  icon: 'success',
                  customClass: {
                    confirmButton: 'btn btn-primary'
                  },
                  buttonsStyling: false
                }); 
              }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
              toastr.error("Something went wrong! Please try again");
            }
          });
        }
      });    
  });
  loadPophover();

  $('#clearstartTime').on('click', function() {
    const fp = $('#routine_start_time')[0]?._flatpickr;
    if (fp) fp.clear();
  });

  $('#clearendTime').on('click', function() {
    const fp = $('#routine_end_time')[0]?._flatpickr;
    if (fp) fp.clear();
  });

    function parseDimensions(dimensionString) {
        if (!dimensionString || dimensionString.trim() === '') {
            return { width: 200, height: 200 }; 
        }
        
        const parts = dimensionString.split(/[xX]/);
        if (parts.length === 2) {
            const width = parseInt(parts[0]) || 200;
            const height = parseInt(parts[1]) || 200;
            return { width, height };
        }
        
        return { width: 200, height: 200 }; 
    }

    function generateCropperConfigs() {
        const configs = {};
        
        const defaultConfigs = {
            mobile_logo: { 
                title: 'Crop Mobile Logo',
                info: 'Crop mobile logo to recommended size'
            },
            logomark: { 
                title: 'Crop Logomark',
                info: 'Crop  logomark to recommended size'
            },
            logo_2: { 
                title: 'Crop Logo2',
                info: 'Crop logo2 to recommended size'
            },
            full_logo: { 
                title: 'Crop Full Logo',
                info: 'Crop full logo to recommended size'
            },
            fav_icon: { 
                title: 'Crop Favicon',
                info: 'Crop favicon to recommended size'
            },
            
        };

        Object.keys(defaultConfigs).forEach(fieldName => {
            const dimensions = parseDimensions(window.imageDimensions[fieldName]);
            
            configs[fieldName] = {
                width: dimensions.width,
                height: dimensions.height,
                title: defaultConfigs[fieldName].title,
                info: `Recommended size: ${dimensions.width}x${dimensions.height}px${fieldName === 'favicon' ? ' (Square)' : ''}`
            };
        });

        return configs;
    }

    const cropperConfigs = generateCropperConfigs();

    let currentCropper = null;
    let currentFieldName = null;
    let currentConfig = null;
    let originalFile = null

    function initImageCropper() {
        if (!$('#imageCropModal').length) {
            createCropperModal();
        }


        $('input[type="file"][name="logomark"], input[type="file"][name="logo_2"], input[type="file"][name="full_logo"], input[type="file"][name="fav_icon"], input[type="file"][name="mobile_logo"]').on('change', function(e) {
            if ($(this).hasClass('cropper-enabled')) {
                handleImageSelection(e);
            }
        });
    }

    function createCropperModal() {
        const modalHTML = `
            <div class="modal fade" id="imageCropModal" tabindex="-1" aria-labelledby="imageCropModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="imageCropModalLabel">Crop Image</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div id="cropperContainer" style="max-height: 500px; overflow: hidden;">
                                        <img id="cropperImage" style="max-width: 100%; height: auto;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Crop Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Width</label>
                                                <input type="number" id="cropWidth" class="form-control" readonly>
                                                <small class="text-muted">px</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Height</label>
                                                <input type="number" id="cropHeight" class="form-control" readonly>
                                                <small class="text-muted">px</small>
                                            </div>
                                            <div class="alert alert-info">
                                                <small id="cropInfo">Position the image within the crop area</small>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" id="resetCrop">
                                                    <i class="ti ti-refresh"></i> Reset
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" id="zoomIn">
                                                    <i class="ti ti-zoom-in"></i> Zoom In
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" id="zoomOut">
                                                    <i class="ti ti-zoom-out"></i> Zoom Out
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="applyCropBtn">
                                <i class="ti ti-check"></i> Apply Crop
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHTML);
        bindCropperModalEvents();
    }

    function handleImageSelection(e) {
        const input = e.target;
        const file = input.files[0];
        const fieldName = input.name;

        if (!file) return;

        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (fieldName === 'favicon') {
            validTypes.push('image/ico');
        }

        if (!validTypes.includes(file.type)) {
            showAlert('Please select a valid image file (JPEG, PNG, GIF' + (fieldName === 'favicon' ? ', ICO' : '') + ')', 'error');
            input.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            showAlert('File size should be less than 5MB', 'error');
            input.value = '';
            return;
        }

        currentFieldName = fieldName;
        currentConfig = cropperConfigs[fieldName];
        originalFile = file;

        if (!currentConfig) {
            console.error('No cropper configuration found for field:', fieldName);
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            openCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    }
    function getFileExtension(filename) {
        return filename.slice((filename.lastIndexOf(".") - 1 >>> 0) + 2);
    }

    function getFileNameWithoutExtension(filename) {
        return filename.slice(0, filename.lastIndexOf("."));
    }

    function getMimeTypeFromExtension(extension) {
        const mimeTypes = {
            'jpg': 'image/jpeg',
            'jpeg': 'image/jpeg',
            'png': 'image/png',
            'gif': 'image/gif',
            'ico': 'image/x-icon'
        };
        return mimeTypes[extension.toLowerCase()] || 'image/jpeg';
    }

    function openCropperModal(imageSrc) {
        const modal = $('#imageCropModal');
        const cropperImage = $('#cropperImage');
        
        $('#imageCropModalLabel').text(currentConfig.title);
        $('#cropInfo').text(currentConfig.info);
        $('#cropWidth').val(currentConfig.width);
        $('#cropHeight').val(currentConfig.height);

        cropperImage.attr('src', imageSrc);
        modal.modal('show');

        modal.off('shown.bs.modal.cropper').on('shown.bs.modal.cropper', function() {
            initializeCropper();
        });
    }

    function initializeCropper() {
        const cropperImage = document.getElementById('cropperImage');
        const aspectRatio = currentConfig.width / currentConfig.height;

        if (currentCropper) {
            currentCropper.destroy();
        }

        currentCropper = new Cropper(cropperImage, {
            aspectRatio: aspectRatio,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
            modal: true,
            background: true,
            responsive: true,
            checkOrientation: false,
            ready: function() {
                setFixedCropBox();
            }
        });
    }

    function setFixedCropBox() {
        if (!currentCropper) return;

        const containerData = currentCropper.getContainerData();
        const aspectRatio = currentConfig.width / currentConfig.height;
        
        let cropBoxWidth, cropBoxHeight;
        const containerRatio = containerData.width / containerData.height;
        const maxSize = Math.min(containerData.width, containerData.height) * 0.8;
        
        if (aspectRatio > containerRatio) {
            cropBoxWidth = Math.min(maxSize, currentConfig.width);
            cropBoxHeight = cropBoxWidth / aspectRatio;
        } else {
            cropBoxHeight = Math.min(maxSize, currentConfig.height);
            cropBoxWidth = cropBoxHeight * aspectRatio;
        }
        
        currentCropper.setCropBoxData({
            left: (containerData.width - cropBoxWidth) / 2,
            top: (containerData.height - cropBoxHeight) / 2,
            width: cropBoxWidth,
            height: cropBoxHeight
        });
    }

    function bindCropperModalEvents() {
        $('#applyCropBtn').on('click', function() {
            applyCrop();
        });

        $('#resetCrop').on('click', function() {
            if (currentCropper) {
                currentCropper.reset();
                setFixedCropBox();
            }
        });

        $('#zoomIn').on('click', function() {
            if (currentCropper) {
                currentCropper.zoom(0.1);
            }
        });

        $('#zoomOut').on('click', function() {
            if (currentCropper) {
                currentCropper.zoom(-0.1);
            }
        });

        $('#imageCropModal').on('hidden.bs.modal', function() {
            if (currentCropper) {
                currentCropper.destroy();
                currentCropper = null;
            }
        });
    }

    function applyCrop() {
        if (!currentCropper || !currentFieldName || !originalFile) return;  

        const originalExtension = getFileExtension(originalFile.name);
        const originalName = getFileNameWithoutExtension(originalFile.name);
        const mimeType = getMimeTypeFromExtension(originalExtension);
        
        const needsTransparency = ['png', 'gif'].includes(originalExtension.toLowerCase());

        const canvasOptions = {
            width: currentConfig.width,
            height: currentConfig.height,
            minWidth: currentConfig.width,
            minHeight: currentConfig.height,
            maxWidth: currentConfig.width,
            maxHeight: currentConfig.height,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        };

        if (!needsTransparency) {
            canvasOptions.fillColor = '#fff';
        }

        const canvas = currentCropper.getCroppedCanvas(canvasOptions);

        if (canvas) {
            canvas.toBlob(function(blob) {
                const input = $('input[name="' + currentFieldName + '"]')[0];
                
                const fileName = originalName + '.' + originalExtension;
                
                input.croppedBlob = blob;
                input.croppedFileName = fileName;  
                input.croppedDataURL = canvas.toDataURL(mimeType, 0.9);  

                $('#imageCropModal').modal('hide');

            }, mimeType, 0.9); 
        }
    }

   function handleFormSubmission() {
        const form = $('#validation-form-1');
        form.on('submit', function(e) {
            e.preventDefault(); 
            
            const formData = new FormData(this);

            ['logomark', 'logo_2', 'full_logo', 'fav_icon', 'mobile_logo'].forEach(fieldName => {
                const input = $('input[name="' + fieldName + '"]')[0];
                if (input && input.croppedBlob) {
                    formData.delete(fieldName);
                    const fileName = input.croppedFileName || (fieldName + '_cropped_' + Date.now() + '.jpg');
                    formData.append(fieldName, input.croppedBlob, fileName);
                    console.log(`Replaced ${fieldName} with cropped version:`, fileName);
                }
            });

            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<i class="ti ti-loader"></i> Saving...');

            $.ajax({
                url: form.attr('action') || window.location.href,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json', 
                success: function(response) {
                    console.log('Success response:', response); 
                    
                    if (response && response.success) {
                        showAlert('Settings saved successfully!', 'success');
                        setTimeout(() => window.location.reload(), 2000);
                    } else if (response && response.message) {
                        showAlert(response.message, response.success ? 'success' : 'warning');
                        setTimeout(() => window.location.reload(), 2000);
                    } else {
                        showAlert('Settings saved successfully!', 'success');
                        setTimeout(() => window.location.reload(), 2000);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Form submission error:', error);
                    console.log('XHR Response:', xhr.responseText); // Debug log
                    
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors;
                        if (errors) {
                            let errorMessage = 'Validation errors:\n';
                            Object.keys(errors).forEach(key => {
                                errorMessage += `- ${errors[key].join(', ')}\n`;
                            });
                            showAlert(errorMessage, 'error');
                        } else {
                            showAlert('Validation failed', 'error');
                        }
                    } else if (xhr.status === 200) {
                        console.log('Success response in error handler');
                        showAlert('Settings saved successfully!', 'success');
                        setTimeout(() => window.location.reload(), 2000);
                    } else {
                        showAlert('Error saving settings. Please try again.', 'error');
                    }
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
        });
    }

    function showAlert(message, type) {
        if (typeof window.showAlert === 'function') {
            window.showAlert(message, type);
        } else if (typeof showToast === 'function') {
            showToast(message, type);
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: type === 'success' ? 'Success!' : type === 'error' ? 'Error!' : 'Warning!',
                text: message,
                icon: type === 'error' ? 'error' : type === 'success' ? 'success' : 'warning',
                confirmButtonText: 'OK'
            });
        } else {
            alert(message);
        }
    }

    initImageCropper();
    handleFormSubmission();

    window.imageCropper = {
        init: initImageCropper,
        openCropper: openCropperModal
    };
});

// Select All checkbox click
$(function () {
  var selectAll         = $('.selectAll'),
      selectModule      = $('.selectModule'),
      selectPermission  = $('.selectPermission');

  toggleSelectAll();

  selectAll.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(this).parents('.accordion-collapse').attr('id'));
    var moduleCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var checkboxLength = moduleCheckboxList.length;
    var i = 1;
    moduleCheckboxList.forEach(e => {
      e.indeterminate = false;
      e.checked = t.target.checked;
      if(e.classList.contains('selectPermission'))
      {
        inputPermission.push({permission_id:e.value, checked:e.checked});
      }
      if(i>=checkboxLength) { 
        setPermission(inputPermission);
      }
      i++;
    });
  })

  selectModule.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(t.target).parents('tr').find('.permission-checkbox').attr('id'));
    var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var checkboxLength = permissionCheckboxList.length;
    var i = 1;
    permissionCheckboxList.forEach(e => {
      e.checked = t.target.checked;
      inputPermission.push({permission_id:e.value, checked:e.checked});
      if(i>=checkboxLength) { 
        toggleSelectAll();
        setPermission(inputPermission);
      }
      i++;
    });
  });

  selectPermission.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(t.target).parents('tr').find('.permission-checkbox').attr('id'));
    var em = document.getElementById($(t.target).parents('tr').find('.selectModule').attr('id'));
    var e = document.getElementById($(t.target).parents('.accordion-collapse').find('.selectAll').attr('id'));
    em.indeterminate = false;
    var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var permissionCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:checked');
    if(permissionCheckboxCheckedList.length == 0) {
      em.checked = false;
      toggleSelectAll();
    }
    else if(permissionCheckboxCheckedList.length < permissionCheckboxList.length) {
      em.indeterminate = true;
      e.indeterminate  = true;
    } else {
      em.checked = true;
      toggleSelectAll();
    }
    inputPermission.push({permission_id:t.target.value, checked:t.target.checked});
    setPermission(inputPermission);
  });

});

function toggleSelectAll() {
  var selectAll = document.querySelectorAll('.selectAll');
  selectAll.forEach(e => {
    e.indeterminate = false;
    var parent = document.getElementById($(e).parents('.accordion-collapse').attr('id'));
    var moduleCheckboxList =  parent.querySelectorAll('[type="checkbox"]:not(.selectAll):not(.selectModule)');
    var moduleCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:not(.selectAll):not(.selectModule):checked');
    var selectModule = parent.querySelectorAll('.selectModule');
    selectModule.forEach(em => {
      em.indeterminate = false;
      var parent = document.getElementById($(em).parents('tr').find('.permission-checkbox').attr('id'));
      var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]:not(.selectModule)');
      var permissionCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:not(.selectModule):checked');
      if(permissionCheckboxCheckedList.length == 0) {
        em.checked = false;
      }
      else if(permissionCheckboxCheckedList.length < permissionCheckboxList.length) {
        em.indeterminate = true;
      } else {
        em.checked = true;
      }
    });
    if(moduleCheckboxCheckedList.length == 0) {
      e.checked = false;
    }
    else if(moduleCheckboxCheckedList.length < moduleCheckboxList.length) {
      e.indeterminate = true;
    } else {
      e.checked = true;
    }
  });
  
}

function setPermission(inputPermission) {
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: ajaxUpdatePermissionUrl,
    dataType : "json",
    data: {permission : JSON.stringify(inputPermission)},
    success:function(data){ 
      toastr.success(data.success);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
}

