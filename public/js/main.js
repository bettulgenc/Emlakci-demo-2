document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('siteHeader');
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');

    /* Kaydırınca navbar gölgesi */
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 10);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Mobil menü */
    const closeMenu = () => {
        menu.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('open');
        toggle.classList.toggle('open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    menu.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
    document.addEventListener('click', e => { if (!header.contains(e.target)) closeMenu(); });

    /* Scroll ile beliren öğeler */
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => observer.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('visible'));
    }

    /* SSS kilit açma */
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const item = button.closest('.faq-item');
            const isOpen = item.classList.toggle('open');
            button.setAttribute('aria-expanded', String(isOpen));
        });
    });

    /* Fareyi takip eden anahtar */
    const key = document.getElementById('keyCursor');
    if (key && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        let x = 0, y = 0, targetX = 0, targetY = 0;

        document.addEventListener('mousemove', e => {
            targetX = e.clientX + 14;
            targetY = e.clientY + 14;
            key.classList.add('active');
        });

        document.addEventListener('mouseleave', () => key.classList.remove('active'));

        const follow = () => {
            x += (targetX - x) * 0.2;
            y += (targetY - y) * 0.2;
            key.style.transform = `translate(${x}px, ${y}px)`;
            requestAnimationFrame(follow);
        };
        follow();
    }


        /* Form mesajına kaydır */
    const alertBox = document.querySelector('.alert');
    if (alertBox) {
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});