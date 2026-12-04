/**
 *  FOR SHOWING TOASTR MESSAGES
 */
function showToastr(type, message) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        timeOut: 3000,
    };

    let icon = (type === 'added')
        ? '<i class="fa-check fa-solid"></i>'
        : '<i class="fa-close fa-solid"></i>';

    toastr.success(`${icon} ${message}`, '', { allowHtml: true });
}


/**
 *  FOR NEWSLETTER SUBSCRIBER 
 */
document.getElementById('subscribe-button').addEventListener('click', function() {
    var email = document.getElementById('subscribe-input').value;             
    if (email) {
            fetch(newsletterSubscribe, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'error') {
                    toastr.error(data.message);
                    return;
                }
                toastr.success(data.message);
                document.getElementById('subscribe-input').value = '';
            })
            .catch((error) => {
                console.error('Error:', error);
            });
    } else {
        toastr.error('Please enter a valid email address.');
    }
});