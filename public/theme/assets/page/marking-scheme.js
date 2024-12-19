document.addEventListener("DOMContentLoaded", function () {
  // Function to show the corresponding card based on the dropdown action
  const handleDropdownAction = (action) => {
    const cardIdMap = {
      exam: "examCard",
      quizzes: "quizCard",
      assignments: "assignmentCard",
      custom: "customCard",
    };

    // Check if the action exists in the cardIdMap
    if (cardIdMap[action]) {
      document.getElementById(cardIdMap[action]).classList.remove("d-none");
    }
  };

  // Attach event listeners to dropdown items
  const dropdownItems = document.querySelectorAll(".dropdown-item");
  dropdownItems.forEach((item) => {
    item.addEventListener("click", function () {
      const action = this.dataset.action;
      handleDropdownAction(action);
    });
  });

  // Function to handle card deletion
  const handleCardDeletion = (button) => {
    const card = button.closest(".card");
    if (card) {
      card.remove();
    }
  };

  // Attach event listeners to delete (X mark) buttons
  const deleteButtons = document.querySelectorAll(".delete-card");
  deleteButtons.forEach((button) => {
    button.addEventListener("click", function () {
      handleCardDeletion(this);
    });
  });
});
