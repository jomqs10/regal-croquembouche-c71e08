const navLinks = Array.from(document.querySelectorAll(".main-nav a"));
const sideMenu = document.querySelector("[data-side-menu]");
const sideMenuPanel = sideMenu?.querySelector(".side-menu-panel");
const menuOpenTriggers = Array.from(document.querySelectorAll("[data-menu-open]"));
let lastMenuTrigger = null;
const focusableSelector = [
  "a[href]",
  "button:not([disabled])",
  "input:not([disabled])",
  "select:not([disabled])",
  "textarea:not([disabled])",
  "[tabindex]:not([tabindex='-1'])",
].join(",");

const sections = navLinks
  .filter((link) => link.getAttribute("href")?.startsWith("#"))
  .map((link) => document.querySelector(link.getAttribute("href")))
  .filter(Boolean);

function getFocusableElements(container) {
  if (!container) return [];

  return Array.from(container.querySelectorAll(focusableSelector)).filter((element) => {
    const rect = element.getBoundingClientRect();
    const style = window.getComputedStyle(element);
    return style.display !== "none" && style.visibility !== "hidden" && rect.width > 0 && rect.height > 0;
  });
}

function trapFocus(event, container) {
  if (event.key !== "Tab") return;

  const focusable = getFocusableElements(container);
  if (focusable.length === 0) {
    event.preventDefault();
    container?.focus();
    return;
  }

  const first = focusable[0];
  const last = focusable[focusable.length - 1];

  if (document.activeElement === container) {
    event.preventDefault();
    (event.shiftKey ? last : first).focus();
  } else if (!container.contains(document.activeElement)) {
    event.preventDefault();
    first.focus();
  } else if (event.shiftKey && document.activeElement === first) {
    event.preventDefault();
    last.focus();
  } else if (!event.shiftKey && document.activeElement === last) {
    event.preventDefault();
    first.focus();
  }
}

function setMenuExpanded(isExpanded) {
  menuOpenTriggers.forEach((trigger) => {
    trigger.setAttribute("aria-expanded", String(isExpanded));
  });
}

function openSideMenu(trigger) {
  if (!sideMenu || !sideMenuPanel) return;

  lastMenuTrigger = trigger;
  sideMenu.hidden = false;
  document.body.classList.add("menu-open");
  setMenuExpanded(true);

  requestAnimationFrame(() => {
    sideMenu.classList.add("is-open");
    sideMenuPanel.focus();
  });
}

function closeSideMenu({ restoreFocus = true } = {}) {
  if (!sideMenu || sideMenu.hidden) return;

  sideMenu.classList.remove("is-open");
  document.body.classList.remove("menu-open");
  setMenuExpanded(false);

  window.setTimeout(() => {
    if (!sideMenu.classList.contains("is-open")) {
      sideMenu.hidden = true;
    }
  }, 230);

  if (restoreFocus) {
    lastMenuTrigger?.focus();
  }
}

menuOpenTriggers.forEach((trigger) => {
  trigger.addEventListener("click", () => openSideMenu(trigger));
});

document.querySelectorAll("[data-menu-close]").forEach((trigger) => {
  trigger.addEventListener("click", () => closeSideMenu());
});

document.querySelectorAll("[data-menu-link]").forEach((link) => {
  link.addEventListener("click", () => closeSideMenu({ restoreFocus: false }));
});

window.matchMedia("(min-width: 901px)").addEventListener("change", (event) => {
  if (event.matches) {
    closeSideMenu({ restoreFocus: false });
  }
});

if (sections.length > 0) {
  const observer = new IntersectionObserver(
    (entries) => {
      const visible = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

      if (!visible) return;

      navLinks.forEach((link) => {
        link.classList.toggle("is-active", link.getAttribute("href") === `#${visible.target.id}`);
      });
    },
    {
      rootMargin: "-32% 0px -55% 0px",
      threshold: [0.08, 0.2, 0.4, 0.6],
    },
  );

  sections.forEach((section) => observer.observe(section));
}

const viewer = document.querySelector("[data-project-viewer]");
const viewerDialog = viewer?.querySelector(".project-viewer-dialog");
const viewerTitle = viewer?.querySelector("#project-viewer-title");
const viewerStage = viewer?.querySelector("[data-viewer-stage]");
const viewerDetail = viewer?.querySelector("[data-viewer-detail]");
let lastViewerTrigger = null;

function centerMobileViewerStage() {
  if (!viewerStage || !window.matchMedia("(max-width: 680px)").matches) return;

  viewerStage.scrollLeft = Math.max(0, (viewerStage.scrollWidth - viewerStage.clientWidth) / 2);
}

function closeProjectViewer() {
  if (!viewer || !viewerStage) return;

  viewer.hidden = true;
  viewerStage.replaceChildren();
  document.body.classList.remove("viewer-open");
  lastViewerTrigger?.focus();
}

function openProjectViewer(trigger) {
  if (!viewer || !viewerStage || !viewerTitle) return;

  const src = trigger.dataset.viewerSrc;
  const type = trigger.dataset.viewerType || "image";
  const title = trigger.dataset.viewerTitle || "Projeto";
  const detail = trigger.dataset.viewerDetail;

  if (!src) return;

  lastViewerTrigger = trigger;
  viewerTitle.textContent = title;
  viewerStage.replaceChildren();

  if (type === "pdf") {
    const frame = document.createElement("iframe");
    frame.src = src;
    frame.title = `Visualizacao do projeto ${title}`;
    viewerStage.append(frame);
  } else {
    const image = document.createElement("img");
    image.src = src;
    image.alt = `Visualizacao ampliada do projeto ${title}`;
    image.loading = "eager";
    image.addEventListener("load", centerMobileViewerStage, { once: true });
    viewerStage.append(image);
  }

  if (viewerDetail && detail) {
    viewerDetail.href = detail;
    viewerDetail.hidden = false;
  } else if (viewerDetail) {
    viewerDetail.hidden = true;
  }

  viewer.hidden = false;
  document.body.classList.add("viewer-open");
  requestAnimationFrame(centerMobileViewerStage);
  viewerDialog?.focus();
}

document.querySelectorAll("[data-viewer-open]").forEach((trigger) => {
  trigger.addEventListener("click", () => openProjectViewer(trigger));
});

document.querySelectorAll("[data-viewer-close]").forEach((trigger) => {
  trigger.addEventListener("click", closeProjectViewer);
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Tab" && sideMenu && !sideMenu.hidden) {
    trapFocus(event, sideMenuPanel);
    return;
  }

  if (event.key === "Tab" && viewer && !viewer.hidden) {
    trapFocus(event, viewerDialog);
    return;
  }

  if (event.key === "Escape" && sideMenu && !sideMenu.hidden) {
    closeSideMenu();
    return;
  }

  if (event.key === "Escape" && viewer && !viewer.hidden) {
    closeProjectViewer();
  }
});
