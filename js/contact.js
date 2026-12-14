"use strict";

// Syv billeder: hover på desktop, tryk på touch og samme valg med tastatur.
const contactHero = document.querySelector("[data-contact-hero]");
if (contactHero) {
  const panels = [...contactHero.querySelectorAll(".contact-hero-panel")];
  const hoverMode = window.matchMedia(
    "(min-width: 1024px) and (hover: hover) and (pointer: fine)",
  );
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let activeIndex = -1;
  let focusIndex = -1;
  let hoverIndex = -1;
  let scrollTimer;

  const select = (index) => {
    activeIndex = index;
    contactHero.classList.toggle("is-expanded", index >= 0);
    panels.forEach((panel, i) => {
      panel.classList.toggle("is-active", i === index);
      if (panel.tagName === "BUTTON") {
        panel.setAttribute("aria-pressed", String(i === index));
      }
    });
    clearTimeout(scrollTimer);
    // Scroll kun selve billedrækken; sidens lodrette position bevares.
    scrollTimer = setTimeout(
      () => {
        const panel = panels[index];
        const left = panel
          ? panel.offsetLeft - (contactHero.clientWidth - panel.offsetWidth) / 2
          : 0;
        contactHero.scrollTo({ left, behavior: "instant" });
      },
      reducedMotion.matches ? 0 : 510,
    );
  };

  panels.forEach((panel, index) => {
    const isLink = panel.tagName === "A";
    let activeOnPointerDown = false;
    if (!isLink) panel.disabled = false;
    // Fokus kan udvide panelet før click. Gem derfor tilstanden ved selve trykket.
    panel.addEventListener("pointerdown", () => {
      activeOnPointerDown = activeIndex === index;
    });
    panel.addEventListener("pointerenter", () => {
      if (!hoverMode.matches) return;
      hoverIndex = index;
      if (focusIndex < 0) select(index);
    });
    panel.addEventListener("focus", () => {
      if (!panel.matches(":focus-visible")) return;
      focusIndex = index;
      select(index);
    });
    panel.addEventListener("click", (event) => {
      if (isLink) {
        if (!hoverMode.matches && event.detail > 0 && !activeOnPointerDown) {
          event.preventDefault();
          select(index);
        }
        return;
      }
      select(
        hoverMode.matches || event.detail === 0 || activeIndex !== index
          ? index
          : -1,
      );
    });
    panel.addEventListener("keydown", (event) => {
      const directions = {
        ArrowRight: index + 1,
        ArrowLeft: index - 1,
        Home: 0,
        End: panels.length - 1,
      };
      if (event.key === "Escape") {
        event.preventDefault();
        focusIndex = hoverIndex = -1;
        select(-1);
      } else if (event.key in directions) {
        event.preventDefault();
        const next = Math.max(
          0,
          Math.min(panels.length - 1, directions[event.key]),
        );
        focusIndex = next;
        panels[next].focus({ preventScroll: true });
        select(next);
      }
    });
  });
  contactHero.addEventListener("pointerleave", () => {
    hoverIndex = -1;
    if (hoverMode.matches && focusIndex < 0) select(-1);
  });
  contactHero.addEventListener("focusout", (event) => {
    if (contactHero.contains(event.relatedTarget)) return;
    focusIndex = -1;
    if (hoverMode.matches) select(hoverIndex);
  });
  hoverMode.addEventListener("change", () => {
    hoverIndex = -1;
    select(activeIndex);
  });
}

const contactForm = document.querySelector("[data-contact-form]");
if (contactForm) {
  const english = document.documentElement.lang === "en";
  const copy = english
    ? {
        name: "Enter your name (up to 100 characters).",
        email: "Enter a valid email address (up to 254 characters).",
        message: "Enter your message (up to 5,000 characters).",
        invalid: "Please check the fields and try again.",
        sending: "Sending…",
        failure:
          "Sending could not be confirmed. Please email contact@korsgaardcopenhagen.dk.",
      }
    : {
        name: "Skriv dit navn (højst 100 tegn).",
        email: "Skriv en gyldig e-mailadresse (højst 254 tegn).",
        message: "Skriv din besked (højst 5.000 tegn).",
        invalid: "Kontrollér felterne, og prøv igen.",
        sending: "Sender…",
        failure:
          "Afsendelsen kunne ikke bekræftes. Skriv til contact@korsgaardcopenhagen.dk.",
      };
  const fields = ["name", "email", "message"];
  const status = contactForm.querySelector(".form-status");
  const submit = contactForm.querySelector('[type="submit"]');
  const submitText = submit.textContent;
  let sending = false;
  contactForm.noValidate = true;

  const showErrors = (errors) => {
    fields.forEach((name) => {
      const input = contactForm.elements.namedItem(name);
      const error = document.getElementById(`contact-${name}-error`);
      error.textContent = errors[name] || "";
      error.hidden = !errors[name];
      if (errors[name]) input.setAttribute("aria-invalid", "true");
      else input.removeAttribute("aria-invalid");
    });
  };
  const announce = (message) => {
    status.hidden = false;
    status.textContent = message;
  };
  contactForm.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (sending) return;
    const errors = {};
    const values = Object.fromEntries(new FormData(contactForm));
    const name = values.name.trim();
    const email = values.email.trim();
    const message = values.message.trim();
    if (!name || [...name].length > 100 || /[\r\n\x00]/.test(name))
      errors.name = copy.name;
    if (
      !email ||
      email.length > 254 ||
      !contactForm.elements.email.validity.valid
    )
      errors.email = copy.email;
    if (!message || [...message].length > 5000 || message.includes("\0"))
      errors.message = copy.message;
    showErrors(errors);
    if (Object.keys(errors).length) {
      announce(copy.invalid);
      contactForm.elements.namedItem(Object.keys(errors)[0]).focus();
      return;
    }
    sending = true;
    submit.disabled = true;
    submit.textContent = copy.sending;
    contactForm.setAttribute("aria-busy", "true");
    announce(copy.sending);
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 30000);
    try {
      const response = await fetch(contactForm.action, {
        method: "POST",
        headers: { Accept: "application/json" },
        body: new URLSearchParams(new FormData(contactForm)),
        signal: controller.signal,
      });
      if (!response.headers.get("content-type")?.includes("application/json"))
        throw new Error("Unexpected response");
      const result = await response.json();
      if (typeof result.message !== "string" || typeof result.ok !== "boolean")
        throw new Error("Invalid response");
      showErrors(result.errors || {});
      announce(result.message);
      if (response.ok && result.ok) contactForm.reset();
      else {
        const firstError = fields.find((name) => result.errors?.[name]);
        if (firstError) contactForm.elements.namedItem(firstError).focus();
        else status.focus();
      }
    } catch {
      // Intet automatisk genforsøg: serveren kan have modtaget beskeden trods netværksfejl.
      announce(copy.failure);
      status.focus();
    } finally {
      clearTimeout(timeout);
      sending = false;
      submit.disabled = false;
      submit.textContent = submitText;
      contactForm.removeAttribute("aria-busy");
    }
  });
}
