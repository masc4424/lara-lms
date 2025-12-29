/**
 * Standalone CKEditor Manager for Online Examination
 * Works independently without modifying examination.js
 * Author: System Generated
 * Version: 1.0
 */

(function() {
  'use strict';

  // Wait for CKEDITOR to be loaded
  if (typeof CKEDITOR === 'undefined') {
    console.error('CKEDITOR is not loaded');
    return;
  }

  // Configuration
  var config = {
    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
    height: 100,
    removeButtons: 'PasteFromWord',
    extraPlugins: 'mathjax'
  };

  // Store original CKEDITOR.replace function
  var originalReplace = CKEDITOR.replace;

  /**
   * Override CKEDITOR.replace to add safety checks
   */
  CKEDITOR.replace = function(element, instanceConfig) {
    var editorId = typeof element === 'string' ? element : element.id;
    
    // Check if element exists
    if (!document.getElementById(editorId)) {
      console.warn('CKEditor: Element not found - ' + editorId);
      return null;
    }

    // Check if instance already exists
    if (CKEDITOR.instances[editorId]) {
      // If already ready, don't reinitialize
      if (CKEDITOR.instances[editorId].status === 'ready') {
        console.log('CKEditor: Instance already ready - ' + editorId);
        return CKEDITOR.instances[editorId];
      }
      
      // If exists but not ready, destroy it safely
      try {
        console.log('CKEditor: Destroying existing instance - ' + editorId);
        CKEDITOR.instances[editorId].destroy(true);
        delete CKEDITOR.instances[editorId];
      } catch(e) {
        console.warn('CKEditor: Error destroying instance - ' + editorId, e);
        delete CKEDITOR.instances[editorId];
      }
    }

    // Add default event handlers if not provided
    if (!instanceConfig) {
      instanceConfig = {};
    }
    
    if (!instanceConfig.on) {
      instanceConfig.on = {};
    }

    // Wrap original event handlers
    var originalInstanceReady = instanceConfig.on.instanceReady;
    var originalChange = instanceConfig.on.change;
    var originalKey = instanceConfig.on.key;
    var originalPaste = instanceConfig.on.paste;

    instanceConfig.on.instanceReady = function(ev) {
      console.log('CKEditor: Instance ready - ' + editorId);
      if (originalInstanceReady) {
        originalInstanceReady.call(this, ev);
      }
      this.focus();
    };

    instanceConfig.on.change = function(ev) {
      if (originalChange) {
        originalChange.call(this, ev);
      }
      if (typeof onlineExam !== 'undefined' && onlineExam.clearAnswerEnableOrDisable) {
        onlineExam.clearAnswerEnableOrDisable();
      }
    };

    instanceConfig.on.key = function(ev) {
      if (originalKey) {
        originalKey.call(this, ev);
      }
      if (typeof onlineExam !== 'undefined' && onlineExam.clearAnswerEnableOrDisable) {
        onlineExam.clearAnswerEnableOrDisable();
      }
    };

    instanceConfig.on.paste = function(ev) {
      if (originalPaste) {
        originalPaste.call(this, ev);
      }
      ev.cancel();
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'Warning!',
          text: "Copy Paste is disabled for this exam",
          icon: 'warning',
          confirmButtonText: 'Ok'
        });
      }
      if (typeof onlineExam !== 'undefined' && onlineExam.clearAnswerEnableOrDisable) {
        onlineExam.clearAnswerEnableOrDisable();
      }
    };

    // Call original replace function
    try {
      var instance = originalReplace.call(CKEDITOR, element, instanceConfig);
      return instance;
    } catch(e) {
      console.error('CKEditor: Error creating instance - ' + editorId, e);
      return null;
    }
  };

  /**
   * Monitor DOM changes and initialize editors for active questions only
   */
  function initActiveQuestionEditors() {
    // Find all textarea.editor elements in active questions
    var activeEditors = document.querySelectorAll('.exam_question_container.active textarea.editor');
    
    activeEditors.forEach(function(textarea) {
      var editorId = textarea.id;
      
      // Skip if no ID or already initialized
      if (!editorId || (CKEDITOR.instances[editorId] && CKEDITOR.instances[editorId].status === 'ready')) {
        return;
      }

      // Initialize the editor
      setTimeout(function() {
        if (document.getElementById(editorId)) {
          console.log('CKEditor Manager: Auto-initializing - ' + editorId);
          CKEDITOR.replace(editorId, config);
        }
      }, 100);
    });
  }

  /**
   * Clean up editors in inactive questions
   */
  function cleanupInactiveEditors() {
    for (var instanceName in CKEDITOR.instances) {
      if (CKEDITOR.instances.hasOwnProperty(instanceName)) {
        var element = document.getElementById(instanceName);
        
        // Check if editor is not in an active question
        if (element) {
          var container = element.closest('.exam_question_container');
          if (container && !container.classList.contains('active')) {
            try {
              console.log('CKEditor Manager: Cleaning up inactive editor - ' + instanceName);
              CKEDITOR.instances[instanceName].destroy(true);
              delete CKEDITOR.instances[instanceName];
            } catch(e) {
              console.warn('CKEditor Manager: Error cleaning up - ' + instanceName, e);
              delete CKEDITOR.instances[instanceName];
            }
          }
        }
      }
    }
  }

  /**
   * Observer to watch for DOM changes
   */
  var observer = new MutationObserver(function(mutations) {
    var shouldReinitialize = false;
    
    mutations.forEach(function(mutation) {
      if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
        var target = mutation.target;
        if (target.classList.contains('exam_question_container')) {
          shouldReinitialize = true;
        }
      }
    });

    if (shouldReinitialize) {
      // Debounce the reinitialization
      clearTimeout(window.ckeditorReinitTimeout);
      window.ckeditorReinitTimeout = setTimeout(function() {
        console.log('CKEditor Manager: Detected question change, reinitializing...');
        initActiveQuestionEditors();
      }, 200);
    }
  });

  /**
   * Start observing when DOM is ready
   */
  function startObserving() {
    var examPanel = document.getElementById('exam_panel');
    if (examPanel) {
      observer.observe(examPanel, {
        attributes: true,
        attributeFilter: ['class'],
        subtree: true
      });
      console.log('CKEditor Manager: Started observing DOM changes');
    }
  }

  /**
   * Initialize on page load
   */
  function init() {
    console.log('CKEditor Manager: Initializing standalone manager');
    
    // Initialize editors in currently active question
    initActiveQuestionEditors();
    
    // Start observing for changes
    startObserving();
    
    // Clean up inactive editors periodically
    setInterval(cleanupInactiveEditors, 5000);
  }

  // Initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // Initialize after a short delay to ensure exam page is ready
  setTimeout(init, 500);

  // Cleanup on page unload
  window.addEventListener('beforeunload', function() {
    console.log('CKEditor Manager: Cleaning up all instances');
    for (var instanceName in CKEDITOR.instances) {
      if (CKEDITOR.instances.hasOwnProperty(instanceName)) {
        try {
          CKEDITOR.instances[instanceName].destroy(true);
        } catch(e) {
          console.warn('Error destroying editor on unload:', e);
        }
      }
    }
  });

  console.log('CKEditor Manager: Standalone manager loaded');

})();