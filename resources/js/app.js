import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate, inView, hover } from 'motion';

gsap.registerPlugin(ScrollTrigger);

const lenis = new Lenis({
    duration: 1.1,
    smoothWheel: true,
    anchors: true,
});

lenis.on('scroll', ScrollTrigger.update);

gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
});

gsap.ticker.lagSmoothing(0);

// Hormati pengaturan reduced motion
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {

    // Judul muncul perkata
    document.querySelectorAll('[data-word-reveal]').forEach((heading) => {
        const words = heading.textContent.trim().split(/\s+/);

        heading.innerHTML = words.map(word => `
            <span class="inline-block overflow-hidden align-bottom">
                <span class="word inline-block">${word}</span>
            </span>
        `).join(' ');

        gsap.fromTo(
            heading.querySelectorAll('.word'),
            {
                yPercent: 110,
                opacity: 0,
                rotateX: -25
            },
            {
                yPercent: 0,
                opacity: 1,
                rotateX: 0,
                duration: 0.8,
                stagger: 0.09,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 85%',
                    once: true
                }
            }
        );
    });

    // Animasi masuk kartu
    inView('[data-schedule-card]', (element) => {
        const cards = [...document.querySelectorAll('[data-schedule-card]')];
        const index = cards.indexOf(element);

        animate(
            element,
            {
                opacity: 1,
                y: 0,
                scale: 1
            },
            {
                duration: 0.65,
                delay: index * 0.08,
                ease: [0.22, 1, 0.36, 1]
            }
        );
    });

    // Efek hover kartu
    hover('[data-schedule-card]', (element) => {
        animate(
            element,
            { y: -7, scale: 1.015 },
            { type: 'spring', stiffness: 300, damping: 22 }
        );

        return () => {
            animate(
                element,
                { y: 0, scale: 1 },
                { type: 'spring', stiffness: 300, damping: 22 }
            );
        };
    });
}

requestAnimationFrame(() => ScrollTrigger.refresh());
