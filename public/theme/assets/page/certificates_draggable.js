/**
 * DragDropHandler
 * Author : Avik Basak (Senior Software Engineer)
 */

class DragDropHandler {
  constructor(dropAreaId, originalImageUrl, increasedSizeId, hideBorderId, textPosition, previewSubmitId) {
    this.dropArea = document.getElementById(dropAreaId);
    this.originalImage = new Image();
    this.originalImage.src = originalImageUrl;
    this.increasedSize = document.getElementById(increasedSizeId);
    this.hideBorder = document.getElementById(hideBorderId);
    this.textPosition = textPosition;
    this.previewSubmit = document.getElementById(previewSubmitId);
    this.positionX = 0;
    this.positionY = 0;
    this.width = 0;
    this.step = 10;
    this.draggedElement = null;
    this.setupEvents();
  }

  // Initialize event listeners
  setupEvents() {
    this.adjustBackgroundHeight();
    window.addEventListener('resize', this.adjustBackgroundHeight.bind(this));

    const draggables = document.querySelectorAll('.draggable');
    draggables.forEach(draggable => {
      draggable.addEventListener('dragstart', this.handleDragStart.bind(this));
    });

    this.dropArea.addEventListener('dragover', this.handleDragOver.bind(this));
    this.dropArea.addEventListener('drop', this.handleDrop.bind(this));

    document.addEventListener('keydown', this.handleKeyDown.bind(this));
    this.increasedSize.addEventListener('change', this.handleSizeChange.bind(this));
    this.hideBorder.addEventListener('change', this.handleHideBorder.bind(this));

    this.setupRadioButtons();
    this.setupPreviewSubmit();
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

  // Handle drag start event
  handleDragStart(event) {
    event.dataTransfer.setData('text/plain', event.target.id);
  }

  // Handle drag over event
  handleDragOver(event) {
    event.preventDefault(); // Allow drop
  }

  // Handle drop event
  handleDrop(event) {
    event.preventDefault();

    const variableId = event.dataTransfer.getData('text/plain');
    this.draggedElement = document.getElementById(variableId);
    this.draggedElement.style.color = '#ffffff';
    this.draggedElement.style.fontSize = '21px';

    const rect = this.dropArea.getBoundingClientRect();
    const x = event.clientX - rect.left;
    const y = event.clientY - rect.top;

    const xPercent = (x / rect.width) * 100;
    const yPercent = (y / rect.height) * 100;

    const xOnOriginal = (xPercent / 100) * this.originalImage.width;
    const yOnOriginal = (yPercent / 100) * this.originalImage.height;

    this.positionX = xOnOriginal;
    this.positionY = yOnOriginal;

    console.log(`Dropped ${variableId} at X: ${xOnOriginal}px, Y: ${yOnOriginal}px on the original image.`);

    this.draggedElement.setAttribute('data-dropped', 'true');
    this.draggedElement.style.transition = "all 0.5s ease";
    this.draggedElement.style.position = 'absolute';
    this.draggedElement.style.left = `${xPercent}%`;
    this.draggedElement.style.top = `${yPercent}%`;
    this.dropArea.appendChild(this.draggedElement);

    this.width = parseInt((this.draggedElement.offsetWidth / this.originalImage.width) * 100);
    this.increasedSize.value = this.width;
  }

  // Handle keyboard movement of dragged element
  handleKeyDown(event) {
    if (this.draggedElement && this.draggedElement.getAttribute('data-dropped') === 'true') {
      let xPercent = (this.positionX / this.originalImage.width) * 100;
      let yPercent = (this.positionY / this.originalImage.height) * 100;

      if (event.key === 'ArrowLeft') {
        this.positionX -= this.step;
        xPercent = (this.positionX / this.originalImage.width) * 100;
        this.draggedElement.style.left = `${xPercent}%`;
      }
      if (event.key === 'ArrowRight') {
        this.positionX += this.step;
        xPercent = (this.positionX / this.originalImage.width) * 100;
        this.draggedElement.style.left = `${xPercent}%`;
      }
      if (event.key === 'ArrowUp') {
        event.preventDefault(); // Stop website scrolling
        this.positionY -= this.step;
        yPercent = (this.positionY / this.originalImage.height) * 100;
        this.draggedElement.style.top = `${yPercent}%`;
      }
      if (event.key === 'ArrowDown') {
        event.preventDefault(); // Stop website scrolling
        this.positionY += this.step;
        yPercent = (this.positionY / this.originalImage.height) * 100;
        this.draggedElement.style.top = `${yPercent}%`;
      }
    }
  }

  // Handle the change of size (increased size)
  handleSizeChange() {
    if(!this.draggedElement) {
      toastr.error('Please drag a parameter first');
    } else {
      var w = Number(this.increasedSize.value);
      this.draggedElement.style.width = `${this.width + w}%`;
    }
  }

  // Handle Hide
  handleHideBorder() {
    if(!this.draggedElement) {
      toastr.error('Please drag a parameter first');
    } else {
      if (this.hideBorder.checked) {
        this.dropArea.querySelectorAll('.draggable').forEach(element => {
          element.style.border = '0px dashed #dbdade';
        });
      } else {
        this.dropArea.querySelectorAll('.draggable').forEach(element => {
          element.style.border = '2px dashed #dbdade';
        });
      }
    }
  }

  // Setup radio button change event listener
  setupRadioButtons() {
    const radioButtons = document.querySelectorAll(`input[name="${this.textPosition}"]`);
    radioButtons.forEach(radio => {
      radio.addEventListener('change', event => {
        if(!this.draggedElement) {
          toastr.error('Please drag a parameter first');
        } else {
          const selectedValue = event.target.value;
          this.draggedElement.querySelector('.draggable-content').style.textAlign = selectedValue;
        }
      });
    });
  }

  // Setup the preview submit action
  setupPreviewSubmit() {
    this.previewSubmit.addEventListener('click', (event) => {
      event.preventDefault();
      const myTextarea = document.getElementById('preview');
      console.log(this.dropArea.innerHTML);
      myTextarea.value = this.dropArea.innerHTML;
      $('#form-validation').submit();
    });
  }
}