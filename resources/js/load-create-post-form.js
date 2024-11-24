document.addEventListener('DOMContentLoaded', function() {
    const button = document.getElementById('create-post');
    const modal = document.getElementById('postModal');
    const postContent = document.getElementById('postContent');
    const submitPostButton = document.getElementById('submitPostButton');
    const clickContentInput = document.getElementById('click-content-input');
    const clickProfileInput = document.getElementById('profile-input');

    function openModal() {  
        modal.classList.remove('hidden');
        submitPostButton.disabled = postContent.value.trim() === '';
    
        postContent.addEventListener('input', function() {
            submitPostButton.disabled = postContent.value.trim() === '';
        });
    
        if (clickContentInput) {
            clickContentInput.addEventListener('keypress', function(event) {
                event.preventDefault();  
            });
        }
        if (submitPostButton) {
            submitPostButton.addEventListener('keypress', function(event) {
                event.preventDefault();  
            });
        }
        if (clickProfileInput) {
            clickProfileInput.addEventListener('keypress', function(event) {
                event.preventDefault();  
            });
        }
    }

    function closeModal(event) {
        if (event) {
            // Check if the click is outside the modal content
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        } else {
            modal.classList.add('hidden');
        }
    }

    function autoResizeTextarea() {
        const pageHeight = window.innerHeight;
        postContent.style.height = 'auto';
        postContent.style.height = `${postContent.scrollHeight}px`;
        postContent.style.maxHeight = `${(1/2) * pageHeight}px`;
        postContent.style.overflowY = 'auto';
    }

    // Attach functions to the global scope so they can be called from the HTML
    window.openModal = openModal;
    window.closeModal = closeModal;
    window.autoResizeTextarea = autoResizeTextarea;

    postContent.addEventListener('input', autoResizeTextarea);
});