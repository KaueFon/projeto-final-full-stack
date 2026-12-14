// Confirmação opcional em formulários com data-confirm (é só conveniência; a segurança está no servidor).
document.addEventListener('submit', function (ev) {
  var msg = ev.target.getAttribute('data-confirm');
  if (msg && !window.confirm(msg)) {
    ev.preventDefault();
  }
});
 