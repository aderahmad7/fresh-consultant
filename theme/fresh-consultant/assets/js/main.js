"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.querySelector(".site-navigation__toggle");
    const navigation = document.getElementById("site-primary-navigation");
    if (!toggle || !navigation) return;
    const container = toggle.closest(".site-header__container");
    if (!container) return;

    const mobile = window.matchMedia("(max-width: 800px)");
    const closeMenu = (returnFocus = false) => {
        navigation.classList.remove("is-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Buka navigasi");
        if (returnFocus) toggle.focus();
    };

    container.classList.add("is-enhanced");
    toggle.addEventListener("click", () => {
        const open = toggle.getAttribute("aria-expanded") !== "true";
        navigation.classList.toggle("is-open", open);
        toggle.setAttribute("aria-expanded", String(open));
        toggle.setAttribute("aria-label", open ? "Tutup navigasi" : "Buka navigasi");
    });
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && navigation.classList.contains("is-open")) {
            closeMenu(true);
        }
    });
    mobile.addEventListener("change", () => closeMenu());
});

