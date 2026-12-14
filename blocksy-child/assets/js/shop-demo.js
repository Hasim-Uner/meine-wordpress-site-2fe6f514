/* Keep both photos usable without JS, WebGL or the optional viewer bundle. */
(() => {
  const product = document.querySelector('.shop-product');
  if (!product || !document.currentScript || !window.WebGL2RenderingContext) return;

  const start = product.querySelector('.shop-start');
  const status = product.querySelector('.shop-status');
  const photo = product.querySelector('.shop-demo');
  const viewer = product.querySelector('.shop-viewer');
  const script = new URL(document.currentScript.src);
  const moduleUrl = new URL('../shop-3d/viewer.js', script);
  moduleUrl.search = script.search;
  let controller;

  function showPhoto() {
    controller?.pause();
    viewer.hidden = true;
    photo.hidden = false;
    start.hidden = false;
    start.focus({ preventScroll: true });
  }

  function unavailable() {
    showPhoto();
    start.hidden = true;
    status.textContent = '3D ist gerade nicht verfügbar. Die Fotoansicht bleibt nutzbar.';
    photo.querySelector('input').focus({ preventScroll: true });
  }

  start.hidden = false;
  start.addEventListener('click', async () => {
    if (start.hasAttribute('aria-disabled')) return;
    start.setAttribute('aria-disabled', 'true');
    start.textContent = '3D wird geladen …';
    try {
      if (!controller) {
        const { createViewer } = await import(moduleUrl.href);
        controller = await createViewer(viewer, showPhoto, unavailable);
      }
      const focus = document.activeElement === start;
      start.hidden = true;
      photo.hidden = true;
      viewer.hidden = false;
      controller.show(focus);
    } catch {
      unavailable();
    } finally {
      start.removeAttribute('aria-disabled');
      start.textContent = '3D-Demo starten';
    }
  });
})();
