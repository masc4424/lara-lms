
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

$(function () {

  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
        let ajaxFormUrl = $(this).data('action');
        let headerId = $(this).data('id');
        let courseId = $(this).data('course-id');
        let structureId = $(this).data('structure-id');
        let courseTitle = $(this).data('course-title');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        data: {
            headerId:headerId,
            course_id: courseId,
            structure_id: structureId,
            course_title: courseTitle
        },
        dataType : "json",
        beforeSend:function(){         
            $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        },
        success:function(data){
            if(data.error) {
            toastr.error(data.error);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
            } else {
            $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
        }
        });   
    })




});
