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
