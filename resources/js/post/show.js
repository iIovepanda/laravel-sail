
document.querySelectorAll('.delete-post').forEach(form => {
    form.addEventListener('submit',e => {
        if (!confirm('本当に削除しますか？')) {
            e.preventDefault();
        }
    })
});
