var anotation=function(pdfurl)
{
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
    const url = pdfurl; // Add your PDF URL
    let pdfDoc = null;
    const scale = 0.9;
    this.number_of_pages = 0;
    //var fabobj=[{}];
    this.fabobj=[];
    this.page_render_done=0;
    this.current_canvas=0;
    this.tool_option=0;
    var loadingTask = pdfjsLib.getDocument(url);
    let fabricCanvas = null;
    this.textBoxText ="                         ";
    this.color='#000000';
    this.borderSize=2;
    this.fontSize=25;
    this.fillColor='rgba(255, 0, 0, 0.3)'
    this.markercolor='rgba(171,255,50,0.6)';

    var objindex=0;

    var me=this;

    loadingTask.promise.then(function(pdf) {
        pdfDoc=pdf;
        console.log('PDF loaded');
        var numPages = pdf.numPages;
        me.number_of_pages = pdf.numPages;
        console.log(numPages)
        for (let pageNum = 1; pageNum <= numPages; pageNum++) 
        { 
            objindex=pageNum;
            pdfDoc.getPage(pageNum).then(page => {
                // pdfDoc = page;
                const viewport = page.getViewport({scale: scale});
                var canvas = document.createElement('canvas');
                document.getElementById('pdf-container').appendChild(canvas);
                canvas.className='pdf-canvas';
                canvas.id="page-"+pageNum+"-canvas";
                var id="page-"+pageNum+"-canvas";                      
                var ctx = canvas.getContext('2d');     
                canvas.height = viewport.height;
                canvas.width = viewport.width;           
                $('.annotation-left').css('height',$(window).height()+'px')
                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
            
            

                var renderTask = page.render(renderContext);
                renderTask.promise.then(function () 
                {
                    me.page_render_done++;
                    console.log(me.page_render_done+'=='+me.number_of_pages)
                    if (me.page_render_done == me.number_of_pages)
                    {
                        /*var background = canvas.toDataURL('image/png');
                        var fabricCanvas = new fabric.Canvas(id, {
                            freeDrawingBrush: {
                            width: 1,
                            },
                        });
                        me.fabobj.push(fabricCanvas);
                        
                        fabricCanvas.setBackgroundImage(
                            background,
                            fabricCanvas.renderAll.bind(fabricCanvas)
                        );*/

                        me.set_febric_canvas();
                    }
                });
                
            
                
            });
        }
    });

  
    this.set_febric_canvas = function()
    {
        var init = this;
       
        let canvas_contenar = $('#pdf-container'+ ' canvas');
            canvas_contenar.each(function (index, el) 
            {                //console.log(el.id)
                var background = el.toDataURL('image/png');                
                var fabricCanvas = new fabric.Canvas(el.id, {
                    freeDrawingBrush: {
                    width: 1,
                    },
                });

                init.fabobj.push(fabricCanvas);
            
                fabricCanvas.setBackgroundImage(
                    background,
                    fabricCanvas.renderAll.bind(fabricCanvas)
                );

                $(fabricCanvas.upperCanvasEl).click(function (event) {
                    init.current_canvas = index;                    
                    init.fabClickHandler(event, fabricCanvas);
                });
            })
    }

    this.fabClickHandler = function(event, fabObj)
    {
        var init=this;
        var toolel_ement;
       
        if (init.tool_option == 2) 
        {
          
            toolel_ement = new fabric.IText(init.textBoxText, {
                left: event.clientX - fabObj.upperCanvasEl.getBoundingClientRect().left,
                top: event.clientY - fabObj.upperCanvasEl.getBoundingClientRect().top,
                fill: init.color,
                fontSize: init.fontSize,
                selectable: true
            });
            init.tool_option=1;
        }
        else if (init.tool_option == 3) 
        {
            toolel_ement = new fabric.Rect({
              left: event.clientX - fabObj.upperCanvasEl.getBoundingClientRect().left,
              top: event.clientY - fabObj.upperCanvasEl.getBoundingClientRect().top,
              width: 100,
              height: 100,
              fill: init.markercolor,
              stroke: init.color,
              strokeSize: init.borderSize,
            });
            init.tool_option=1;
        }

        else if (init.tool_option == 4) 
        {
            // Initiate a Circle instance 
            var toolel_ement = new fabric.Circle({ 
                radius: 50,
                left:fabObj.upperCanvasEl.getBoundingClientRect().left,
                top:fabObj.upperCanvasEl.getBoundingClientRect().top,   
                fill: '', 
                stroke: init.color, 
                strokeWidth: 3 
            }); 

            init.tool_option=1;
        }
        else if(init.tool_option == 5)
        {
            var toolel_ement = new fabric.Line([event.clientX,event.clientY,100,event.clientY], {
                stroke: init.color
            });
            init.tool_option=1;
            
        }


        if (toolel_ement) {
            fabObj.add(toolel_ement);
            fabObj.setActiveObject(toolel_ement);
            if(init.tool_option==2)
            {
                toolel_ement.enterEditing();
            }
            
        }
    }   
};

