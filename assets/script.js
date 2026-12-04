const menuButton = document.getElementById("hambtn");
const sidebar = document.getElementById("sidebar-menu");

if (!(menuButton instanceof HTMLButtonElement) || !(sidebar instanceof HTMLElement)) {
  throw new Error("The hamburger button or sidebar menu is missing from this page.");
}

function setMenuOpen(isOpen) {
  sidebar.classList.toggle("is-open", isOpen);
  menuButton.setAttribute("aria-expanded", String(isOpen));
  menuButton.setAttribute("aria-label", isOpen ? "Tutup menu navigasi" : "Buka menu navigasi");
  menuButton.textContent = isOpen ? "×" : "≡";
}

menuButton.addEventListener("click", () => {
  setMenuOpen(menuButton.getAttribute("aria-expanded") !== "true");
});

document.addEventListener("click", (event) => {
  if (!sidebar.classList.contains("is-open")) {
    return;
  }

  const target = event.target;
  if (target instanceof Node && !sidebar.contains(target) && !menuButton.contains(target)) {
    setMenuOpen(false);
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && sidebar.classList.contains("is-open")) {
    setMenuOpen(false);
    menuButton.focus();
  }
});
