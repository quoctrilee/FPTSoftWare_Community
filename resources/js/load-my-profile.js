document.addEventListener('DOMContentLoaded', function() {
    const button = document.getElementById('my-profile');
    const myprofile = document.getElementById('my-profile-form');

    if (button) {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            myprofile.submit();
        });
    }
});