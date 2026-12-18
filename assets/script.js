const menuButton = document.getElementById("hambtn");
const sidebar = document.getElementById("sidebar-menu");

if (menuButton instanceof HTMLButtonElement && sidebar instanceof HTMLElement) {
  function setMenuOpen(isOpen) {
    sidebar.classList.toggle("is-open", isOpen);
    menuButton.textContent = isOpen ? "×" : "≡";
    menuButton.setAttribute("aria-expanded", String(isOpen));
  }
  menuButton.addEventListener("click", () => {
    setMenuOpen(!sidebar.classList.contains("is-open"));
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
}

const popupForm = document.getElementById("popup-form");
const formData = document.querySelector("[data-record-form]");
const tombolTambah = document.getElementById("tombol-tambah");
const tombolBatal = document.getElementById("tombol-batal");

if (
  popupForm instanceof HTMLDialogElement &&
  formData instanceof HTMLFormElement &&
  tombolTambah instanceof HTMLButtonElement &&
  tombolBatal instanceof HTMLButtonElement
) {
  const aksi = formData.elements.namedItem("aksi");
  const idRecord = formData.querySelector("[data-record-id]");
  const judulPopup = document.getElementById("judul-popup");
  const tombolSimpan = document.getElementById("tombol-simpan");
  const inputPertama = formData.querySelector("input:not([type='hidden']), select");

  if (
    aksi instanceof HTMLInputElement &&
    idRecord instanceof HTMLInputElement &&
    judulPopup instanceof HTMLElement &&
    tombolSimpan instanceof HTMLButtonElement
  ) {
    tombolTambah.addEventListener("click", () => {
      formData.reset();
      aksi.value = "tambah";
      idRecord.value = "";
      judulPopup.textContent = judulPopup.dataset.addTitle ?? "Tambah Data";
      tombolSimpan.textContent = "Simpan";
      popupForm.showModal();
      inputPertama?.focus();
    });

    document.querySelectorAll("[data-edit-record]").forEach((tombol) => {
      tombol.addEventListener("click", () => {
        if (!(tombol instanceof HTMLButtonElement)) {
          return;
        }

        let nilaiRecord;
        try {
          nilaiRecord = JSON.parse(tombol.dataset.recordValues ?? "{}");
        } catch (error) {
          console.error("Data untuk form edit tidak valid.", error);
          return;
        }

        formData.reset();
        aksi.value = "edit";
        idRecord.value = tombol.dataset.recordId ?? "";

        for (const [namaField, nilai] of Object.entries(nilaiRecord)) {
          const field = formData.elements.namedItem(namaField);
          if (field instanceof HTMLInputElement || field instanceof HTMLSelectElement) {
            field.value = String(nilai);
          }
        }

        judulPopup.textContent = judulPopup.dataset.editTitle ?? "Edit Data";
        tombolSimpan.textContent = "Simpan Perubahan";
        popupForm.showModal();
        inputPertama?.focus();
      });
    });

    tombolBatal.addEventListener("click", () => popupForm.close());
  }
}
