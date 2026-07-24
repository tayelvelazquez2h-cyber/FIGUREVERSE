
document.addEventListener('DOMContentLoaded', () => {
  const input = document.querySelector('#imagen');
  const preview = document.querySelector('#preview');
  if (input && preview) {
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        preview.src = e.target.result;
        preview.classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    });
  }
});
