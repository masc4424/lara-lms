loadDateTimePicker();

$(document).ready(function() {
    
    // Function to parse dimensions from string (e.g., "320x90" -> {width: 320, height: 90})
    function parseDimensions(dimensionString) {
        if (!dimensionString || dimensionString.trim() === '') {
            return { width: 200, height: 200 }; // Default fallback
        }
        
        const parts = dimensionString.split('x');
        if (parts.length === 2) {
            const width = parseInt(parts[0]) || 200;
            const height = parseInt(parts[1]) || 200;
            return { width, height };
        }
        
        return { width: 200, height: 200 }; // Default fallback
    }

    // Generate cropper configs dynamically from database dimensions
    function generateCropperConfigs() {
        const configs = {};
        
        // Default configs with titles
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
            }
        };

        // Generate configs using database dimensions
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

    // Generate dynamic cropper configs
    const cropperConfigs = generateCropperConfigs();

    let currentCropper = null;
    let currentFieldName = null;
    let currentConfig = null;

    function initImageCropper() {
        if (!$('#imageCropModal').length) {
            createCropperModal();
        }

        $('input[type="file"][name="logo"], input[type="file"][name="bg_banner"], input[type="file"][name="footer_logo"], input[type="file"][name="favicon"]').on('change', function(e) {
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
        if (!currentCropper || !currentFieldName) return;

        const canvas = currentCropper.getCroppedCanvas({
            width: currentConfig.width,
            height: currentConfig.height,
            minWidth: currentConfig.width,
            minHeight: currentConfig.height,
            maxWidth: currentConfig.width,
            maxHeight: currentConfig.height,
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        if (canvas) {
            canvas.toBlob(function(blob) {
                const formData = new FormData();
                const fileName = currentFieldName + '_cropped_' + Date.now() + '.jpg';
                formData.append(currentFieldName, blob, fileName);

                const input = $('input[name="' + currentFieldName + '"]')[0];
                input.croppedBlob = blob;
                input.croppedDataURL = canvas.toDataURL('image/jpeg', 0.9);

                $('#imageCropModal').modal('hide');

            }, 'image/jpeg', 0.9);
        }
    }

    function showAlert(message, type = 'info') {
        if (typeof toastr !== 'undefined') {
            toastr[type](message);
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type === 'error' ? 'error' : type === 'success' ? 'success' : 'info',
                text: message,
                timer: 3000,
                showConfirmButton: false
            });
        } else {
            alert(message);
        }
    }

    function handleFormSubmission() {
        const form = $('#validation-form-1');
        
        form.on('submit', function(e) {
            const formData = new FormData(this);
            
            ['logo', 'bg_banner', 'footer_logo', 'favicon'].forEach(fieldName => {
                const input = $('input[name="' + fieldName + '"]')[0];
                if (input && input.croppedBlob) {
                    formData.delete(fieldName);
                    formData.append(fieldName, input.croppedBlob, fieldName + '_cropped.jpg');
                }
            });
        });
    }

    initImageCropper();
    handleFormSubmission();

    window.imageCropper = {
        init: initImageCropper,
        openCropper: openCropperModal
    };
});