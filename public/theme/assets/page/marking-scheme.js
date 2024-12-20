document.addEventListener("DOMContentLoaded", function () {
  const cardTemplateMap = {
    exam: `
      <div class="card mb-3" id="examCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Exams</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Exam Type <span class="text-danger">*</span></label>
                <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                  <option value="">Select</option>
                </select>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    quizzes: `
      <div class="card mb-3" id="quizCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Quizzes</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    assignments: `
      <div class="card mb-3" id="assignmentCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Assignments</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the cumulative score of assignments secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
    custom: `
      <div class="card mb-3" id="customCard">
        <div class="card-body">
          <div class="align-items-center d-flex justify-content-between">
            <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Custom</button>
            <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter delete-card"></i>
          </div>
          <div class="d-flex text-muted">
            <i class="ti ti-info-circle mx-1"></i>
            <p>The provided weightage will be calculated on the score secured by the student.</p>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter a title" value="">
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
                <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
              </div>
            </div>
          </div>
        </div>
      </div>`,
  };

  const handleDropdownAction = (action) => {
    const cardContainer = document.querySelector("#cardContainer");
    const cardIdMap = {
      exam: "examCard",
      quizzes: "quizCard",
      assignments: "assignmentCard",
    };

    const cardId = cardIdMap[action];
    const existingCard = document.getElementById(cardId);

    if (!existingCard) {
      // Only append if the card does not already exist
      cardContainer.insertAdjacentHTML("beforeend", cardTemplateMap[action]);
      attachDeleteEventListeners();
    } else {
      // Dynamically change the error message based on the selected card type
      const cardName = action.charAt(0).toUpperCase() + action.slice(1); // Capitalizes the first letter of the action
      toastr.error(`${cardName} card already exists.`);
    }
  };

  const attachDeleteEventListeners = () => {
    const deleteButtons = document.querySelectorAll(".delete-card");
    deleteButtons.forEach((button) => {
      button.addEventListener("click", function () {
        const card = this.closest(".card");
        if (card) {
          card.remove();
        }
      });
    });
  };

  const dropdownItems = document.querySelectorAll(".dropdown-item");
  dropdownItems.forEach((item) => {
    item.addEventListener("click", function () {
      const action = this.dataset.action;
      handleDropdownAction(action);
    });
  });

  attachDeleteEventListeners();
});
