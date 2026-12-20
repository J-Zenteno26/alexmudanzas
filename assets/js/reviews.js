(() => {
  'use strict';
  const form = document.querySelector('#review-form');
  const modal = document.querySelector('#review-modal');
  if (!modal) return;

  const title = modal.querySelector('#review-modal-title');
  const message = modal.querySelector('#review-modal-message');
  const note = modal.querySelector('#review-modal-note');
  const closeButton = modal.querySelector('.review-modal-close');
  const actionButton = modal.querySelector('.review-modal-action');
  let state = 'sending';
  let returnFocus = null;
  let submitting = false;

  function show(nextState, serverMessage = '') {
    if (modal.hidden) returnFocus = document.activeElement;
    state = nextState;
    modal.dataset.state = state;
    const sending = state === 'sending';
    title.textContent = sending ? 'Enviando tu opinión…' : state === 'success' ? '¡Opinión enviada!' : 'No pudimos enviarla';
    message.textContent = sending
      ? 'Espera un momento mientras recibimos tu evaluación.'
      : serverMessage || (state === 'success' ? 'Tu opinión fue enviada para revisión. ¡Gracias por compartir tu experiencia!' : 'Inténtalo nuevamente.');
    note.textContent = state === 'success'
      ? 'Quedó pendiente de revisión. Si es aprobada, aparecerá en la sección de experiencias.'
      : 'Puedes cerrar este aviso y volver al formulario.';
    note.hidden = sending;
    closeButton.hidden = sending;
    actionButton.hidden = sending;
    actionButton.textContent = state === 'error' ? 'Volver al formulario' : 'Entendido';
    modal.setAttribute('aria-busy', sending ? 'true' : 'false');
    modal.hidden = false;
    document.body.classList.add('review-modal-open');
    (sending ? title : actionButton).focus();
  }

  function hide() {
    if (state === 'sending') return;
    modal.hidden = true;
    document.body.classList.remove('review-modal-open');
    if (returnFocus && typeof returnFocus.focus === 'function') returnFocus.focus();
  }

  closeButton.addEventListener('click', hide);
  actionButton.addEventListener('click', hide);
  modal.addEventListener('click', event => { if (event.target === modal) hide(); });
  modal.addEventListener('keydown', event => {
    if (event.key === 'Escape') { event.preventDefault(); hide(); }
    if (event.key !== 'Tab') return;
    if (state === 'sending') { event.preventDefault(); return; }
    const first = closeButton;
    const last = actionButton;
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });

  const feedback = document.querySelector('.review-feedback[data-result]');
  if (feedback) {
    show(feedback.dataset.result === 'success' ? 'success' : 'error', feedback.textContent.trim());
    feedback.hidden = true;
  }

  if (!form) return;
  const submitButton = form.querySelector('button[type="submit"]');
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (submitting) return;
    submitting = true;
    submitButton.disabled = true;
    show('sending');
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: { Accept: 'application/json' }
      });
      if (!response.headers.get('content-type')?.includes('application/json')) throw new Error('Unexpected response');
      const result = await response.json();
      if (typeof result.csrf === 'string' && result.csrf) form.elements.namedItem('csrf').value = result.csrf;
      if (response.ok && result.ok === true) {
        form.reset();
        show('success', result.message);
      } else {
        show('error', result.message);
      }
    } catch {
      show('error', 'No pudimos confirmar el envío. Revisa tu conexión e inténtalo nuevamente.');
    } finally {
      submitting = false;
      submitButton.disabled = false;
    }
  });
})();
