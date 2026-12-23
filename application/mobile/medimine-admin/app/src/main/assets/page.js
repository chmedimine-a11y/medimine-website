// Runs before any script on Medimine pages inside the app.
// WebView has no window.print() and cannot save blob: files, so both are handed to the app.
(function () {
  if (window.__medimineApp || typeof MedimineApp === 'undefined') return;
  window.__medimineApp = true;
  var send = function (m) { MedimineApp.postMessage(JSON.stringify(m)); };
  var printDoc = function (w) {
    return function () {
      var d = w.document;
      send({ type: 'printHtml', html: '<!DOCTYPE html>' + d.documentElement.outerHTML,
             base: location.href, title: d.title || document.title });
    };
  };
  var define = function (w) { try { w.print = printDoc(w); } catch (e) {} return w; };

  if (window.top === window) window.print = function () { send({ type: 'print' }); };
  else define(window);

  // Print frames and pop-ups that a page writes itself never run this file, so patch them here.
  var frame = Object.getOwnPropertyDescriptor(HTMLIFrameElement.prototype, 'contentWindow');
  Object.defineProperty(HTMLIFrameElement.prototype, 'contentWindow', {
    configurable: true, enumerable: true,
    get: function () { var w = frame.get.call(this); return w ? define(w) : w; }
  });
  var open = window.open;
  window.open = function (url) {
    var w = open.apply(window, arguments);
    return w && (!url || url === 'about:blank') ? define(w) : w;
  };

  // Remember the file name of a blob: link, because the download event does not carry it.
  var note = function (a) {
    if (a && a.download && /^(blob|data):/.test(a.href)) send({ type: 'fileName', name: a.download });
  };
  var click = HTMLAnchorElement.prototype.click;
  HTMLAnchorElement.prototype.click = function () { note(this); return click.call(this); };
  var dispatch = HTMLAnchorElement.prototype.dispatchEvent;
  HTMLAnchorElement.prototype.dispatchEvent = function (e) {
    if (e && e.type === 'click') note(this);
    return dispatch.call(this, e);
  };
  document.addEventListener('click', function (e) {
    note(e.target && e.target.closest ? e.target.closest('a[download]') : null);
  }, true);

  window.__medimineSaveBlob = function (url) {
    fetch(url).then(function (r) { return r.blob(); }).then(function (b) {
      var reader = new FileReader();
      reader.onload = function () { send({ type: 'blob', data: reader.result }); };
      reader.readAsDataURL(b);
    }).catch(function () { send({ type: 'blobFailed' }); });
  };

  // The website menu and footer only get in the way of the sign-in form inside the app.
  if (/^\/staff-login\/?$/.test(location.pathname)) {
    document.addEventListener('DOMContentLoaded', function () {
      var s = document.createElement('style');
      s.textContent = '.medimine-header,.medimine-footer,.mm-skip{display:none!important}';
      document.head.appendChild(s);
    });
  }
})();
