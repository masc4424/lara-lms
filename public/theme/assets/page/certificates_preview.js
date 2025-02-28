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