anotation.prototype.enableDrawMode = function () 
{
    var init = this;
    init.tool_option=1;
    if (init.fabobj.length > 0) 
    {
        $.each(init.fabobj, function (index, fabobj) {
            fabobj.isDrawingMode = true;
            fabobj.freeDrawingBrush.width =1;
            fabobj.freeDrawingBrush.color =init.color;
            //fabobj.freeDrawingBrush.color = 'rgba(255, 255, 0, 0.5)';
            
        });
    }
};


anotation.prototype.setMarkercolor=function (color)
{
    var init = this;
    init.markercolor=color;
   // fabobj.freeDrawingBrush.color=color;
   if (init.fabobj.length > 0) 
   {
       $.each(init.fabobj, function (index, fabobj) {
           fabobj.isDrawingMode = true;                     
           fabobj.freeDrawingBrush.color = init.markercolor;           
       });
   }
}

anotation.prototype.enableMarker = function (value) 
{ 
    var init = this;
    if (init.fabobj.length > 0) 
    {
        $.each(init.fabobj, function (index, fabobj) {     
            fabobj.freeDrawingBrush.width = 30;     
            fabobj.freeDrawingBrush.markercolor = value;
        });
    }
};

anotation.prototype.updateColor = function(value)
{
    var init = this;
    if (init.fabobj.length > 0) 
    {
        $.each(init.fabobj, function (index, fabobj) {          
            fabobj.freeDrawingBrush.color = value;
            init.color=value;
        });
    }
}


anotation.prototype.updateBrushSize = function(size)
{
    var init = this;
    if (init.fabobj.length > 0) 
    {
        $.each(init.fabobj, function (index, fabobj) {
            fabobj.isDrawingMode=true;          
            fabobj.freeDrawingBrush.width = size;
            fabobj.freeDrawingBrush.color =init.color;
        });
    }
}


anotation.prototype.updateFontSize = function (size) {
    this.fontSize = size;
};

anotation.prototype.AddTextBox = function (text) {
    var init = this;
    init.tool_option=2;    
    //console.log('tiger2')
    if (typeof text === 'string') { 
        init.textBoxText = text;
    }
    if (init.fabobj.length > 0) {
      $.each(init.fabobj, function (index, fabobj) {
        fabobj.isDrawingMode = false;
      });
    }
    console.log(init.isTextToolActive)
}

anotation.prototype.AddRectangle = function () {
    var init = this;
  
    init.tool_option = 3;
    if (init.fabobj.length > 0) {
      $.each(init.fabobj, function (index, fabobj) {
        fabobj.isDrawingMode = false;
      });
    }
};

anotation.prototype.AddArrow = function (onDrawnCallback = null) {
    var init = this;
    init.active_tool = 3;
    if (init.fabobj.length > 0) {
      $.each(init.fabobj, function (index, fabricObj) {
        fabricObj.isDrawingMode = false;
        new Arrow(fabobj, init.color, function () {
          init.active_tool = 0;
          if (typeof onDrawnCallback === 'function') {
            onDrawnCallback();
          }
        });
      });
    }
  };
  


anotation.prototype.deleteSelectedObject = function () {
    var init = this;
    var activeObject = init.fabobj[init.current_canvas].getActiveObject();
    if (activeObject) {
      if (confirm('Are you sure ?')) {
        init.fabobj[init.current_canvas].remove(activeObject);
      }
    }
};


