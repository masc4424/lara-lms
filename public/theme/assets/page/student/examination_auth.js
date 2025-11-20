'use strict';

$(function () {
    initializeExaminationAuth();
});

let deviceCheckModal;
let mediaStreams = [];
let currentVideoStream = null;
let capturedImageData = null;
let isVerified = false;

let deviceStatus = {
    speaker: false,
    microphone: false,
    camera: false
};

function initializeExaminationAuth() {
    deviceCheckModal = new bootstrap.Modal(document.getElementById('deviceCheckModal'), {
        backdrop: 'static',
        keyboard: false
    });
    deviceCheckModal.show();
    
    // Start checking devices with timeout
    checkAllDevicesOptimized();
    
    $('#retry-btn').on('click', retryDeviceCheck);
    $('#ok-btn').on('click', function() {
        if (deviceStatus.camera) {
            deviceCheckModal.hide();
            startWebcamCapture();
        } else {
            alert('Camera is required for authentication. Please ensure your camera is working.');
        }
    });
    
    // Only retry webcam capture button needed now
    $(document).on('click', '#retry-webcam-btn', retryWebcamCapture);
}

function retryDeviceCheck() {
    resetDeviceCheck();
    checkAllDevicesOptimized();
}

function resetDeviceCheck() {
    // Reset UI
    $('#speaker-status, #microphone-status, #camera-status')
        .html('<i class="fas fa-spinner fa-spin text-warning fs-4"></i>');
    
    $('#speaker-select, #microphone-select, #camera-select')
        .prop('disabled', true)
        .html('<option>Detecting...</option>');
    
    $('#ok-btn, #retry-btn').hide();
    
    // Reset status
    deviceStatus = { speaker: false, microphone: false, camera: false };
    cleanupStreams();
}

async function checkAllDevicesOptimized() {
    const startTime = Date.now();
    
    try {
        const timeoutPromise = new Promise((_, reject) => {
            setTimeout(() => reject(new Error('Device detection timeout')), 10000);
        });
        
        const detectionPromise = performDeviceDetection();
        
        await Promise.race([detectionPromise, timeoutPromise]);
        
    } catch (error) {
        console.error('Device detection failed:', error);
        handleDetectionFailure();
    } finally {
        console.log(`Device detection completed in ${Date.now() - startTime}ms`);
        showActionButtons();
    }
}

async function performDeviceDetection() {
    const devices = await navigator.mediaDevices.enumerateDevices();
    
    const audioOutputs = devices.filter(d => d.kind === 'audiooutput');
    const audioInputs = devices.filter(d => d.kind === 'audioinput');
    const videoInputs = devices.filter(d => d.kind === 'videoinput');
    
    const checks = [];
    
    if (audioOutputs.length > 0) {
        checks.push(checkSpeakerOptimized(audioOutputs));
    } else {
        updateDeviceStatus('speaker', false);
        $('#speaker-select').html('<option>No speakers detected</option>');
    }
    
    if (audioInputs.length > 0) {
        checks.push(checkMicrophoneOptimized(audioInputs));
    } else {
        updateDeviceStatus('microphone', false);
        $('#microphone-select').html('<option>No microphone detected</option>');
    }
    
    if (videoInputs.length > 0) {
        checks.push(checkCameraOptimized(videoInputs));
    } else {
        updateDeviceStatus('camera', false);
        $('#camera-select').html('<option>No camera detected</option>');
    }
    
    await Promise.allSettled(checks);
}

async function checkSpeakerOptimized(audioOutputs) {
    try {
        const speakerSelect = $('#speaker-select');
        speakerSelect.empty().prop('disabled', false);
        
        audioOutputs.forEach((device, index) => {
            const deviceName = device.label || `Speaker ${index + 1}`;
            speakerSelect.append($('<option></option>').attr('value', device.deviceId).text(deviceName));
        });
        
        deviceStatus.speaker = true;
        updateDeviceStatus('speaker', true);
        
    } catch (error) {
        console.error('Speaker check failed:', error);
        deviceStatus.speaker = false;
        updateDeviceStatus('speaker', false);
        $('#speaker-select').html('<option>No speakers detected</option>');
    }
}

async function checkMicrophoneOptimized(audioInputs) {
    try {
        const stream = await Promise.race([
            navigator.mediaDevices.getUserMedia({ audio: true }),
            new Promise((_, reject) => setTimeout(() => reject(new Error('Microphone timeout')), 5000))
        ]);
        
        mediaStreams.push(stream);
        
        const microphoneSelect = $('#microphone-select');
        microphoneSelect.empty().prop('disabled', false);
        
        audioInputs.forEach((device, index) => {
            const deviceName = device.label || `Microphone ${index + 1}`;
            microphoneSelect.append($('<option></option>').attr('value', device.deviceId).text(deviceName));
        });
        
        deviceStatus.microphone = true;
        updateDeviceStatus('microphone', true);
        
    } catch (error) {
        console.error('Microphone check failed:', error);
        deviceStatus.microphone = false;
        updateDeviceStatus('microphone', false);
        $('#microphone-select').html('<option>Permission denied or no microphone</option>');
    }
}

