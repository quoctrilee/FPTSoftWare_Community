document.addEventListener('DOMContentLoaded', () => {
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

    // Toggle dropdown menu
    document.body.addEventListener('click', (e) => {
        const menuButton = e.target.closest('.post-menu-btn');
        const anyMenu = e.target.closest('.post-menu');

        // If clicked on a menu button
        if (menuButton) {
            const postId = menuButton.getAttribute('data-post-id');
            const menu = document.querySelector(`.post-menu[data-post-id="${postId}"]`);
            hideAllMenus(postId);
            if (menu) menu.classList.toggle('hidden');
            return;
        }

        // If click inside any menu, do nothing here (let handlers below run)
        if (anyMenu) return;

        // Clicked outside → hide all menus
        hideAllMenus();
    });

    function hideAllMenus(exceptPostId = null) {
        document.querySelectorAll('.post-menu').forEach(menu => {
            if (exceptPostId && menu.getAttribute('data-post-id') === String(exceptPostId)) return;
            if (!menu.classList.contains('hidden')) menu.classList.add('hidden');
        });
    }

    // Edit: open modal with current content
    const editModal = document.getElementById('post-edit-modal');
    const editForm = document.getElementById('post-edit-form');
    const editTextarea = document.getElementById('post-edit-content');
    const editCancelBtn = document.getElementById('post-edit-cancel');
    let editingPostId = null;

    document.body.addEventListener('click', (e) => {
        const editBtn = e.target.closest('.post-edit-btn');
        if (!editBtn) return;
        e.preventDefault();

        editingPostId = editBtn.getAttribute('data-post-id');
        const content = editBtn.getAttribute('data-post-content') || '';
        if (editTextarea) editTextarea.value = content;
        if (editForm) editForm.setAttribute('action', `/post/${editingPostId}/update`);
        if (editModal) editModal.classList.remove('hidden');
        hideAllMenus();
    });

    // Close modal
    if (editCancelBtn) {
        editCancelBtn.addEventListener('click', () => {
            if (editModal) editModal.classList.add('hidden');
            editingPostId = null;
        });
    }
    if (editModal) {
        editModal.addEventListener('click', (e) => {
            if (e.target === editModal) {
                editModal.classList.add('hidden');
                editingPostId = null;
            }
        });
    }

    // Submit edit via AJAX; fallback to normal if fetch fails
    if (editForm) {
        editForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!editingPostId) return;
            const action = editForm.getAttribute('action');
            const formData = new FormData(editForm);

            try {
                const response = await fetch(action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData,
                });

                if (!response.ok) throw new Error('Update failed');
                const data = await response.json();
                if (data && data.success) {
                    // Update content text in UI
                    const postItem = document.querySelector(`.post-item[data-post-id="${editingPostId}"]`);
                    if (postItem) {
                        const contentP = postItem.querySelector('p.mt-3');
                        if (contentP) contentP.textContent = formData.get('content');
                        // Update data attribute for future edits
                        const editBtn = postItem.querySelector('.post-edit-btn');
                        if (editBtn) editBtn.setAttribute('data-post-content', String(formData.get('content')));
                    }
                    editModal.classList.add('hidden');
                    editingPostId = null;
                }
            } catch (err) {
                // Fallback: normal submit
                editForm.submit();
            }
        });
    }

    // Delete confirm
    document.body.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.matches('form[action*="/post/"]') && form.querySelector('.post-delete-btn')) {
            const ok = confirm('Bạn có chắc muốn xóa bài viết?');
            if (!ok) {
                e.preventDefault();
            }
        }
    });
});


