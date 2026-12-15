
// ======================================
// PEKEN MOJO - INTRO MOTION GRAPHIC
// ======================================

(() => {

    function startIntro() {

        const intro = document.getElementById('peken-intro');

        if (!intro) return;

        const percentage = document.getElementById('intro-percentage');
        const circle = intro.querySelector('.intro-progress-circle');
        const status = document.getElementById('intro-status');


        document.body.style.overflow = 'hidden';

        let finished = false;
        let animationFrame;

        function closeIntro() {

            if (finished) return;
            finished = true;

            cancelAnimationFrame(animationFrame);

            intro.classList.add('exiting');

           setTimeout(() => {

    intro.classList.add('intro-finished');
    document.body.style.overflow = '';

    // Beri tahu bahwa intro sudah selesai
    document.dispatchEvent(
        new Event('introFinished')
    );

}, 1200);
        }

        // Pengaman: intro tidak boleh stuck
        const safetyTimer = setTimeout(closeIntro, 7500);

        const duration = 4000;
        const startTime = performance.now();

        const messages = [
            [0, 'Preparing Your Experience'],
            [25, 'Discovering Local Products'],
            [50, 'Exploring Mojokerto'],
            [75, 'Almost Ready...'],
            [100, 'Welcome to Peken Mojo!']
        ];

        function updateProgress(now) {

            if (finished) return;

            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);

            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.floor(eased * 100);

            if (percentage) {
                percentage.textContent = value + '%';
            }

            if (circle) {
                circle.style.setProperty(
                    '--progress',
                    (value * 3.6) + 'deg'
                );
            }

            const currentMessage = [...messages]
                .reverse()
                .find(item => value >= item[0]);

            if (status && currentMessage) {
                status.textContent = currentMessage[1];
            }

            if (progress < 1) {

                animationFrame = requestAnimationFrame(updateProgress);

            } else {

                if (percentage) percentage.textContent = '100%';

                clearTimeout(safetyTimer);

                setTimeout(closeIntro, 400);
            }
        }

        animationFrame = requestAnimationFrame(updateProgress);
    }

    // Jalankan setelah HTML tersedia
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startIntro);
    } else {
        startIntro();
    }

})();
