const url = pdfURL; // Add your PDF URL
let pdfDoc = null;
const scale = 1.5;
const pdfCanvas = document.getElementById('pdf-canvas');
const ctx = pdfCanvas.getContext('2d');
const drawingCanvas = new fabric.Canvas('drawing-canvas', {
    isDrawingMode: false
});

// Load the PDF
pdfjsLib.getDocument(url).promise.then(doc => {
    pdfDoc = doc;
    renderPage(1);
});

function renderPage(num) {
    pdfDoc.getPage(num).then(page => {
        const viewport = page.getViewport({ scale });
        pdfCanvas.height = viewport.height;
        pdfCanvas.width = viewport.width;
        drawingCanvas.setHeight(viewport.height);
        drawingCanvas.setWidth(viewport.width);

        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        page.render(renderContext);

        
    });
}

function setDrawMode() {
    drawingCanvas.freeDrawingBrush.width = 5;
    drawingCanvas.isDrawingMode = true;
}

function setTextMode() {
    drawingCanvas.isDrawingMode = false;
    const text = new fabric.IText('Type here', {
        left: 50,
        top: 100,
        fontFamily: 'arial',
        fill: drawingCanvas.freeDrawingBrush.color,
        fontSize: 20
    });
    drawingCanvas.add(text);
    text.enterEditing();
}

function changeColor(value) {
    drawingCanvas.freeDrawingBrush.color = value;
    if (drawingCanvas.getActiveObject()) {
        drawingCanvas.getActiveObject().set('fill', value);
        drawingCanvas.requestRenderAll();
    }
}
