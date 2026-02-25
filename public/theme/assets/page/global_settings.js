loadDateTimePicker();

$(document).ready(function() {
    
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
            logo: { 
                title: 'Crop Logo Image',
                info: 'Crop logo to recommended size'
            },
            bg_banner: { 
                title: 'Crop Background Banner',
                info: 'Crop banner to recommended size'
            },
            footer_logo: { 
                title: 'Crop Footer Logo',
                info: 'Crop footer logo to recommended size'
            },
            favicon: { 
                title: 'Crop Favicon',
                info: 'Crop favicon to recommended size (Square)'
            },
            footer_logo_inside_login: { 
                title: 'Crop Footer Logo Inside Login',
                info: 'Crop footer logo inside login to recommended size'
            },
            signature: {
                title: 'Crop Signature',
                info: 'Crop signature to recommended size (300x100px)'
            }
        };

        Object.keys(defaultConfigs).forEach(fieldName => {
            const dimensions = parseDimensions(window.imageDimensions?.[fieldName] || '300x100');

            configs[fieldName] = {
                width: dimensions.width,
                height: dimensions.height,
                title: defaultConfigs[fieldName].title,
                info: `Recommended size: ${dimensions.width}x${dimensions.height}px${fieldName === 'favicon' || fieldName === 'signature' ? ' (Square)' : ''}`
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

        $('input[type="file"][name="logo"], input[type="file"][name="bg_banner"], input[type="file"][name="footer_logo"], input[type="file"][name="favicon"], input[type="file"][name="footer_logo_inside_login"]').on('change', function(e) {
            handleImageSelection(e);
        });

        $(document).on('change', 'input[type="file"][name="signature"]', function(e) {
            console.log('Signature file input changed');
            handleImageSelection(e);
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

        let cropWidth = currentConfig.width;
        let cropHeight = currentConfig.height;

        if (currentFieldName === 'signature') {
            cropWidth = 300;
            cropHeight = 100;
        }

        const canvasOptions = {
            width: cropWidth,
            height: cropHeight,
            minWidth: cropWidth,
            minHeight: cropHeight,
            maxWidth: cropWidth,
            maxHeight: cropHeight,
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
                const croppedFile = new File([blob], fileName, { type: mimeType });
                
                input.croppedBlob = blob;
                input.croppedFile = croppedFile;
                input.croppedFileName = fileName;
                input.croppedDataURL = canvas.toDataURL(mimeType, 0.9);

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                input.files = dataTransfer.files;

                $('#imageCropModal').modal('hide');
                
            }, mimeType, 0.9);
        }

    }


    // function showAlert(message, type = 'info') {
    //     if (typeof toastr !== 'undefined') {
    //         toastr[type](message);
    //     } else if (typeof Swal !== 'undefined') {
    //         Swal.fire({
    //             icon: type === 'error' ? 'error' : type === 'success' ? 'success' : 'info',
    //             text: message,
    //             timer: 3000,
    //             showConfirmButton: false
    //         });
    //     } else {
    //         alert(message);
    //     }
    // }

    // function handleFormSubmission() {
    //     const form = $('#validation-form-1');
        
    //     form.on('submit', function(e) {
    //         const formData = new FormData(this);
            
    //         ['logo', 'bg_banner', 'footer_logo', 'favicon'].forEach(fieldName => {
    //             const input = $('input[name="' + fieldName + '"]')[0];
    //             if (input && input.croppedBlob) {
    //                 formData.delete(fieldName);
    //                 formData.append(fieldName, input.croppedBlob, fieldName + '_cropped.jpg');
    //             }
    //         });
    //     });
    // }

   function handleFormSubmission() {
        const form = $('#validation-form-1');
        form.on('submit', function(e) {
            e.preventDefault(); 
            
            const formData = new FormData(this);
            
            ['logo', 'bg_banner', 'footer_logo', 'favicon', 'footer_logo_inside_login', 'signature'].forEach(fieldName => {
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