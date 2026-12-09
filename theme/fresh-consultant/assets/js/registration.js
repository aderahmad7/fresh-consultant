"use strict";

document.addEventListener("DOMContentLoaded", () => {
  document.addEventListener("submit", (event) => {
    const submissionForm = event.target.closest("[data-registration-submit-once]");
    if (!submissionForm || event.defaultPrevented) return;
    if (submissionForm.dataset.submitting === "1") {
      event.preventDefault();
      return;
    }
    submissionForm.dataset.submitting = "1";
    submissionForm.querySelectorAll('button[type="submit"]').forEach((button) => {
      button.disabled = true;
    });
  });

  window.addEventListener("pageshow", () => {
    document.querySelectorAll("[data-registration-submit-once]").forEach((submissionForm) => {
      delete submissionForm.dataset.submitting;
      submissionForm.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.disabled = false;
      });
    });
  });

  document.querySelectorAll("[data-registration-dismiss]").forEach((button) => {
    button.hidden = false;
  });

  // Satu handler dipakai oleh notifikasi enrollment dan pengajuan.
  document.addEventListener("click", (event) => {
    const button = event.target.closest("[data-registration-dismiss]");
    if (!button) return;

    const notice = button.closest("[data-registration-notice]");
    if (!notice) return;

    notice.hidden = true;
    const form = notice.parentElement.querySelector("form");
    if (!form) return;

    const activePanel = form.querySelector(
      "[data-registration-panel]:not([hidden])",
    );

    const target =
      (activePanel || form).querySelector(
        'input:not([type="hidden"]), textarea, select',
      ) || activePanel?.querySelector("legend");

    if (target) target.focus();
  });

  const form = document.querySelector("[data-registration-form]");
  if (!form) return;

  const panels = Array.from(form.querySelectorAll("[data-registration-panel]"));
  const steps = Array.from(
    document.querySelectorAll(
      "[data-registration-steps] .registration-page__step",
    ),
  );
  const progress = document.querySelector("[data-registration-steps]");
  const stepSummary = document.querySelector(
    "[data-registration-step-summary]",
  );
  const firstActions = form.querySelector("[data-registration-actions]");
  const fallbackSubmit = form.querySelector(
    "[data-registration-fallback-submit]",
  );
  if (
    panels.length !== 3 ||
    steps.length !== 3 ||
    !progress ||
    !stepSummary ||
    !firstActions ||
    !fallbackSubmit
  )
    return;

  const labels = ["Kebutuhan Pelatihan", "Informasi Kontak", "Konfirmasi"];
  let activeStep = 0;

  const fieldValue = (name) => {
    const field = form.elements.namedItem(name);
    return field ? field.value.trim() : "";
  };

  const updateSummary = () => {
    form.querySelectorAll("[data-registration-summary]").forEach((output) => {
      output.textContent =
        fieldValue(output.dataset.registrationSummary) || "Tidak diisi";
    });
  };

  const showStep = (index, direction = "forward", moveFocus = true) => {
    activeStep = index;
    panels.forEach((panel, panelIndex) => {
      panel.hidden = panelIndex !== index;
      panel.classList.remove("is-entering-forward", "is-entering-backward");
    });

    const panel = panels[index];
    panel.classList.add(
      direction === "backward" ? "is-entering-backward" : "is-entering-forward",
    );
    steps.forEach((step, stepIndex) => {
      step.classList.toggle("is-current", stepIndex === index);
      step.classList.toggle("is-complete", stepIndex < index);
      if (stepIndex === index) {
        step.setAttribute("aria-current", "step");
      } else {
        step.removeAttribute("aria-current");
      }
    });
    stepSummary.firstChild.nodeValue = `Langkah ${index + 1} dari 3 `;
    stepSummary.querySelector("span").textContent = labels[index];
    if (index === 2) updateSummary();

    if (moveFocus) {
      const legend = panel.querySelector("legend");
      legend.tabIndex = -1;
      legend.focus();
    }
  };

  const firstInvalidField = (panel) =>
    Array.from(panel.querySelectorAll("input, textarea, select")).find(
      (field) => !field.checkValidity(),
    );

  const advance = () => {
    if (activeStep >= 2) return;
    const invalid = firstInvalidField(panels[activeStep]);
    if (invalid) {
      invalid.reportValidity();
      return;
    }
    showStep(activeStep + 1);
  };

  // Native validation tetap bekerja tanpa JavaScript; enhancement mengelola field tersembunyi.
  form.noValidate = true;
  form.classList.add("is-enhanced");
  form.closest(".registration-page__content").classList.add("is-enhanced");
  progress.hidden = false;
  stepSummary.hidden = false;
  firstActions.hidden = false;
  fallbackSubmit.hidden = true;
  form
    .querySelectorAll("[data-registration-back], [data-registration-next]")
    .forEach((button) => {
      button.hidden = false;
    });
  showStep(0, "forward", false);

  form.addEventListener("click", (event) => {
    if (event.target.closest("[data-registration-next]")) {
      advance();
    } else if (event.target.closest("[data-registration-back]")) {
      showStep(Math.max(0, activeStep - 1), "backward");
    }
  });

  form.addEventListener("keydown", (event) => {
    if (
      event.key !== "Enter" ||
      activeStep === 2 ||
      event.target.tagName === "TEXTAREA"
    )
      return;
    if (!event.target.matches("input")) return;
    event.preventDefault();
    advance();
  });

  form.addEventListener("submit", (event) => {
    if (activeStep < 2) {
      event.preventDefault();
      advance();
      return;
    }

    for (let index = 0; index < 2; index += 1) {
      const invalid = firstInvalidField(panels[index]);
      if (invalid) {
        event.preventDefault();
        showStep(index, "backward");
        invalid.reportValidity();
        return;
      }
    }
  });
});
