
function toggleView(viewType) {
    if (viewType === 'view') {
        document.getElementById('viewResponseSection').style.display = 'flex';
        document.getElementById('hideResponseSection').style.display = 'none';
        
        // Show only the Hide Responses button
        document.getElementById('toggleViewBtn').style.display = 'none';
        document.getElementById('toggleHideBtn').style.display = 'inline-block';
    } else {
        document.getElementById('viewResponseSection').style.display = 'none';
        document.getElementById('hideResponseSection').style.display = 'block';
        
        // Show only the View Responses button
        document.getElementById('toggleViewBtn').style.display = 'inline-block';
        document.getElementById('toggleHideBtn').style.display = 'none';
    }
}

// Initialize with view response section visible and only the Hide button showing
document.addEventListener('DOMContentLoaded', function() {
    toggleView('view');
});