anotation.prototype.AddCircle = function () 
{
    var init=this;
    init.tool_option = 4;
}

anotation.prototype.AddLine = function () 
{
    var init=this;
    init.tool_option = 5;
}

anotation.prototype.enableEraser = function () 
{
    var init = this;
    
    if (init.fabobj.length > 0) 
    {
        $.each(init.fabobj, function (index, fabobj) {
            fabobj.isDrawingMode = true;
            fabobj.freeDrawingBrush.width =30;
            fabobj.freeDrawingBrush.color ='#FFFFFF';
        });
    }
};



anotation.prototype.clearPages = function () {
    var init = this;
    var fabricObj = init.fabobj[init.current_canvas];
    var bg = fabricObj.backgroundImage;
    if (confirm('Are you sure clear all anotation?')) {
      fabricObj.clear();
      fabricObj.setBackgroundImage(bg, fabricObj.renderAll.bind(fabricObj));
    }
  };


  anotation.prototype.save_pdf_file = function (fileName) {
    var init = this;
    var format = init.format || 'a4';
    var orientation = init.orientation || 'portrait';
    if (!init.fabobj.length) return;
    var doc = new jspdf.jsPDF({ format, orientation });
    if (typeof fileName === 'undefined') {
      fileName = `${new Date().getTime()}.pdf`;
    }
  
    init.fabobj.forEach(function (fabricObj, index) {
      if (index != 0) {
        doc.addPage(format, orientation);
        doc.setPage(index + 1);
      }
      doc.addImage(
        fabricObj.toDataURL({
          format: 'png',
        }),
        init.pageImageCompression == 'NONE' ? 'PNG' : 'JPEG',
        0,
        0,
        doc.internal.pageSize.getWidth(),
        doc.internal.pageSize.getHeight(),
        `page-${index + 1}`,
        ['FAST', 'MEDIUM', 'SLOW'].indexOf(init.pageImageCompression) >= 0 ?
          init.pageImageCompression :
          undefined
      );
      if (index === init.fabobj.length - 1) {
        var blob = doc.output('blob');
        var assignExamStudentId = $('#assignExamStudentId').val();
        var formData = new FormData();
        formData.append('pdfFile', blob, fileName);
        formData.append('assign_exam_student_id',assignExamStudentId);
        //return false;
        // Use AJAX to upload the file
        $.ajax({
            url: APP_URL+'/upload-evaluation-annotation',
            headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            data: formData,
            processData: false, // prevent jQuery from automatically transforming the data into a query string
            contentType: false,
            success: function(data){
                Swal.fire({title: 'Success!', text: 'File save successfully', className: "swal-back", icon: 'success', confirmButtonText: 'Ok', showConfirmButton: true, showCancelButton: false})
            },
            error: function(xhr, status, error){
                alert('An error occurred: ' + error);
            },
            complete: function() {
            $('#annotationContainer').block({
                message: '<div class="spinner-border text-white" role="status"></div>',
                timeout: 5,
                css: {
                    backgroundColor: 'transparent',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
            }
        });
        //doc.save(fileName);
      }
    });
  };


anotation.prototype.EnableUndo = function () {
    var init = this; 
    
    if (init.fabobj.length > 0) 
    {
      init.fabobj[init.current_canvas]._objects.pop();
      init.fabobj[init.current_canvas].renderAll();
    }
};


  /*function undo(){
    if(canvas._objects.length>0){
     h.push(canvas._objects.pop());
     canvas.renderAll();
    }
  }
  function redo(){
    
    if(h.length>0){
      isRedoing = true;
     canvas.add(h.pop());
    }
  }
*/
  /*
  function generateAndUploadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.text("Hello world!", 10, 10);
            doc.save('Test.pdf', {returnPromise: true}).then((blob) => {
                const formData = new FormData();
                formData.append('file', blob, 'Test.pdf');

                $.ajax({
                    url: '/upload',  // Your server-side upload handler
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        console.log('Upload successful!');
                    },
                    error: function(xhr, status, error) {
                        console.log('Upload failed:', error);
                    }
                });
            });
        }*/
//anotation

