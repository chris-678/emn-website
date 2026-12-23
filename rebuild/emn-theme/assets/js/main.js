(function () {
  'use strict';

  // Mobile menu toggle.
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.getElementById('primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
  }

  // Reveal on scroll (progressive enhancement; respects reduced motion via CSS).
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  // Gallery filters. Reads ?album=<slug> on load (so links like
  // /gallery/?album=tracts land pre-filtered) and keeps the URL in
  // sync as filters change.
  var filterBtns = document.querySelectorAll('.gallery-filters button');
  var items = document.querySelectorAll('.gallery-item');
  function applyGalleryFilter(f) {
    items.forEach(function (item) {
      var albums = (item.getAttribute('data-albums') || '').split(' ');
      item.style.display = (f === 'all' || albums.indexOf(f) !== -1) ? '' : 'none';
    });
  }
  function setGalleryFilter(f, updateUrl) {
    filterBtns.forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-filter') === f ? 'true' : 'false');
    });
    applyGalleryFilter(f);
    if (updateUrl && window.history && window.history.replaceState && window.URL) {
      try {
        var url = new URL(window.location.href);
        if (f === 'all') {
          url.searchParams.delete('album');
        } else {
          url.searchParams.set('album', f);
        }
        window.history.replaceState(null, '', url.toString());
      } catch (e) { /* URL sync is an enhancement only. */ }
    }
  }
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      setGalleryFilter(btn.getAttribute('data-filter'), true);
    });
  });
  if (filterBtns.length && window.URLSearchParams) {
    var initialAlbum = new URLSearchParams(window.location.search).get('album');
    if (initialAlbum) {
      var known = false;
      filterBtns.forEach(function (b) {
        if (b.getAttribute('data-filter') === initialAlbum) { known = true; }
      });
      if (known) { setGalleryFilter(initialAlbum, false); }
    }
  }

  // Lightbox with lazy media loading. Linked YouTube/Vimeo videos
  // use a privacy-friendly click-to-load facade: the lightbox first
  // shows the thumbnail and a Play button, and the provider iframe
  // (youtube-nocookie / Vimeo with dnt=1) is created only when the
  // visitor clicks Play — no third-party requests before that, and
  // no autoplay on open.
  var lightbox = document.getElementById('emn-lightbox');
  if (lightbox) {
    var mediaBox = document.getElementById('emn-lightbox-media');
    var caption = document.getElementById('emn-lightbox-caption');
    var closeBtn = lightbox.querySelector('.close');
    var lastOpener = null;
    function closeLightbox() {
      lightbox.classList.remove('open');
      mediaBox.innerHTML = '';
      if (lastOpener) lastOpener.focus();
    }
    function openLinkedFacade(btn) {
      var cap = btn.getAttribute('data-caption') || '';
      var thumb = btn.getAttribute('data-thumbnail') || '';
      var provider = btn.getAttribute('data-provider') || 'Video';
      var embedSrc = btn.getAttribute('data-embed-src') || '';
      var facade = document.createElement('button');
      facade.type = 'button';
      facade.className = 'embed-facade';
      facade.setAttribute('aria-label', 'Play video: ' + cap);
      if (thumb) {
        var img = document.createElement('img');
        img.src = thumb;
        img.alt = '';
        facade.appendChild(img);
      }
      var play = document.createElement('span');
      play.className = 'embed-play';
      play.setAttribute('aria-hidden', 'true');
      play.innerHTML = '<svg viewBox="0 0 64 64" width="64" height="64" focusable="false"><circle cx="32" cy="32" r="30" fill="#C9A227"/><path d="M26 20 L46 32 L26 44 Z" fill="#0F2A43"/></svg><span class="embed-play-label">Play on ' + provider + '</span>';
      facade.appendChild(play);
      facade.addEventListener('click', function () {
        var iframe = document.createElement('iframe');
        iframe.src = embedSrc;
        iframe.title = cap;
        iframe.setAttribute('allow', 'accelerometer; autoplay; encrypted-media; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');
        iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        mediaBox.innerHTML = '';
        mediaBox.appendChild(iframe);
        iframe.focus();
      });
      mediaBox.appendChild(facade);
      return facade;
    }
    document.querySelectorAll('.gallery-item button[data-full]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-full');
        var type = btn.getAttribute('data-type') || '';
        var cap = btn.getAttribute('data-caption') || '';
        lastOpener = btn;
        mediaBox.innerHTML = '';
        var facade = null;
        if (type === 'linked-video') {
          facade = openLinkedFacade(btn);
        } else if (type.indexOf('video') === 0) {
          // Media never autoplays: playback starts only when the
          // visitor presses play. preload="metadata" still shows
          // duration/poster promptly.
          var v = document.createElement('video');
          v.src = url; v.controls = true; v.preload = 'metadata'; v.playsInline = true;
          mediaBox.appendChild(v);
          closeBtn.focus();
        } else if (type.indexOf('audio') === 0) {
          var a = document.createElement('audio');
          a.src = url; a.controls = true; a.preload = 'metadata';
          mediaBox.appendChild(a);
          closeBtn.focus();
        } else {
          var img = document.createElement('img');
          img.src = url; img.alt = cap;
          mediaBox.appendChild(img);
          closeBtn.focus();
        }
        caption.textContent = cap;
        lightbox.classList.add('open');
        if (facade) facade.focus();
      });
    });
    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) { if (e.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox(); });
  }
})();
