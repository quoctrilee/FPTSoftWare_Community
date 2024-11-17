import moment from 'moment';

document.addEventListener('DOMContentLoaded', function () {
    const commentForm = document.getElementById('comment-form');
    const commentsContainer = document.getElementById('comments-container');

    commentForm.addEventListener('submit', function (e) {
        e.preventDefault();
        console.log('Form submitted!');

        const formData = new FormData(commentForm);
        const postId = formData.get('post_id');
        const content = formData.get('content');

        fetch('/comment', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': formData.get('_token'),
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(response => response.json())
        .then(comment => {
            const commentHtml = `
                <div class="flex items-start space-x-3 mb-4">
                    <img src="/storage/${comment.user.profile_picture}" alt="User" class="w-9 h-9 rounded-full">
                    <div>
                        <div class="bg-gray-100 p-3 rounded-lg shadow">
                            <div class="font-semibold">${comment.user.name}</div>
                            <div class="text-gray-500 text-sm">${moment(comment.createdAt).fromNow()}</div>
                            <p class="mt-2">${comment.content}</p>
                        </div>
                    </div>
                </div>
            `;
            commentsContainer.insertAdjacentHTML('beforeend', commentHtml);
            commentForm.reset();
        })
        .catch(error => console.error('Error:', error));
    });
});
