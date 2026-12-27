/* Trang sản phẩm: chuyển động nằm trong CSS, tự chạy liên tục. JS chỉ cho khối hiện dần và tạm dừng cảnh ngoài màn hình cho nhẹ máy. */
(() => {
  const sp = document.querySelector('.sp');
  if (!sp || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  sp.classList.add('sp-dong');
  const io = new IntersectionObserver((ds) => ds.forEach((d) => { if (d.isIntersecting) { d.target.classList.add('ro'); io.unobserve(d.target); } }), { rootMargin: '0px 0px -8% 0px' });
  sp.querySelectorAll('.hien').forEach((e) => io.observe(e));
  // Hộp xoay: chỉ tải video khi sắp cuộn tới, rời màn hình thì dừng. Không phát được thì giữ ảnh tĩnh.
  const safari = /^((?!chrome|chromium|android|crios|fxios).)*safari/i.test(navigator.userAgent) || /iphone|ipad|ipod/i.test(navigator.userAgent) || (/macintosh/i.test(navigator.userAgent) && navigator.maxTouchPoints > 1);
  sp.querySelectorAll('.sp-hop video').forEach((v) => {
    v.muted = true;
    v.addEventListener('playing', () => v.requestVideoFrameCallback ? v.requestVideoFrameCallback(() => v.parentNode.classList.add('chay')) : v.parentNode.classList.add('chay'), { once: true });
    new IntersectionObserver(([d], o) => { if (d.isIntersecting) { o.disconnect(); v.preload = 'auto'; if (!v.src) v.src = safari ? v.dataset.hevc : v.dataset.webm; } }, { rootMargin: '700px 0px' }).observe(v.parentNode);
  });
  const nghi = new IntersectionObserver((ds) => ds.forEach((d) => {
    d.target.classList.toggle('sp-dung-lai', !d.isIntersecting);
    d.target.querySelectorAll('.sp-hop video').forEach((v) => {
      if (!d.isIntersecting) return v.pause();
      if (!v.src) v.src = safari ? v.dataset.hevc : v.dataset.webm;
      v.play().catch(() => {});
    });
  }));
  sp.querySelectorAll('.sp-hero, .sp-li, .sp-tp, .sp-dung').forEach((e) => nghi.observe(e));
})();
