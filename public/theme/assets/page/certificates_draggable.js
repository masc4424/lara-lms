/**
 * DragDropHandler
 * Author : Avik Basak (Senior Software Engineer)
 */

class DragDropHandler {
  constructor(dropAreaId, originalImageUrl, increasedSizeId, hideBorderId, textStyle, textPosition, fontId, fontsizeId, textColor, undoItemId, previewSubmitId, publishedId) {
    this.dropArea = document.getElementById(dropAreaId);
    this.originalImage = new Image();
    this.originalImage.src = originalImageUrl;
    this.increasedSize = document.getElementById(increasedSizeId);
    this.hideBorder = document.getElementById(hideBorderId);
    this.textStyle = textStyle;
    this.textPosition = textPosition;
    this.font = document.getElementById(fontId);
    this.fontSize = document.getElementById(fontsizeId);
    this.textColor = textColor;
    this.undoItem = document.getElementById(undoItemId);
    this.previewSubmit = document.getElementById(previewSubmitId);
    this.publish = document.getElementById(publishedId);
    this.positionX = 0;
    this.positionY = 0;
    this.width = 0;
    this.step = 10;
    this.draggedElement = null;
    this.history = []; // Stack to track previous positions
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
    this.font.addEventListener('change', this.handleFontFamily.bind(this));
    this.fontSize.addEventListener('change', this.handleFontSize.bind(this));
    this.undoItem.addEventListener('click', () => this.undoLastMove());

    this.setupRadioButtons();
    this.setupCheckboxes();
    this.setupPreviewSubmit();
    this.setupSaveSubmit();
  }

  // Adjust the background height of the drop area
  adjustBackgroundHeight() {
    this.originalImage.onload = () => {
      const aspectRatio = this.originalImage.height / this.originalImage.width;
      const containerWidth = this.dropArea.offsetWidth;
      const containerHeight = containerWidth * aspectRatio;
      this.dropArea.style.height = `${containerHeight}px`;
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

    // Save the previous position before moving
    this.history.push({
      element: this.draggedElement,
      left: this.draggedElement.style.left || "0px",
      top: this.draggedElement.style.top || "0px",
    });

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
  
  // Font Family Change
  handleFontFamily() {
    if(!this.draggedElement) {
      toastr.error('Please drag a parameter first');
    } else {
      this.draggedElement.style.fontFamily = `${this.font.value}`;
    }
  }

  // Font Size Change
  handleFontSize() {
    if(!this.draggedElement) {
      toastr.error('Please drag a parameter first');
    } else {
      this.draggedElement.style.fontSize = `${this.fontSize.value}`;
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
    const radioButtons1 = document.querySelectorAll(`input[name="${this.textPosition}"]`);
    const radioButtons2 = document.querySelectorAll(`input[name="${this.textColor}"]`);
    radioButtons1.forEach(radio1 => {
      radio1.addEventListener('click', event => {
        if(!this.draggedElement) {
          toastr.error('Please drag a parameter first');
          event.preventDefault();
          return;
        } else {
          const selectedValue = event.target.value;
          this.draggedElement.querySelector('.draggable-content').style.textAlign = selectedValue;
        }
      });
    });
    radioButtons2.forEach(radio2 => {
      radio2.addEventListener('click', event => {
        if(!this.draggedElement) {
          toastr.error('Please drag a parameter first');
          event.preventDefault();
          return;
        } else {
          const selectedValue = event.target.value;
          this.draggedElement.querySelector('.draggable-content').style.color = selectedValue;
        }
      });
    });
  }

  // Setup checkbox change event listener
  setupCheckboxes() {
    const checkboxes = document.querySelectorAll(`input[name="${this.textStyle}"]`);
    checkboxes.forEach(checkbox => {
      checkbox.addEventListener('change', event => {
        if (!this.draggedElement) {
          toastr.error('Please drag a parameter first');
          event.preventDefault();
          return;
          //event.target.checked = false; // reset checkbox state
        }

        const content = this.draggedElement.querySelector('.draggable-content');

        // Apply or remove bold style
        if (event.target.value === 'bold') {
          content.style.fontWeight = event.target.checked ? 'bold' : 'normal';
        }

        // Apply or remove italic style
        if (event.target.value === 'italic') {
          content.style.fontStyle = event.target.checked ? 'italic' : 'normal';
        }
      });
    });
  }


  // Undo last cloned element (remove it)
  undoLastMove() {
    if (this.history.length > 0) {
      const lastMove = this.history.pop();
      const lastElement = lastMove.element;
      const container = document.getElementById('draggableItems'); // Ensure this exists
      const newElement = document.createElement('div'); // Create a new div

      // Set attributes and content
      newElement.className = 'draggable';
      newElement.id = lastElement.id; // Keep the same ID
      newElement.setAttribute('draggable', 'true');
      newElement.innerHTML = lastElement.innerHTML; // Set inner content

      // Append to the container
      container.appendChild(newElement);
      lastMove.element.remove(); // Remove the last cloned element
      const draggables = document.querySelectorAll('.draggable');
      draggables.forEach(draggable => {
        draggable.addEventListener('dragstart', this.handleDragStart.bind(this));
      });
    } else {
      toastr.error('No parameters moves to undo');
    }
  }

  // Setup the preview submit action
  setupPreviewSubmit() {
    this.previewSubmit.addEventListener('click', (event) => {
      event.preventDefault();
      const aspectRatio = this.originalImage.height / this.originalImage.width;
      const containerWidth = $('.modal[data-id="previewModal"] .modal-dialog').css('max-width');
      let cw = parseInt(containerWidth, 10)-48;
      const containerHeight = cw * aspectRatio;
      const originalImage_src = this.originalImage.src;
      const myTextarea = document.getElementById('preview');
      myTextarea.value = this.dropArea.innerHTML;
      var title = this.previewSubmit.getAttribute("data-title"),
          ajaxFormUrl = this.previewSubmit.getAttribute("data-action"),
          data = $('#form-validation').serialize();
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxFormUrl,
        data:data,
        dataType : "json",
        beforeSend:function(){ 
          $('.modal[data-id="previewModal"] .modal-title').html(title);
          $('.modal[data-id="previewModal"] .modal-body').html(modal_ajax_loader);
          $('.modal[data-id="previewModal"]').modal('show');
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
            $('.modal[data-id="previewModal"]').modal('hide');
          } else {
            $('.modal[data-id="previewModal"] .modal-body').html(`<div class="background-image preview-screen" id="preview_container" style="background-image: url(${originalImage_src}); height:${containerHeight}px">${data.html}</div>`);
            $('.modal[data-id="previewModal"]').modal('show');
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    });
  }

  setupSaveSubmit() {
    this.publish.addEventListener('click', (event) => {
      event.preventDefault();
      const myTextarea = document.getElementById('preview');
      myTextarea.value = this.dropArea.innerHTML;
      $('#form-validation').submit();
    });
  }
}