const burger = document.querySelector('.burger');
const menu = document.getElementById('menu');
burger.addEventListener('click', () => {
  const open = menu.classList.toggle('open');
  burger.setAttribute('aria-expanded', open);
  burger.textContent = open ? 'Đóng' : 'Menu';
});
const drop = menu.querySelector('details');
document.addEventListener('click', (e) => { if (!drop.contains(e.target)) drop.open = false; });
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') drop.open = false; });

// Di chuột hoặc chạm vào Deebe: nhảy lên lắc lư một nhịp rồi trở lại bình thường.
document.querySelectorAll('img[src*="/deebe-"]').forEach((deebe) => {
  const zone = deebe.closest('.why-pic') || deebe;
  zone.addEventListener('pointerenter', () => deebe.classList.add('vui'));
  deebe.addEventListener('animationend', () => deebe.classList.remove('vui'));
});

// Chuyên gia: lọc theo lĩnh vực và mở hồ sơ.
const filter = document.querySelector('.filter');
if (filter) {
  filter.hidden = false;
  filter.addEventListener('click', (e) => {
    const nut = e.target.closest('button');
    if (!nut) return;
    filter.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b === nut));
    document.querySelectorAll('.cg-list > li').forEach((li) => { li.hidden = nut.dataset.nhom !== '' && !li.dataset.nhom.split(' ').includes(nut.dataset.nhom); });
  });
  document.querySelectorAll('[data-mo]').forEach((b) => b.addEventListener('click', () => document.getElementById(b.dataset.mo).showModal()));
  const mo = /^#cg-[\w-]+$/.test(location.hash) && document.querySelector(location.hash); // link từ trang khác tới thẳng một hồ sơ
  if (mo) mo.showModal();
  document.querySelectorAll('.cg-ho-so').forEach((d) => d.addEventListener('click', (e) => { if (e.target === d) d.close(); }));
}
