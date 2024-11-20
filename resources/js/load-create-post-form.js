document.addEventListener('DOMContentLoaded', function() {
    const button = document.getElementById('create-post');
    const modal = document.getElementById('postModal');
    const postContent = document.getElementById('postContent');
    const submitPostButton = document.getElementById('submitPostButton');
    const clickContentInput = document.getElementById('click-content-input');

    
    if (button) {
        console.log('Button element found');
        
        button.addEventListener('click', function(event) {
            event.preventDefault();
            console.log('Button clicked');
            openModal();
        });
    } else {
        console.log('Button element not found');
    }

    function openModal() {
        modal.classList.remove('hidden');
        clickContentInput.addEventListener('keypress', function(event) {
            event.preventDefault();
            
        });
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
        // Enable or disable the submit button based on content
        submitPostButton.disabled = postContent.value.trim() === '';
        postContent.style.maxHeight = `${(1/2) * pageHeight}px`;
        postContent.style.overflowY = 'auto';
    }

    // Attach functions to the global scope so they can be called from the HTML
    window.openModal = openModal;
    window.closeModal = closeModal;
    window.autoResizeTextarea = autoResizeTextarea;

    postContent.addEventListener('input', autoResizeTextarea);
});