async function checkCameraOptimized(videoInputs) {
    try {
        const stream = await Promise.race([
            navigator.mediaDevices.getUserMedia({ video: true }),
            new Promise((_, reject) => setTimeout(() => reject(new Error('Camera timeout')), 5000))
        ]);
        
        mediaStreams.push(stream);
        
        const cameraSelect = $('#camera-select');
        cameraSelect.empty().prop('disabled', false);
        
        videoInputs.forEach((device, index) => {
            const deviceName = device.label || `Camera ${index + 1}`;
            cameraSelect.append($('<option></option>').attr('value', device.deviceId).text(deviceName));
        });
        
        deviceStatus.camera = true;
        updateDeviceStatus('camera', true);
        
    } catch (error) {
        console.error('Camera check failed:', error);
        deviceStatus.camera = false;
        updateDeviceStatus('camera', false);
        $('#camera-select').html('<option>Permission denied or no camera</option>');
    }
}

function handleDetectionFailure() {
    Object.keys(deviceStatus).forEach(device => {
        if (!deviceStatus[device]) {
            updateDeviceStatus(device, false);
            $(`#${device}-select`).html('<option>Detection failed</option>');
        }
    });
}

function updateDeviceStatus(device, isWorking) {
    const statusElement = $(`#${device}-status`);
    
    if (isWorking) {
        statusElement.html('<i class="fas fa-check-circle text-success fs-4"></i>');
    } else {
        statusElement.html('<i class="fas fa-times-circle text-danger fs-4"></i>');
    }
}

function showActionButtons() {
    const cameraWorking = deviceStatus.camera;
    
    if (cameraWorking) {
        $('#ok-btn').show();
        $('#retry-btn').hide();
    } else {
        $('#ok-btn').hide();
        $('#retry-btn').show();
    }
    
    // Always show retry as fallback
    $('#retry-btn').show();
}

// ===== WEBCAM CAPTURE FUNCTIONS =====

async function startWebcamCapture() {
    try {
        showWebcamInterface();
        
        // Get selected camera or use default
        const selectedCameraId = $('#camera-select').val();
        const constraints = {
            video: {
                deviceId: selectedCameraId ? { exact: selectedCameraId } : undefined,
                width: { ideal: 640 },
                height: { ideal: 480 }
            }
        };
        
        currentVideoStream = await navigator.mediaDevices.getUserMedia(constraints);
        const videoElement = document.getElementById('webcam-preview');
        videoElement.srcObject = currentVideoStream;
        
        // Auto-capture after 3 seconds
        setTimeout(() => {
            if (currentVideoStream) {
                captureWebcamImage();
            }
        }, 3000);
        
    } catch (error) {
        console.error('Failed to start webcam capture:', error);
        showError('Failed to access camera. Please check permissions and try again.');
    }
}

function showWebcamInterface() {
    const authCardBody = $('.col-md-7 .card-body');
    authCardBody.html(`
        <div class="text-center">
            <div class="mb-3">
                <h6 class="text-muted">Position yourself in the frame</h6>
                <p class="small text-muted">Image will be captured and verified automatically in 3 seconds</p>
            </div>
            
            <div class="webcam-container mb-3" style="position: relative; display: inline-block;">
                <video id="webcam-preview" width="400" height="300" autoplay muted 
                       style="border: 2px solid #ddd; border-radius: 8px; background: #f8f9fa;"></video>
                <div class="countdown-overlay" id="countdown-overlay" 
                     style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                            font-size: 48px; font-weight: bold; color: #fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
                    3
                </div>
            </div>
            
            <canvas id="capture-canvas" style="display: none;"></canvas>
            
            <div id="webcam-status" class="text-muted mb-3">
                Preparing camera...
            </div>
        </div>
    `);
    
    // Start countdown
    startCountdown();
}

function startCountdown() {
    let count = 3;
    const countdownElement = $('#countdown-overlay');
    
    const countdown = setInterval(() => {
        count--;
        if (count > 0) {
            countdownElement.text(count);
        } else {
            countdownElement.hide();
            clearInterval(countdown);
        }
    }, 1000);
}

function captureWebcamImage() {
    try {
        const videoElement = document.getElementById('webcam-preview');
        const canvas = document.getElementById('capture-canvas');
        const ctx = canvas.getContext('2d');
        
        // Set canvas dimensions to match video
        canvas.width = videoElement.videoWidth || 640;
        canvas.height = videoElement.videoHeight || 480;
        
        // Draw current video frame to canvas
        ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
        
        // Convert to base64
        capturedImageData = canvas.toDataURL('image/jpeg', 0.8);
        
        // Stop video stream
        stopVideoStream();
        
        // Show captured image and auto-verify
        showCapturedImageAndVerify();
        
    } catch (error) {
        console.error('Failed to capture image:', error);
        showError('Failed to capture image. Please try again.');
    }
}

