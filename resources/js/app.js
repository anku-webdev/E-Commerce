import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {

    const body = document.querySelector('body');
    const navbar = document.querySelector('.navbar');
    const cursor = document.querySelector('.cursor');
    const heroCarousel = document.querySelector('.hero-carousel');
    const productCategory = document.querySelectorAll('#product-category');
    const productWrapperFirst = document.querySelectorAll('.product-wrapper')[0];
    const productCards = productWrapperFirst.querySelectorAll('.product-card');
    const footer = document.querySelector('footer');
    const wrappers = document.querySelectorAll('.product-wrapper');


    // Cursor animation  
    body.addEventListener('mousemove', (e) => {
        gsap.to(cursor, {
            x: e.clientX,
            y: e.clientY,
            duration: 0.2,
            ease: 'power3.out'
        });
    });
    gsap.set(cursor, {
        xPercent: -50,
        yPercent: -50
    });

    //   staring home page animation

    const tl = gsap.timeline();

    tl.from(body, {
        opacity: 0,
        duration: 0.8
    })
        .from(navbar, {
            opacity: 0,
            y: -30,
            duration: 0.6
        })
        .from(heroCarousel, {
            x: '-100%',
            duration: 0.8,
            ease: 'power3.out'
        })
        .from(productCategory, {
            x: '-80',
            opacity: 0,
            stagger: 0.2,
            duration: 0.6
        });

    // first product wrapper
    //    TOP PICKS SCROLL ANIMATION
    function animateProductWrapper(wrapper) {
        const cards = wrapper.querySelectorAll('.product-card');

        gsap.timeline({
            scrollTrigger: {
                trigger: wrapper,
                start: 'top 80%',
                end: 'top 40%',
                // scrub: 1,
                // markers: true
            }
        })
            .from(wrapper, {
                x: '-100%',
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            })
            .from(cards, {
                y: 50,
                opacity: 0,
                stagger: 0.15,
                duration: 0.6,
                ease: 'power3.out'
            });
    }
    animateProductWrapper(wrappers[0]); // Top Picks
    animateProductWrapper(wrappers[1]); // Trending Picks
    animateProductWrapper(wrappers[2]); // Trending Picks
    animateProductWrapper(wrappers[3]); // Trending Picks


    //footer
    gsap.fromTo(footer, {
        opacity: 0,
    }, {
        opacity: 1,
        scrollTrigger: {
            trigger: footer,
            start: 'top 90%',
            end: 'top 86%',
            // scrub: 1,
            markers: true
        }
    });

    //    navbar scroll 
    document.addEventListener('scroll', () => {
        const navOverlay = document.querySelector('.nav-overlay');
        if (window.scrollY > 80) {
            navOverlay.classList.add('scrolled');
            navbar.classList.add('nav-scrolled');
        } else {
            navOverlay.classList.remove('scrolled');
            navbar.classList.remove('nav-scrolled');
        }
    });

});
