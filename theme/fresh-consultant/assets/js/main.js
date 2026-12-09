"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector(".site-header");
    if (!header) return;

    const toggle = header.querySelector(".site-navigation__toggle");
    const navigation = document.getElementById("site-primary-navigation");
    const container = header.querySelector(".site-header__container");
    const showHeader = () => header.classList.remove("is-hidden");

    if (toggle && navigation && container) {
        const mobile = window.matchMedia("(max-width: 800px)");
        const closeMenu = (returnFocus = false) => {
            navigation.classList.remove("is-open");
            header.classList.remove("is-menu-open");
            toggle.setAttribute("aria-expanded", "false");
            toggle.setAttribute("aria-label", "Buka navigasi");
            if (returnFocus) toggle.focus();
        };

        container.classList.add("is-enhanced");
        toggle.addEventListener("click", () => {
            const open = toggle.getAttribute("aria-expanded") !== "true";
            navigation.classList.toggle("is-open", open);
            header.classList.toggle("is-menu-open", open);
            toggle.setAttribute("aria-expanded", String(open));
            toggle.setAttribute("aria-label", open ? "Tutup navigasi" : "Buka navigasi");
            showHeader();
        });
        navigation.addEventListener("click", (event) => {
            if (mobile.matches && event.target.closest("a")) closeMenu();
        });
        navigation.addEventListener("pointerenter", () => {
            header.classList.add("is-menu-interacting");
            showHeader();
        });
        navigation.addEventListener("pointerleave", () => {
            header.classList.remove("is-menu-interacting");
        });
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && navigation.classList.contains("is-open")) {
                closeMenu(true);
            }
        });
        mobile.addEventListener("change", () => closeMenu());
    }

    let lastPosition = Math.max(0, window.scrollY);
    let idleTimer;
    const threshold = 6;
    const isInteracting = () =>
        header.classList.contains("is-menu-open") ||
        header.classList.contains("is-menu-interacting") ||
        header.matches(":focus-within");

    // Satu listener pasif dan satu timer melayani seluruh halaman.
    const onScroll = () => {
        const position = Math.max(0, window.scrollY);
        window.clearTimeout(idleTimer);

        if (position <= 12) {
            showHeader();
            lastPosition = position;
        } else {
            const movement = position - lastPosition;
            if (Math.abs(movement) >= threshold) {
                if (movement < 0 || isInteracting()) {
                    showHeader();
                } else {
                    header.classList.add("is-hidden");
                }
                lastPosition = position;
            }
        }

        idleTimer = window.setTimeout(showHeader, 300);
    };

    header.classList.add("is-scroll-enhanced");
    header.addEventListener("focusin", showHeader);
    header.addEventListener("pointerenter", showHeader);
    window.addEventListener("scroll", onScroll, { passive: true });
});