function showCapturedImageAndVerify() {
    const authCardBody = $('.col-md-7 .card-body');
    authCardBody.html(`
        <div class="text-center">
            <div class="mb-3">
                <h6 class="text-info">
                    <i class="fas fa-camera me-2"></i>Image captured successfully
                </h6>
            </div>
            
            <div class="captured-image-container mb-4">
                <img src="${capturedImageData}" alt="Captured Image" 
                     style="max-width: 100%; height: 300px; border: 2px solid #17a2b8; border-radius: 8px; object-fit: cover;">
            </div>
            
            <div id="verification-status" class="mb-3">
                <div class="text-info">
                    <i class="fas fa-spinner fa-spin me-2"></i>Verifying your identity automatically...
                </div>
            </div>
            
            <div class="d-flex justify-content-center">
                <button type="button" class="btn btn-outline-secondary" id="retry-webcam-btn">
                    <i class="fas fa-redo me-2"></i>Capture Again
                </button>
            </div>
        </div>
    `);
    
    // Auto-verify immediately after showing the captured image
    setTimeout(() => {
        submitForVerification();
    }, 500);
}

function retryWebcamCapture() {
    capturedImageData = null;
    $('#auth-status-badge')
        .removeClass('bg-success bg-danger')
        .addClass('bg-warning')
        .text('Pending');
    startWebcamCapture();
}

function submitForVerification() {
    if (!capturedImageData) {
        showError('No image captured. Please capture an image first.');
        return;
    }
    
    // Submit to server for verification
    $.ajax({
        url: image_verify, // Updated to use the new route
        method: 'POST',
        data: {
            webcam_image: capturedImageData,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        timeout: 30000,
        success: function(response) {
            if (response.success) {
                handleVerificationSuccess(response.message || 'Identity verified successfully!');
            } else {
                handleVerificationError(response.message || 'Verification failed');
            }
        },
        error: function(xhr, status, error) {
            let errorMessage = 'Verification failed. Please try again.';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (status === 'timeout') {
                errorMessage = 'Verification timeout. Please try again.';
            }
            
            handleVerificationError(errorMessage);
        }
    });
}

function handleVerificationSuccess(message = 'Authentication successful!') {
    isVerified = true;

    $('#auth-status-badge')
        .removeClass('bg-warning')
        .addClass('bg-success')
        .text('Success');
    
    $('#verification-status').html(`
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Success!</strong> ${message}
        </div>
    `);
    
    // Update retry button style
    $('#retry-webcam-btn').removeClass('btn-outline-secondary').addClass('btn-outline-success');
    
    // Enable start exam button
    enableStartExamButton();
    
    // Show success message
    showSuccessMessage('Identity verification completed successfully!');
}

function handleVerificationError(message) {

    $('#auth-status-badge')
        .removeClass('bg-warning')
        .addClass('bg-danger')
        .text('Failed');

    $('#verification-status').html(`
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Verification Failed:</strong> ${message}
        </div>
    `);
    
    // Show error-specific guidance
    if (message.includes('does not match') || message.includes('not matched')) {
        $('#verification-status').append(`
            <div class="alert alert-info mt-2">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Tips:</strong> Ensure good lighting, face the camera directly, and remove any obstructions.
            </div>
        `);
    }
    
    // Update retry button to be more prominent
    $('#retry-webcam-btn').removeClass('btn-outline-secondary').addClass('btn-warning');
}

function enableStartExamButton() {
    // Add start exam button to the page
    if ($('#start-exam-btn').length === 0) {
        $('body').append(`
            <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050;">
                <button type="button" class="btn btn-primary" id="start-exam-btn">
                    <i class="fas fa-play me-2"></i>Start Exam
                </button>
            </div>
        `);
        
        $('#start-exam-btn').on('click', function() {
            if (isVerified) {
                // Redirect to exam page or perform exam start action
                window.location.href = start_exam_url;
            } else {
                alert('Please complete identity verification first.');
            }
        });
    }
}

function showSuccessMessage(message) {
    // Create success toast/alert at top of page
    const successAlert = $(`
        <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" 
             style="z-index: 1060; min-width: 300px;" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Success!</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);
    
    $('body').append(successAlert);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        successAlert.alert('close');
    }, 5000);
}

function showError(message) {
    const authCardBody = $('.col-md-7 .card-body');
    authCardBody.html(`
        <div class="text-center">
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Error:</strong> ${message}
            </div>
            <button type="button" class="btn btn-primary" onclick="location.reload()">
                <i class="fas fa-redo me-2"></i>Try Again
            </button>
        </div>
    `);
}

function stopVideoStream() {
    if (currentVideoStream) {
        currentVideoStream.getTracks().forEach(track => track.stop());
        currentVideoStream = null;
    }
}

function cleanupStreams() {
    mediaStreams.forEach(stream => {
        if (stream && stream.getTracks) {
            stream.getTracks().forEach(track => track.stop());
        }
    });
    mediaStreams = [];
    stopVideoStream();
}

// ===== EVENT HANDLERS =====

// Cleanup on page unload
$(window).on('beforeunload', function() {
    cleanupStreams();
});

// Handle browser back button
window.addEventListener('popstate', function() {
    cleanupStreams();
});