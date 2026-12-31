const burger = document.querySelector('.burger');
const menu = document.getElementById('menu');
burger.addEventListener('click', () => {
  const open = menu.classList.toggle('open');
  burger.setAttribute('aria-expanded', open);
  burger.textContent = open ? 'Đóng' : 'Menu';
});
// Menu Sản phẩm mở bằng CSS khi di chuột hoặc Tab tới. Phím Esc đóng lại, rời khỏi menu thì cho mở lại.
const mega = menu.querySelector('.mega');
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') mega.classList.add('dong'); });
['pointerleave', 'focusout'].forEach((s) => mega.addEventListener(s, (e) => { if (!mega.contains(e.relatedTarget)) mega.classList.remove('dong'); }));

// Di chuột hoặc chạm vào Deebe: nhảy lên lắc lư một nhịp rồi trở lại bình thường.
document.querySelectorAll('img[src*="/deebe-"], img[data-src*="/deebe-"]').forEach((deebe) => {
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

// Danh sách bài viết: thay số trang bằng nút Xem thêm, tải tiếp ngay tại chỗ. Tắt JavaScript thì vẫn còn số trang.
const pager = document.querySelector('.pager');
const ke = pager && pager.querySelector('a.next');
if (ke) {
  const posts = document.querySelector('.posts');
  let url = ke.href;
  const khung = document.createElement('div');
  khung.className = 'xem-them';
  khung.innerHTML = '<button class="btn" type="button"><span>Xem thêm bài viết</span><i aria-hidden="true"></i></button><p role="status"></p>';
  const nut = khung.querySelector('button'), chu = nut.querySelector('span'), bao = khung.querySelector('p');
  pager.replaceWith(khung);
  nut.addEventListener('click', async () => {
    nut.disabled = true;
    chu.textContent = 'Đang tải…';
    bao.textContent = '';
    try {
      const r = await fetch(url);
      if (!r.ok) throw new Error(r.status);
      const trang = new DOMParser().parseFromString(await r.text(), 'text/html');
      const co = new Set([...posts.children].map((a) => a.href));
      const moi = [...trang.querySelectorAll('.posts > .post')].map((a) => document.adoptNode(a)).filter((a) => !co.has(a.href));
      posts.append(...moi);
      if (moi[0]) moi[0].focus({ preventScroll: true });
      const tiep = trang.querySelector('.pager a.next');
      if (tiep) url = new URL(tiep.getAttribute('href'), url).href;
      else nut.remove();
      bao.textContent = tiep ? '' : 'Bạn đã xem hết bài viết.';
    } catch {
      bao.textContent = 'Chưa tải được bài viết. Bạn bấm lại giúp nhé.';
    }
    nut.disabled = false;
    chu.textContent = 'Xem thêm bài viết';
  });
}

// Mục lục: để trình duyệt tự cuộn (chừa chỗ cho menu dính ở trên) thay vì plugin, vốn làm tiêu đề bị menu che.
document.addEventListener('click', (e) => { if (e.target.closest('.wpj-jtoc--item a')) e.stopPropagation(); }, true);

// Quảng cáo video: tự chạy không tiếng khi hiện trên màn hình, tạm dừng khi cuộn qua. Chỉ áp dụng cho .db-qc-video, không đụng video trong bài.
const qcVideo = document.querySelectorAll('.db-qc-video');
if (qcVideo.length && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const xem = new IntersectionObserver((ds) => ds.forEach(({ target: v, isIntersecting }) => {
    if (isIntersecting) { v.muted = true; v.play().catch(() => {}); } else v.pause();
  }), { threshold: 0.25 });
  qcVideo.forEach((v) => {
    if (!('coDinh' in v.dataset)) v.addEventListener('loadedmetadata', () => { if (v.videoWidth) v.style.aspectRatio = v.videoWidth + '/' + v.videoHeight; });
    xem.observe(v);
  });
}

// LiteSpeed thay ảnh chưa tải bằng ô vuông 1x1: chừa đúng tỉ lệ để trang không co lại, mục lục nhảy đúng chỗ.
document.querySelectorAll('img[data-lazyloaded][width][height]').forEach((i) => {
  const w = +i.getAttribute('width'), h = +i.getAttribute('height');
  if (!w || !h || i.style.aspectRatio || !i.src.startsWith('data:')) return;
  i.style.aspectRatio = w + '/' + h;
  i.addEventListener('load', () => { if (!i.src.startsWith('data:')) i.style.aspectRatio = ''; });
});
