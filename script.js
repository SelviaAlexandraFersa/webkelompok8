// script.js

// --- Modal Control ---
function openModal() {
  const modal = document.getElementById('modalDetail');
  modal.classList.add('show');
  modal.setAttribute('aria-hidden','false');
}

function closeModal() {
  const modal = document.getElementById('modalDetail');
  modal.classList.remove('show');
  modal.setAttribute('aria-hidden','true');
}

// close modal via button or ESC
document.addEventListener('click', function(e){
  if(e.target && e.target.id === 'closeModal') closeModal();
});
document.addEventListener('keydown', function(e){
  if(e.key === 'Escape') closeModal();
});

// --- Show Book Detail Modal ---
function showDetail(book) {
  // gambar tanpa folder (langsung nama file)
  document.getElementById('detailGambar').src = book.gambar;

  document.getElementById('detailJudul').innerText = book.judul;
  document.getElementById('detailPenulis').innerText = 'Penulis: ' + book.penulis;
  document.getElementById('detailHarga').innerText = 'Rp ' + Number(book.harga).toLocaleString('id-ID');
  document.getElementById('detailDeskripsi').innerText = book.deskripsi || '-';

  // untuk keranjang
  document.getElementById('bookIdInput').value = book.id;
  document.getElementById('qtyInput').value = 1;

  openModal();
}

// --- Quick Add to Cart ---
function addQuickToCart(bookId) {
  const fd = new FormData();
  fd.append('book_id', bookId);
  fd.append('qty', 1);

  fetch('tambah_keranjang.php', { method: 'POST', body: fd })
    .then(()=> window.location.href='keranjang.php')
    .catch(()=> alert('Gagal menambah ke keranjang'));
}

// --- Scroll Header Effect ---
window.addEventListener("scroll", () => {
  const header = document.querySelector("header");
  header.classList.toggle("scrolled", window.scrollY > 50);
});
