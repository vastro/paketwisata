/* Sindu Wisata - editor teks kaya ringan (tanpa pustaka eksternal)
   Cara pakai: <textarea class="rich" name="body">...</textarea> */
(function () {
  'use strict';
  var BTN = [
    ['formatBlock', '<h2>', 'H2', 'Sub-judul'], ['formatBlock', '<h3>', 'H3', 'Sub-sub-judul'], ['formatBlock', '<p>', '¶', 'Paragraf'],
    ['bold', null, 'B', 'Tebal'], ['italic', null, 'I', 'Miring'], ['formatBlock', '<pre>', null, null],
    ['insertUnorderedList', null, '•', 'Daftar'], ['insertOrderedList', null, '1.', 'Daftar bernomor'],
    ['createLink', null, '🔗', 'Sisipkan tautan'], ['unlink', null, '⛓', 'Lepas tautan'], ['removeFormat', null, '⌫', 'Bersihkan format']
  ].filter(function (b) { return b[2] !== null; });

  function init(textarea) {
    if (textarea.dataset.richInit) return;
    textarea.dataset.richInit = '1';
    var box = document.createElement('div');
    box.className = 'rich';
    var bar = document.createElement('div');
    bar.className = 'rich-bar';
    var more = document.createElement('button');
    more.type = 'button'; more.className = 'rich-more'; more.textContent = 'Lihat HTML';
    var ed = document.createElement('div');
    ed.className = 'rich-ed';
    ed.contentEditable = 'true';
    ed.innerHTML = textarea.value || '<p></p>';
    ed.style.minHeight = textarea.getAttribute('rows') ? (textarea.getAttribute('rows') * 22) + 'px' : '200px';

    BTN.forEach(function (b) {
      var el = document.createElement('button');
      el.type = 'button'; el.innerHTML = b[2]; el.title = b[3]; el.setAttribute('aria-label', b[3]);
      el.addEventListener('mousedown', function (e) { e.preventDefault(); });
      el.addEventListener('click', function (e) {
        e.preventDefault(); ed.focus();
        if (b[0] === 'createLink') {
          var url = prompt('Alamat tautan (https://...)');
          if (url) document.execCommand('createLink', false, url);
        } else document.execCommand(b[0], false, b[1]);
        sync();
      });
      bar.appendChild(el);
    });
    var count = document.createElement('span');
    count.className = 'rich-count';
    bar.appendChild(count);
    bar.appendChild(more);

    function sync() {
      if (more.classList.contains('on')) return;
      textarea.value = ed.innerHTML.replace(/<div>/g, '<p>').replace(/<\/div>/g, '</p>');
      count.textContent = ed.textContent.trim().split(/\s+/).filter(Boolean).length + ' kata';
    }
    more.addEventListener('click', function () {
      var on = more.classList.toggle('on');
      if (on) { textarea.value = ed.innerHTML.replace(/<div>/g, '<p>').replace(/<\/div>/g, '</p>'); ed.style.display = 'none'; textarea.style.display = ''; more.textContent = 'Kembali ke editor'; }
      else { ed.innerHTML = textarea.value || '<p></p>'; ed.style.display = ''; textarea.style.display = 'none'; more.textContent = 'Lihat HTML'; sync(); }
      textarea.readOnly = !on;
    });
    ['input', 'keyup', 'blur', 'paste'].forEach(function (ev) { ed.addEventListener(ev, function () { setTimeout(sync, 0); }); });
    ed.addEventListener('paste', function (e) {
      e.preventDefault();
      var t = (e.clipboardData || window.clipboardData).getData('text/plain');
      document.execCommand('insertText', false, t);
    });
    ed.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 'b') { e.preventDefault(); document.execCommand('bold'); }
      if ((e.ctrlKey || e.metaKey) && e.key === 'i') { e.preventDefault(); document.execCommand('italic'); }
    });
    textarea.style.display = 'none';
    textarea.parentNode.insertBefore(box, textarea);
    box.appendChild(bar); box.appendChild(ed);
    textarea.form.addEventListener('submit', function () { textarea.value = ed.innerHTML.replace(/<div>/g, '<p>').replace(/<\/div>/g, '</p>'); });
    sync();
  }
  function start() { document.querySelectorAll('textarea.rich').forEach(init); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
