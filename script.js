document.addEventListener('DOMContentLoaded', function() {
    const resourceForm = document.getElementById('resourceForm');
    
    if (resourceForm) {
        resourceForm.addEventListener('submit', function(event) {
            let isValid = true;
            const title = document.getElementById('title').value.trim();
            const author = document.getElementById('author').value.trim();
            const price = document.getElementById('price').value;

            if (title === '' || author === '') {
                alert('Please fill in all fields.');
                isValid = false;
            } else if (isNaN(price) || price <= 0) {
                alert('Please enter a valid positive price.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }
});

function showModal(title, author, category, price) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalAuthor').innerText = author;
    document.getElementById('modalCategory').innerText = category;
    document.getElementById('modalPrice').innerText = price;
    document.getElementById('resourceModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('resourceModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('resourceModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
