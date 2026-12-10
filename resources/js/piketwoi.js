
document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       JAM DAN TANGGAL
    ======================================== */

    function updateWaktu() {
        const sekarang = new Date();

        const tanggal = document.getElementById('tanggal');
        const jam = document.getElementById('jam');

        if (tanggal) {
            tanggal.textContent = sekarang.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        if (jam) {
            jam.textContent = sekarang.toLocaleTimeString('id-ID');
        }
    }

    updateWaktu();
    setInterval(updateWaktu, 1000);


    /* ========================================
       SPLASH SCREEN
    ======================================== */

    const splash = document.getElementById('splash-screen');

    if (splash) {
        function hideSplash() {
            setTimeout(function () {
                splash.classList.add('hide');

                setTimeout(function () {
                    splash.remove();
                }, 2000);

            }, 4200);
        }

        if (document.readyState === 'complete') {
            hideSplash();
        } else {
            window.addEventListener('load', hideSplash, {
                once: true
            });
        }
    }



/* ========================================
   DEEP 3D CARD
======================================== */

const cards = document.querySelectorAll('.schedule-card');

cards.forEach(function (card) {

    const MAX_ROTATION = 25;

    card.addEventListener('pointermove', function (event) {
        if (event.pointerType !== 'mouse') return;

        const rect = card.getBoundingClientRect();

        const x = (event.clientX - rect.left) / rect.width;
        const y = (event.clientY - rect.top) / rect.height;

        const rotateY = (x - 0.5) * MAX_ROTATION * 2;
        const rotateX = (0.5 - y) * MAX_ROTATION * 2;

        card.style.setProperty('--mouse-x', `${x * 100}%`);
        card.style.setProperty('--mouse-y', `${y * 100}%`);

        card.style.transform = `
            perspective(700px)
            rotateX(${rotateX}deg)
            rotateY(${rotateY}deg)
            translateZ(40px)
            translateY(-18px)
            scale(1.05)
        `;
    });

    card.addEventListener('pointerleave', function () {
        card.style.transform = '';
    });

});


});
