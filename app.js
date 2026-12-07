// Filter katalog otomatis terkirim saat kategori/urutan diganti
document.querySelectorAll('.filter select').forEach(s => s.addEventListener('change', () => s.form.submit()));
// Hitung ulang total baris keranjang secara langsung saat jumlah diubah
document.querySelectorAll('form.line input[name=qty]').forEach(i => i.addEventListener('input', () => {
  const l = i.closest('form');
  const price = parseInt(l.querySelector('span:nth-of-type(2)').textContent.replace(/\D/g, '')) || 0;
  l.querySelector('b').textContent = 'Rp ' + (price * (parseInt(i.value) || 0)).toLocaleString('id-ID') + ' (tekan Ubah)';
}));
