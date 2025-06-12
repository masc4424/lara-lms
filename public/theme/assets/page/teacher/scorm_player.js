

let courseStructureContentSessionId;
let userId;
let itemId;

let scormData = {
    'cmi.core.lesson_status': 'not attempted',
    'cmi.core.lesson_location': '',
    'cmi.suspend_data': '',
    'cmi.core.score.raw': '',
    'cmi.core.score.max': '100',
    'cmi.core.score.min': '0',
    'cmi.core.exit': '',
    'cmi.core.session_time': '0000:00:00',
    'cmi.core.total_time': '0000:00:00'
};

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing SCORM...');
    if (window.scormConfig) {
        courseStructureContentSessionId = window.scormConfig.courseStructureContentSessionId;
        userId = window.scormConfig.userId;
        itemId = window.scormConfig.itemId || 'item_1';
        
        console.log('SCORM Config loaded:', {
            courseStructureContentSessionId,
            userId,
            itemId
        });
    } else {
        console.error('SCORM configuration not found');
        return;
    }
    
    loadScormProgress();
    
    setInterval(saveScormProgress, 30000); // Every 30 seconds
    
    window.addEventListener('beforeunload', function() {
        saveScormProgress();
    });
    
    const scormFrame = document.getElementById('scormFrame');
    if (scormFrame) {
        scormFrame.addEventListener('load', function() {
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'none';
                }
            }, 1000);
        });
    }
});

function loadScormProgress() {
    fetch('/teacher/course-mgt/contents/course/get-scorm-progress', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            course_structure_content_session_id: courseStructureContentSessionId
        })
    })
     .then(response => response.json())
        .then(data => {
            if (data && data.data) {
                try {
                    const savedData = JSON.parse(data.data);
                    Object.assign(scormData, savedData);
                } catch (e) {
                    console.log('No valid saved data found');
                }
            }
            
            if (data && data.location) {
                scormData['cmi.core.lesson_location'] = data.location;
            }
            if (data && data.suspend_data) {
                scormData['cmi.suspend_data'] = data.suspend_data;
            }
            if (data && data.status) {
                scormData['cmi.core.lesson_status'] = data.status;
            }
        })
        .catch(error => console.log('Error loading progress:', error));

}

window.API_1484_11 = {
    Initialize: function(parameter) {
        console.log('SCORM Initialize called');
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
        return "true";
    },
    
    Terminate: function(parameter) {
        console.log('SCORM Terminate called');
        saveScormProgress();
        return "true";
    },
    
    GetValue: function(element) {
        console.log('GetValue:', element);
        return scormData[element] || "";
    },
    
    SetValue: function(element, value) {
        console.log('SetValue:', element, '=', value);
        if (element === 'cmi.suspend_data') {
            console.log('Suspend data being set:', value.length, 'characters');
            console.log('First 100 chars:', value.substring(0, 100));
        }
        scormData[element] = value;
        
        if (element === 'cmi.core.lesson_status' || 
            element === 'cmi.core.lesson_location' || 
            element === 'cmi.suspend_data') {
            saveScormProgress();
        }
        
        return "true";
    },
    
    Commit: function(parameter) {
        console.log('SCORM Commit called');
        saveScormProgress();
        return "true";
    },
    
    GetLastError: function() {
        return "0";
    },
    
    GetErrorString: function(errorCode) {
        return "No error";
    },
    
    GetDiagnostic: function(errorCode) {
        return "No diagnostic available";
    }
};

window.API = window.API_1484_11;

function saveScormProgress() {
    if (!courseStructureContentSessionId || !userId) {
        console.warn('Missing required configuration for saving SCORM progress');
        return;
    }
    
    const status = scormData['cmi.core.lesson_status'] || 'incomplete';
    const location = scormData['cmi.core.lesson_location'] || '';
    const suspendData = scormData['cmi.suspend_data'] || '';
    const score = scormData['cmi.core.score.raw'] || null;
    
    let progress = '0';
    if (status === 'completed' || status === 'passed') {
        progress = '100';
    } else if (status === 'incomplete' || status === 'failed') {
        progress = '50';
    }

    fetch('/teacher/course-mgt/contents/course/save-scorm-progress', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            course_structure_content_session_id: courseStructureContentSessionId,
            item_id: itemId,
            data: JSON.stringify(scormData),
            status: status,
            score: score,
            progress: progress,
            suspend_data: suspendData,
            location: location
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('Progress saved:', data);
    })
    .catch(error => {
        console.error('Error saving progress:', error);
    });
}
