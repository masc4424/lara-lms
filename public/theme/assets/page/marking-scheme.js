document.querySelectorAll('.dropdown-item').forEach(item => {
  item.addEventListener('click', function () {
    const cardId = this.getAttribute('data-card');
    
    // Hide all cards
    document.querySelectorAll('.card').forEach(card => {
      card.classList.add('d-none');
    });
    
    // Show the selected card
    const selectedCard = document.getElementById(cardId);
    if (selectedCard) {
      selectedCard.classList.remove('d-none');
    }
  });
});