var anotationObj=new anotation(pdfurl);

function setDrawMode()
{
    $("#pdf-container").removeClass('markercur');
    $("#pdf-container").removeClass('erasercur');
    $("#pdf-container").removeClass('crosshair'); 
    $("#pdf-container").addClass('pencilcur');
    anotationObj.enableDrawMode();
}


function changeColor(color)
{
    //$('.upper-canvas').addClass('pencilcur');
    anotationObj.updateColor(color)
}


function changebrushsize(size){
    anotationObj.updateBrushSize(size)
}

function changeFontSize(size)
{
    anotationObj.updateFontSize(size);
}

function add_text_box_control(){ //console.log('textbox tigger')
    $("#pdf-container").removeClass('pencilcur');
    $("#pdf-container").removeClass('erasercur');
    $("#pdf-container").removeClass('markercur');  
    $("#pdf-container").addClass('crosshair');  
    anotationObj.AddTextBox()
}

function add_rec_to_window()
{
    anotationObj.AddRectangle();
}

function draw_arrow()
{ 
    event.preventDefault();  
    anotationObj.AddArrow(function () {
        $('.tool-button').first().find('i').click();
    });
}

function draw_circle()
{    
    $("#pdf-container").removeClass('pencilcur');
    $("#pdf-container").removeClass('erasercur');
    $("#pdf-container").removeClass('markercur');  
    $("#pdf-container").addClass('crosshair');  
    anotationObj.AddCircle();
}

function draw_line()
{   
    $("#pdf-container").removeClass('pencilcur');
    $("#pdf-container").removeClass('erasercur');
    $("#pdf-container").removeClass('markercur');  
    $("#pdf-container").addClass('crosshair');  
    anotationObj.AddLine();
}


function delte_obj()
{
    anotationObj.deleteSelectedObject();
}

function anotation_eraser()
{
    $("#pdf-container").removeClass('markercur');
    $("#pdf-container").removeClass('pencilcur');
    $("#pdf-container").removeClass('crosshair'); 
    $("#pdf-container").addClass('erasercur');
    anotationObj.enableEraser();
}

function annotation_clearall()
{
    anotationObj.clearPages();
}

function saveme()
{
    // $('#annotationContainer').block({
    //     message: '<div class="spinner-border text-white" role="status"></div>',
    //     css: {
    //         backgroundColor: 'transparent',
    //         border: '0'
    //     },
    //     overlayCSS: {
    //         opacity: 0.5
    //     }
    // });
    anotationObj.save_pdf_file('anotation-output.pdf');
}


function setmarker()
{
    $("#pdf-container").removeClass('pencilcur');
    $("#pdf-container").removeClass('erasercur');
    $("#pdf-container").addClass('markercur');
    $("#pdf-container").removeClass('crosshair'); 
    anotationObj.setMarkercolor('rgba(171,255,50,0.6)');
    anotationObj.enableMarker();
}


document.querySelector('.toggle-btn').addEventListener('click', function() {    
    var palette = document.querySelector('.palette');
    var isOpen = palette.style.transform === 'scaleY(1)';
    palette.style.transform = isOpen ? 'scaleY(0)' : 'scaleY(1)';
});


function selectColor(color) { 

    anotationObj.setMarkercolor(color);
    document.getElementById('toggle-btn').style.backgroundColor = color;
    //document.getElementsByClassName('fa-highlighter').style.color = color;
    //$('.fa-highlighter').css('color',color);
    //$('#marker').css('border','1px solid '+color);
    //$('#marker').css('backgroundColor','#333333');
    
    
    var palette = document.querySelector('.palette');
    var isOpen = palette.style.transform === 'scaleY(1)';
    palette.style.transform = isOpen ? 'scaleY(0)' : 'scaleY(1)';
    
}

$('html').keyup(function(e){
    if(e.keyCode == 46) {
        anotationObj.deleteSelectedObject();
        $('.toolbar button.option').removeClass('active');
    }
});

function annotation_undo()
{
    anotationObj.EnableUndo();
}

$('html').keyup(function(e){
    if (e.keyCode == 90 && e.ctrlKey) {
        anotationObj.EnableUndo();
    }
});

$(".toolbar button.option").on('click',function(){
    $(this).addClass('active').siblings().removeClass('active');    
});

