document.querySelectorAll('input[type="file"]').forEach((input) => {
    input.addEventListener('change', () => {
        const label = input.closest('label');
        if (label && input.files.length) {
            label.dataset.file = input.files[0].name;
        }
    });
});
