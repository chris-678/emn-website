(function ($) {
  'use strict';

  /* ---------- File uploads ---------- */
  var dropzone = document.getElementById('emn-dropzone');
  var result = document.getElementById('emn-upload-result');

  function showResult(msg, ok) {
    if (!result) return;
    result.textContent = msg;
    result.className = ok ? 'success' : 'error';
  }

  if (dropzone) {
    function saveMeta(attachmentId) {
      var album = document.getElementById('emn-upload-album').value;
      var gallery = document.getElementById('emn-upload-gallery').checked ? '1' : '0';
      var alt = document.getElementById('emn-upload-alt').value;
      $.post(emnDash.ajaxUrl, {
        action: 'emn_save_attachment_meta',
        nonce: emnDash.nonce,
        attachment_id: attachmentId,
        album: album,
        in_gallery: gallery,
        alt: alt
      }).done(function (resp) {
        if (resp && resp.success) {
          showResult('Uploaded and saved. It is now in the Media Library' + (gallery === '1' ? ' and the Gallery.' : '.'), true);
          setTimeout(function () { window.location.reload(); }, 1200);
        } else {
          showResult(resp && resp.data && resp.data.message ? resp.data.message : 'Upload saved, but settings could not be applied.', false);
        }
      }).fail(function () {
        showResult('Upload saved, but settings could not be applied. Try again from the Media Library.', false);
      });
    }

    function openUploader() {
      var frame = wp.media({
        title: 'Upload EMN Media',
        button: { text: 'Use These Files' },
        multiple: true,
        library: { type: ['image', 'video', 'audio'] }
      });
      frame.on('select', function () {
        var selection = frame.state().get('selection');
        selection.each(function (attachment) { saveMeta(attachment.id); });
      });
      frame.open();
    }

    var btn = document.getElementById('emn-open-uploader');
    if (btn) btn.addEventListener('click', openUploader);
    dropzone.addEventListener('click', function (e) { if (e.target === dropzone) openUploader(); });
    ['dragenter', 'dragover'].forEach(function (ev) {
      dropzone.addEventListener(ev, function (e) { e.preventDefault(); dropzone.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
      dropzone.addEventListener(ev, function (e) { e.preventDefault(); dropzone.classList.remove('drag'); });
    });
    dropzone.addEventListener('drop', function () { openUploader(); });
  }

  /* ---------- Add Video by Link ---------- */
  var linkedCard = document.getElementById('emn-linked-card');
  if (!linkedCard) return;

  var el = {
    id: document.getElementById('emn-linked-id'),
    url: document.getElementById('emn-linked-url'),
    fetchBtn: document.getElementById('emn-linked-fetch'),
    preview: document.getElementById('emn-linked-preview'),
    thumb: document.getElementById('emn-linked-thumb'),
    provider: document.getElementById('emn-linked-provider'),
    author: document.getElementById('emn-linked-author'),
    title: document.getElementById('emn-linked-title'),
    album: document.getElementById('emn-linked-album'),
    description: document.getElementById('emn-linked-description'),
    gallery: document.getElementById('emn-linked-gallery'),
    save: document.getElementById('emn-linked-save'),
    cancel: document.getElementById('emn-linked-cancel'),
    result: document.getElementById('emn-linked-result')
  };

  function linkedResult(msg, ok) {
    if (!el.result) return;
    el.result.textContent = msg;
    el.result.className = ok ? 'success' : 'error';
  }

  function showPreview(thumbnailUrl, providerLabel, author, altText) {
    if (!el.preview) return;
    if (thumbnailUrl) {
      el.thumb.src = thumbnailUrl;
      el.thumb.alt = altText || '';
      el.preview.hidden = false;
    } else {
      el.preview.hidden = true;
    }
    el.provider.textContent = providerLabel || '';
    el.author.textContent = author ? 'by ' + author : '';
  }

  function resetLinkedForm() {
    el.id.value = '0';
    el.url.value = '';
    el.title.value = '';
    el.album.value = '';
    el.description.value = '';
    el.gallery.checked = true;
    el.preview.hidden = true;
    el.thumb.removeAttribute('src');
    el.save.textContent = 'Add Video';
    el.cancel.hidden = true;
  }

  function errorMessage(resp, fallback) {
    return resp && resp.data && resp.data.message ? resp.data.message : fallback;
  }

  // wp_send_json_error() with a non-200 status lands in jQuery's fail()
  // handler, not done() — read the server's message from the response
  // body so specific guidance (e.g. the video-link parser's) reaches
  // the admin instead of the generic fallback.
  function failMessage(jqXHR, fallback) {
    if (jqXHR && jqXHR.responseJSON && jqXHR.responseJSON.data && jqXHR.responseJSON.data.message) {
      return jqXHR.responseJSON.data.message;
    }
    if (jqXHR && jqXHR.responseText) {
      try {
        var parsed = JSON.parse(jqXHR.responseText);
        if (parsed && parsed.data && parsed.data.message) return parsed.data.message;
      } catch (e) { /* not JSON — use the generic message */ }
    }
    return fallback;
  }

  el.fetchBtn.addEventListener('click', function () {
    var url = el.url.value.trim();
    if (!url) {
      linkedResult('Paste a YouTube or Vimeo link first.', false);
      el.url.focus();
      return;
    }
    el.fetchBtn.disabled = true;
    linkedResult('Fetching details…', true);
    $.post(emnDash.ajaxUrl, {
      action: 'emn_fetch_linked_video',
      nonce: emnDash.nonce,
      url: url
    }).done(function (resp) {
      if (resp && resp.success) {
        if (resp.data.title) el.title.value = resp.data.title;
        if (resp.data.canonical_url) el.url.value = resp.data.canonical_url;
        showPreview(resp.data.thumbnail_url, resp.data.provider_label, resp.data.author, resp.data.title);
        if (resp.data.fetched === false) {
          // Valid YouTube/Vimeo link, but the provider details request
          // itself failed — the one case for the generic fetch error.
          linkedResult('Those details could not be fetched. Check the link and try again — or type a title yourself, then Add Video.', false);
        } else {
          linkedResult(resp.data.title ? 'Details found. Check the title, choose an album, then Add Video.' : 'Link looks valid, but no title came back — type a title, then Add Video.', true);
        }
      } else {
        linkedResult(errorMessage(resp, 'Those details could not be fetched. Check the link and try again.'), false);
      }
    }).fail(function (jqXHR) {
      linkedResult(failMessage(jqXHR, 'Those details could not be fetched. Check the link and your connection, then try again.'), false);
    }).always(function () {
      el.fetchBtn.disabled = false;
    });
  });

  el.save.addEventListener('click', function () {
    var url = el.url.value.trim();
    if (!url) {
      linkedResult('Paste a YouTube or Vimeo link first.', false);
      el.url.focus();
      return;
    }
    el.save.disabled = true;
    $.post(emnDash.ajaxUrl, {
      action: 'emn_save_linked_video',
      nonce: emnDash.nonce,
      linked_id: el.id.value,
      url: url,
      title: el.title.value,
      album: el.album.value,
      description: el.description.value,
      in_gallery: el.gallery.checked ? '1' : '0'
    }).done(function (resp) {
      if (resp && resp.success) {
        linkedResult(resp.data.message || 'Video saved.', true);
        setTimeout(function () { window.location.reload(); }, 1200);
      } else {
        linkedResult(errorMessage(resp, 'The video could not be saved. Please try again.'), false);
        el.save.disabled = false;
      }
    }).fail(function (jqXHR) {
      linkedResult(failMessage(jqXHR, 'The video could not be saved. Please try again.'), false);
      el.save.disabled = false;
    });
  });

  el.cancel.addEventListener('click', function () {
    resetLinkedForm();
    linkedResult('', true);
  });

  document.querySelectorAll('.emn-linked-edit').forEach(function (editBtn) {
    editBtn.addEventListener('click', function () {
      var d = editBtn.dataset;
      el.id.value = d.linkedId || '0';
      el.url.value = d.url || '';
      el.title.value = d.title || '';
      el.album.value = d.album || '';
      el.description.value = d.description || '';
      el.gallery.checked = d.inGallery === '1';
      showPreview(d.thumbnail || '', d.providerLabel || '', '', d.title || '');
      el.save.textContent = 'Save Changes';
      el.cancel.hidden = false;
      linkedResult('Editing “' + (d.title || 'video') + '”. Change anything, then Save Changes.', true);
      linkedCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      el.title.focus();
    });
  });

  document.querySelectorAll('.emn-linked-delete').forEach(function (delBtn) {
    delBtn.addEventListener('click', function () {
      var title = delBtn.getAttribute('data-title') || 'this video';
      if (!window.confirm('Remove “' + title + '” from the website? The original video on YouTube/Vimeo will not be deleted.')) return;
      delBtn.disabled = true;
      $.post(emnDash.ajaxUrl, {
        action: 'emn_delete_linked_video',
        nonce: emnDash.nonce,
        linked_id: delBtn.getAttribute('data-linked-id')
      }).done(function (resp) {
        if (resp && resp.success) {
          var row = delBtn.closest('[data-linked-row]');
          if (row) row.remove();
          linkedResult(resp.data.message || 'Video removed.', true);
        } else {
          linkedResult(errorMessage(resp, 'The video could not be deleted. Please try again.'), false);
          delBtn.disabled = false;
        }
      }).fail(function (jqXHR) {
        linkedResult(failMessage(jqXHR, 'The video could not be deleted. Please try again.'), false);
        delBtn.disabled = false;
      });
    });
  });

  document.querySelectorAll('.emn-linked-toggle').forEach(function (toggle) {
    toggle.addEventListener('change', function () {
      var row = toggle.closest('[data-linked-row]');
      var status = row ? row.querySelector('[data-linked-status]') : null;
      toggle.disabled = true;
      $.post(emnDash.ajaxUrl, {
        action: 'emn_toggle_linked_video',
        nonce: emnDash.nonce,
        linked_id: toggle.getAttribute('data-linked-id'),
        in_gallery: toggle.checked ? '1' : '0'
      }).done(function (resp) {
        if (resp && resp.success) {
          if (status) status.textContent = toggle.checked ? 'In Gallery' : 'Not in Gallery';
          linkedResult(resp.data.message || 'Saved.', true);
        } else {
          toggle.checked = !toggle.checked;
          linkedResult(errorMessage(resp, 'That change could not be saved.'), false);
        }
      }).fail(function (jqXHR) {
        toggle.checked = !toggle.checked;
        linkedResult(failMessage(jqXHR, 'That change could not be saved.'), false);
      }).always(function () {
        toggle.disabled = false;
      });
    });
  });
})(jQuery);
