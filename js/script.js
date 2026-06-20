// Search functionality for hospitals by city
function filterByCity() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const filter = document.querySelectorAll('.hospital-card');

    filter.forEach(card => {
        const city = card.getAttribute('data-city');
        card.style.display = city.includes(input) ? 'block' : 'none';
    })
}

document.getElementById('contactForm').addEventListener('submit', (event) => {
    event.preventDefault();

    const formData = new FormData(event.target);

    fetch('includes/contactProcess.php', {
        method: 'POST',
        body: formData
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success message
                document.getElementById('successMessage').classList.remove('hidden');
                document.getElementById('errorMessage').classList.add('hidden');
                document.getElementById('contactForm').reset(); // Clear the form
            }
            else if (data.error) {
                // Show error message
                document.getElementById('errorMessage').classList.remove('hidden');
                document.getElementById('successMessage').classList.add('hidden');
                document.getElementById('errorText').textContent = data.error;
                
            }
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
            document.getElementById('errorMessage').classList.remove('hidden');
            document.getElementById('successMessage').classList.add('hidden');
            document.getElementById('errorText').textContent = 'An error occurred while processing your request.';
        });
})