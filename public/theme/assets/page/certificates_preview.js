/**
 * DragDropHandler
 * Author : Avik Basak (Senior Software Engineer)
 */

class DragDropHandler {
  constructor(dropAreaId, originalImageUrl) {
    this.dropArea = document.getElementById(dropAreaId);
    this.originalImage = new Image();
    this.originalImage.src = originalImageUrl;
    this.setupEvents();
  }

  // Initialize event listeners
  setupEvents() {
    this.adjustBackgroundHeight();
  }

  // Adjust the background height of the drop area
  adjustBackgroundHeight() {
    this.originalImage.onload = () => {
      const aspectRatio = this.originalImage.height / this.originalImage.width;
      const containerWidth = this.dropArea.offsetWidth;
      const containerHeight = containerWidth * aspectRatio;
      this.dropArea.style.height = `${containerHeight}px`;
      console.log(`Container adjusted to: ${containerWidth}px (W) x ${containerHeight}px (H)`);
    };
  }
}

document.getElementById('downloadBtn').addEventListener('click', async function () {
  const previewElement = document.getElementById('dropArea');

  // Use html2canvas to capture the div
  html2canvas(previewElement, {
    scale: 3, // improves quality
    useCORS: true,
    allowTaint: true
  }).then(canvas => {
    const imageData = canvas.toDataURL('image/png');
    
    // Use jsPDF to create a PDF
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF({
      orientation: 'landscape', // or 'portrait' based on template
      unit: 'px',
      format: [canvas.width, canvas.height]
    });

    pdf.addImage(imageData, 'PNG', 0, 0, canvas.width, canvas.height);
    pdf.save('certificate-preview.pdf');
  });
});