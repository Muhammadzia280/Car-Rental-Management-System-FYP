document.getElementById('contact-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the default form submission

    // Gather form data
    const formData = new FormData(this);

    // Convert FormData to a URL-encoded query string
    const queryString = new URLSearchParams(formData).toString();

    // Send data using fetch API
    fetch('php/submit_form.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: queryString,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        return response.json(); // Parse the JSON response
    })
    .then(data => {
        if (data.success) {
            alert('Booking successfully submitted!');
            $('#exampleModal').modal('hide'); // Hide the modal after successful submission
            document.getElementById('contact-form').reset(); // Optional: Reset the form
        } else {
            alert('Error: ' + data.message); // Display error message from server
        }
    })
    .catch(error => {
        console.error('Error:', error); // Log errors in the console
        alert('There was an error submitting the form.'); // Display a user-friendly error message
    });
});
