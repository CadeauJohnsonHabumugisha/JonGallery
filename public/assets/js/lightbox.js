(function () {
  var lightbox = document.getElementById('image-lightbox');
  var image = document.getElementById('lightbox-image');
  var title = document.getElementById('lightbox-title');
  if (!lightbox || !image) return;

  function closeLightbox() {
    lightbox.hidden = true;
    document.body.classList.remove('lightbox-open');
    image.src = '';
  }

  document.querySelectorAll('.lightbox-trigger').forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      image.src = trigger.href;
      image.alt = trigger.dataset.title || 'Gallery image';
      title.textContent = trigger.dataset.title || '';
      lightbox.hidden = false;
      document.body.classList.add('lightbox-open');
    });
  });

  lightbox.addEventListener('click', function (event) {
    if (event.target === lightbox || event.target.classList.contains('lightbox-close')) closeLightbox();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !lightbox.hidden) closeLightbox();
  });
})();