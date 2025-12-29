/**
 * Exam Fullscreen Handler
 * Triggers fullscreen mode when exam page loads
 * Author: System Generated
 * Version: 1.0
 */

(function() {
  'use strict';

  // Fullscreen API helper functions
  const fullscreenAPI = {
    request: function(element) {
      if (element.requestFullscreen) {
        return element.requestFullscreen();
      } else if (element.webkitRequestFullscreen) {
        return element.webkitRequestFullscreen();
      } else if (element.mozRequestFullScreen) {
        return element.mozRequestFullScreen();
      } else if (element.msRequestFullscreen) {
        return element.msRequestFullscreen();
      }
      return Promise.reject(new Error('Fullscreen API not supported'));
    },
    
    exit: function() {
      if (document.exitFullscreen) {
        return document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        return document.webkitExitFullscreen();
      } else if (document.mozCancelFullScreen) {
        return document.mozCancelFullScreen();
      } else if (document.msExitFullscreen) {
        return document.msExitFullscreen();
      }
      return Promise.reject(new Error('Exit fullscreen not supported'));
    },
    
    isFullscreen: function() {
      return !!(document.fullscreenElement || 
                document.webkitFullscreenElement || 
                document.mozFullScreenElement || 
                document.msFullscreenElement);
    }
  };

  // Show fullscreen prompt on page load
  function showFullscreenPrompt() {
    Swal.fire({
      title: 'Enter Fullscreen Mode',
      html: '<p>This exam requires fullscreen mode for security purposes.</p>',
      icon: 'info',
      confirmButtonText: '<i class="fa fa-expand mr-2"></i>Enter Fullscreen',
      allowOutsideClick: false,
      allowEscapeKey: false,
      showCancelButton: false,
      customClass: {
        confirmButton: 'btn btn-primary btn-lg'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        enterFullscreen();
      }
    });
  }

  // Enter fullscreen mode
  function enterFullscreen() {
    const elem = document.documentElement;
    
    fullscreenAPI.request(elem)
      .then(() => {
        console.log('Entered fullscreen mode');
        // Store fullscreen state
        sessionStorage.setItem('examFullscreenEnabled', 'true');
      })
      .catch((err) => {
        console.error('Error entering fullscreen:', err);
        Swal.fire({
          title: 'Fullscreen Required',
          text: 'Unable to enter fullscreen mode. Please try pressing F11 manually or allow fullscreen permissions.',
          icon: 'error',
          confirmButtonText: 'Try Again',
          allowOutsideClick: false,
          allowEscapeKey: false
        }).then(() => {
          showFullscreenPrompt();
        });
      });
  }

  // Monitor fullscreen changes
  function monitorFullscreen() {
    const fullscreenChangeEvents = [
      'fullscreenchange',
      'webkitfullscreenchange',
      'mozfullscreenchange',
      'MSFullscreenChange'
    ];

    fullscreenChangeEvents.forEach(event => {
      document.addEventListener(event, function() {
        if (!fullscreenAPI.isFullscreen()) {
          // User exited fullscreen
          console.warn('Fullscreen mode exited');
          
          // Show warning after a brief delay
          setTimeout(() => {
            if (!fullscreenAPI.isFullscreen()) {
              Swal.fire({
                title: 'Warning!',
                text: 'You have exited fullscreen mode. Please re-enter fullscreen to continue the exam.',
                icon: 'warning',
                confirmButtonText: 'Re-enter Fullscreen',
                allowOutsideClick: false,
                allowEscapeKey: false
              }).then(() => {
                enterFullscreen();
              });
            }
          }, 500);
        }
      });
    });
  }

  // Initialize fullscreen handler
  function init() {
    // Check if exam panel exists (only run on exam page)
    if ($('#exam_panel').length > 0) {
      // Small delay to ensure page is fully loaded
      setTimeout(() => {
        showFullscreenPrompt();
        monitorFullscreen();
      }, 500);
    }
  }

  // Initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // Cleanup on page unload
  window.addEventListener('beforeunload', function() {
    if (fullscreenAPI.isFullscreen()) {
      fullscreenAPI.exit().catch(err => console.error('Error exiting fullscreen:', err));
    }
    sessionStorage.removeItem('examFullscreenEnabled');
  });

})();