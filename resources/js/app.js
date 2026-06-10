import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('.scroll-reveal');

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    revealItems.forEach((item) => observer.observe(item));

    const progressBar = document.getElementById('progress-bar');

    if (progressBar) {
        window.addEventListener('scroll', () => {
            const scrollTop = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = height > 0 ? (scrollTop / height) * 100 : 0;

            progressBar.style.width = `${progress}%`;
        });
    }
});
