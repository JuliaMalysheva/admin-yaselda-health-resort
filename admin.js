document.addEventListener("DOMContentLoaded", function () {
  const fileInput = document.getElementById("doctor-photo");
  const previewContainer = document.getElementById("doctor-photo-preview");

  if (fileInput) {
    fileInput.addEventListener("change", function () {
      if (this.files && this.files[0]) {
        const file = this.files[0];
        if (file.size > 5 * 1024 * 1024) {
          alert("Размер файла не должен превышать 5 МБ!");
          this.value = "";
          return;
        }
        const allowedTypes = ["image/jpeg", "image/png", "image/jpg"];

        if (!allowedTypes.includes(file.type)) {
          alert("Неподдерживаемый формат файла! Разрешены: JPG, PNG");
          this.value = "";
          return;
        }

        const reader = new FileReader();
        reader.readAsDataURL(file);

        reader.onloadend = function () {
          if (previewContainer) {
            previewContainer.innerHTML = `<img src="${reader.result}" style="width: 70px; height: 70px; object-fit: cover;">`;
          }
        };
      }
    });
  }
});
