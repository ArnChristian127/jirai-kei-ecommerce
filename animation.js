anime({
    targets: '.staggering',
    opacity: [0, 1],
    translateY: [150, 0],
    duration: 2000,
    delay: anime.stagger(100)
});
const box = document.querySelectorAll('.shoppe-card').forEach(box => {
    box.addEventListener('mouseenter', () => {
        anime({
            targets: box,
            translateY: -15,
            boxShadow: ["0px, 0px, 0px","0px 0px 10px rgb(63, 63, 63)"],
            duration: 300,
            easing: 'easeInOutExpo'
        });
    });
    box.addEventListener('mouseleave', () => {
        anime({
            targets: box,
            translateY: 0,
            duration: 300,
            boxShadow: ["0px 0px 10px rgb(63, 63, 63)", "0px 0px 0px"],
            easing: 'easeInOutExpo'
        });
    });
});