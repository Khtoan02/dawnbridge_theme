/* Trang sản phẩm: chuyển động nằm trong CSS, tự chạy liên tục. JS chỉ cho khối hiện dần và tạm dừng cảnh ngoài màn hình cho nhẹ máy. */
(() => {
  const sp = document.querySelector('.sp');
  if (!sp || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  sp.classList.add('sp-dong');
  const io = new IntersectionObserver((ds) => ds.forEach((d) => { if (d.isIntersecting) { d.target.classList.add('ro'); io.unobserve(d.target); } }), { rootMargin: '0px 0px -8% 0px' });
  sp.querySelectorAll('.hien').forEach((e) => io.observe(e));
  const nghi = new IntersectionObserver((ds) => ds.forEach((d) => d.target.classList.toggle('sp-dung-lai', !d.isIntersecting)));
  sp.querySelectorAll('.sp-hero, .sp-tp').forEach((e) => nghi.observe(e));
})();
