document.addEventListener('DOMContentLoaded', function () {
    // Delete button click event listener
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const messageId = this.getAttribute('data-id');

            if (confirm('Are you sure you want to delete this message?')) {
                // Send an AJAX request to delete the message
                fetch(`delete.php_help?id=${messageId}`, { method: 'GET' })
                    .then(response => response.text())
                    .then(data => {
                        if (data === 'success') {
                            // Remove the row from the table without reloading the page
                            document.querySelector(`tr[data-id='${messageId}']`).remove();
                        } else {
                            alert('Error deleting message.');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    });
});