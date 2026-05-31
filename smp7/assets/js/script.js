document.addEventListener("DOMContentLoaded", function () {

   // 1. FITUR HITUNG KARAKTER TEXTAREA
   const textarea = document.getElementById('isiPengaduan');
   const charCount = document.getElementById('charCount');
   if (textarea && charCount) {
      textarea.addEventListener('input', function () {
         const len = this.value.length;
         charCount.textContent = len;
         charCount.style.color = len > 900 ? '#ef4444' : 'var(--gray)';
      });
   }

   // 2. FITUR DROPDOWN ANONIM & SEMBUNYIKAN INPUT NAMA
   const pilihIdentitas = document.getElementById('pilihIdentitas');
   const wrapperInputNama = document.getElementById('wrapperInputNama');
   const inputNama = document.getElementById('inputNama');
   const statusIdentitasIcon = document.getElementById('statusIdentitasIcon');

   if (pilihIdentitas && wrapperInputNama && inputNama) {
      pilihIdentitas.addEventListener('change', function () {
         if (this.value === 'anonim') {
            // Sembunyikan kolom input nama secara total dari layar
            wrapperInputNama.style.display = 'none';

            // Isi otomatis dengan teks "Anonim"
            inputNama.value = "Anonim";

            // HAPUS paksa status wajib isi agar browser tidak memblokir submit
            inputNama.required = false;
            inputNama.removeAttribute('required');

            if (statusIdentitasIcon) statusIdentitasIcon.className = "bi bi-eye-slash input-icon";
         } else {
            // Tampilkan kembali jika pilih manual
            wrapperInputNama.style.display = 'block';

            // Kosongkan nama agar user bisa mengetik kembali
            inputNama.value = "";

            // Pasang kembali status wajib isi
            inputNama.required = true;
            inputNama.setAttribute('required', 'required');

            if (statusIdentitasIcon) statusIdentitasIcon.className = "bi bi-person-lines-fill input-icon";
         }
      });
   }
});