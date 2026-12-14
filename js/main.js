"use strict";

// HTML-indholdet fungerer også uden JavaScript. Klassen aktiverer forbedringerne.
document.body.classList.add("js-ready");

const englishPage = document.documentElement.lang === "en";

// Native details og almindelige links virker også uden JavaScript.
const languageSwitches = [...document.querySelectorAll(".language-switch")];
languageSwitches.forEach((switcher) => {
  switcher.addEventListener("toggle", () => {
    if (switcher.open) {
      languageSwitches.forEach((other) => {
        if (other !== switcher) other.open = false;
      });
    }
  });
});
document.addEventListener("click", (event) => {
  languageSwitches.forEach((switcher) => {
    if (!switcher.contains(event.target)) switcher.open = false;
  });
});
// Luk sprogvalget først; et efterfølgende Escape kan lukke mobilmenuen.
document.addEventListener(
  "keydown",
  (event) => {
    if (event.key !== "Escape") return;
    const openSwitcher = languageSwitches.find((switcher) => switcher.open);
    if (!openSwitcher) return;
    event.preventDefault();
    event.stopPropagation();
    openSwitcher.open = false;
    openSwitcher.querySelector("summary").focus();
  },
  true,
);

const header = document.querySelector(".site-header");
const hero = document.querySelector(".hero, [data-header-hero]");
const desktopQuery = window.matchMedia("(min-width: 1024px)");

if (hero && header) {
  let heroObserver;
  const observeHero = () => {
    heroObserver?.disconnect();
    // Skift når heroens bund når navigationens underkant.
    heroObserver = new IntersectionObserver(
      ([entry]) => {
        header.classList.toggle("site-header--hero", entry.isIntersecting);
      },
      { rootMargin: `-${header.offsetHeight}px 0px 0px 0px` },
    );
    heroObserver.observe(hero);
  };
  observeHero();
  desktopQuery.addEventListener("change", observeHero);
}

// Native dialog sørger for, at baggrunden ikke kan fokuseres under menuen.
const menu = document.querySelector("#mobilmenu");
const menuToggle = document.querySelector(".menu-toggle");
const menuClose = document.querySelector(".menu-close");
let savedScrollY = 0;

if (menu && menuToggle && menuClose) {
  menuToggle.hidden = false;
  const closeMenu = () => {
    if (menu.open) menu.close();
  };
  menuToggle.addEventListener("click", () => {
    savedScrollY = window.scrollY;
    document.body.style.top = `-${savedScrollY}px`;
    document.body.classList.add("menu-is-open");
    menu.showModal();
    menuToggle.setAttribute("aria-expanded", "true");
    menuClose.focus();
  });
  menuClose.addEventListener("click", closeMenu);
  menu.addEventListener("click", (event) => {
    if (event.target.closest("a")) closeMenu();
  });
  // Escape udløser dialogens indbyggede lukning og samme oprydning.
  menu.addEventListener("close", () => {
    document.body.classList.remove("menu-is-open");
    document.body.style.top = "";
    menuToggle.setAttribute("aria-expanded", "false");
    if (!desktopQuery.matches) menuToggle.focus({ preventScroll: true });
    // Vent til browseren har gendannet dokumentflowet efter den faste body.
    requestAnimationFrame(() => window.scrollTo(0, savedScrollY));
  });
  desktopQuery.addEventListener("change", (event) => {
    if (event.matches) closeMenu();
  });
}

// Samme fire projekter bruges i billedaccordion og mobilcarousel.
document.querySelectorAll("[data-project-showcase]").forEach((showcase) => {
  const viewport = showcase.querySelector(".showcase-window");
  const track = showcase.querySelector(".showcase-track");
  const panels = [...showcase.querySelectorAll(".showcase-panel")];
  const choices = showcase.querySelector(".showcase-choices");
  const buttons = [...choices.querySelectorAll("button")];
  const accordionQuery = window.matchMedia(
    "(min-width: 1024px) and (hover: hover) and (pointer: fine)",
  );
  let activeIndex = 0;
  let positionFrame;

  const updatePosition = () => {
    if (accordionQuery.matches) {
      // 900 + 3 × 132 px og tre mellemrum på 8 px ved 1320 px bredde.
      const expandedWidth = (viewport.clientWidth - 24) * (900 / 1296);
      showcase.style.setProperty(
        "--showcase-expanded-width",
        `${expandedWidth}px`,
      );
      viewport.style.removeProperty("height");
      track.style.removeProperty("transform");
    } else {
      const activePanel = panels[activeIndex];
      viewport.style.height = `${activePanel.offsetHeight}px`;
      track.style.transform = `translateY(-${activePanel.offsetTop}px)`;
    }
  };

  const schedulePosition = () => {
    cancelAnimationFrame(positionFrame);
    positionFrame = requestAnimationFrame(updatePosition);
  };

  const selectProject = (index) => {
    activeIndex = index;
    panels.forEach((panel, position) => {
      const active = position === index;
      panel.classList.toggle("is-active", active);
      panel.inert = !accordionQuery.matches && !active;
      if (accordionQuery.matches) panel.removeAttribute("aria-hidden");
      else panel.setAttribute("aria-hidden", String(!active));
      buttons[position].setAttribute("aria-pressed", String(active));
    });
    updatePosition();
  };

  panels.forEach((panel, index) => {
    panel.addEventListener("pointerenter", (event) => {
      if (!accordionQuery.matches || event.pointerType === "touch") return;
      // Musen skal ikke folde et link sammen, mens det har tastaturfokus.
      if (
        showcase.contains(document.activeElement) &&
        document.activeElement.matches(":focus-visible")
      )
        return;
      selectProject(index);
    });
    panel.addEventListener("focusin", () => {
      if (accordionQuery.matches) selectProject(index);
    });
  });

  buttons.forEach((button, index) => {
    button.addEventListener("click", () => selectProject(index));
    button.addEventListener("keydown", (event) => {
      let next = index;
      if (event.key === "ArrowDown")
        next = Math.min(index + 1, panels.length - 1);
      else if (event.key === "ArrowUp") next = Math.max(index - 1, 0);
      else if (event.key === "Home") next = 0;
      else if (event.key === "End") next = panels.length - 1;
      else return;
      event.preventDefault();
      selectProject(next);
      buttons[next].focus();
    });
  });

  const updateMode = () => {
    const accordion = accordionQuery.matches;
    const choiceHadFocus = choices.contains(document.activeElement);
    showcase.classList.toggle("is-accordion", accordion);
    choices.hidden = accordion;
    panels.forEach((panel) => {
      panel
        .querySelector(".showcase-type")
        .classList.toggle("visually-hidden", accordion);
    });
    selectProject(activeIndex);
    if (accordion && choiceHadFocus) {
      panels[activeIndex].querySelector("a").focus({ preventScroll: true });
    }
  };

  showcase.classList.add("is-ready");
  accordionQuery.addEventListener("change", updateMode);
  const sizeObserver = new ResizeObserver(schedulePosition);
  sizeObserver.observe(viewport);
  panels.forEach((panel) => sizeObserver.observe(panel));
  updateMode();
  document.fonts.ready.then(schedulePosition);
});
