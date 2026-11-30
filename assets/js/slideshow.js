(() => {
  const image = document.querySelector('#slideImage');
  const empty = document.querySelector('#emptyState');
  const counter = document.querySelector('#counter');
  const fullscreen = document.querySelector('#fullscreenBtn');
  let photos = [];
  let index = -1;
  let duration = 8000;
  let timer = null;

  function showNext() {
    if (!photos.length) {
      image.removeAttribute('src');
      image.classList.remove('visible');
      empty.hidden = false;
      counter.textContent = '';
      return;
    }
    index = (index + 1) % photos.length;
    const next = photos[index];
    image.onload = () => image.classList.add('visible');
    image.onerror = () => image.classList.remove('visible');
    image.src = next.url;
    empty.hidden = true;
    counter.textContent = `${index + 1} / ${photos.length}`;
    clearTimeout(timer);
    timer = setTimeout(showNext, duration);
  }

  async function refresh() {
    try {
      const response = await fetch(window.VPS_SLIDESHOW_API, {cache: 'no-store', credentials: 'same-origin'});
      if (!response.ok) throw new Error('Slideshow API unavailable');
      const data = await response.json();
      const incoming = Array.isArray(data.photos) ? data.photos : [];
      const oldCurrentId = photos[index]?.id;
      photos = incoming.filter(photo => Number.isInteger(photo.id) && typeof photo.url === 'string');
      duration = Math.max(2, Number(data.duration) || 8) * 1000;
      if (oldCurrentId) {
        const newIndex = photos.findIndex(photo => photo.id === oldCurrentId);
        if (newIndex >= 0) index = newIndex - 1;
      }
      if (index < 0 || !photos.length) showNext();
    } catch (error) {
      if (!photos.length) empty.textContent = 'Slideshow is temporarily unavailable. Retrying…';
    }
  }

  fullscreen?.addEventListener('click', async () => {
    try {
      if (!document.fullscreenElement) await document.documentElement.requestFullscreen();
      else await document.exitFullscreen();
    } catch { fullscreen.textContent = 'Full screen unavailable'; }
  });

  refresh();
  setInterval(refresh, Math.max(5000, Number(window.VPS_REFRESH_MS) || 10000));
})();
