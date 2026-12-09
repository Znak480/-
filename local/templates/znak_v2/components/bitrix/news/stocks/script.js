document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.swiper-wrapper').forEach((wrapper) => {
        if (wrapper.children.length > 0) return;

        const section = wrapper.closest('.section');
        if (section) section.style.display = 'none';
    });
});