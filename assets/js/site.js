(() => {
  'use strict';
  const form = document.querySelector('#quote-form');
  if (!form) return;
  const status = document.querySelector('#form-status');
  const date = document.querySelector('#fecha');
  const customerPhoneInput = document.querySelector('#telefono');
  const normalizePhone = () => {
    let digits = customerPhoneInput.value.replace(/\D/g, '');
    if (digits.length > 9 && digits.startsWith('56')) digits = digits.slice(2);
    customerPhoneInput.value = digits.slice(0, 9);
  };
  customerPhoneInput.addEventListener('input', normalizePhone);
  const today = () => {
    const localDate = new Date();
    return `${localDate.getFullYear()}-${String(localDate.getMonth()+1).padStart(2,'0')}-${String(localDate.getDate()).padStart(2,'0')}`;
  };
  date.min = today();
  document.querySelectorAll('[data-service]').forEach(link => {
    link.addEventListener('click', () => { const radio = document.querySelector(`input[name="tipo"][value="${link.dataset.service}"]`); if (radio) radio.checked = true; });
  });
  const clean = value => String(value ?? '').trim().replace(/\s+/g, ' ');
  form.addEventListener('submit', e => {
    e.preventDefault();
    status.textContent = '';
    status.dataset.state = '';
    date.min = today();
    normalizePhone();
    if (!form.reportValidity()) return;
    for (const name of ['nombre', 'origen', 'destino']) {
      const field = form.elements[name];
      if (!clean(field.value)) {
        status.dataset.state = 'error';
        status.textContent = 'Completa los campos obligatorios.';
        field.focus();
        return;
      }
    }
    const phone = window.ALEX_CONFIG?.whatsappNumber ?? '';
    if (!/^56\d{9}$/.test(phone)) {
      status.dataset.state = 'error';
      status.textContent = 'Falta configurar el número de contacto. Intenta más tarde.';
      return;
    }
    const d = new FormData(form);
    const phoneDigits = clean(d.get('telefono'));
    if (!/^\d{9}$/.test(phoneDigits)) {
      status.dataset.state = 'error';
      status.textContent = 'Revisa el teléfono de contacto.';
      customerPhoneInput.focus();
      return;
    }
    if (d.get('fecha') < date.min) {
      status.dataset.state = 'error';
      status.textContent = 'Selecciona una fecha de hoy en adelante.';
      date.focus(); return;
    }
    const details = clean(d.get('detalle'));
    const [year, month, day] = clean(d.get('fecha')).split('-');
    const formattedDate = `${day}/${month}/${year}`;
    const message = [
      '\u{1F69A} *COTIZACIÓN | ALEX MUDANZAS Y FLETES*',
      '',
      `\u{1F464} *Nombre:* ${clean(d.get('nombre'))}`,
      `\u{1F4F1} *Teléfono:* +56 ${phoneDigits}`,
      `\u{1F69B} *Servicio:* ${clean(d.get('tipo'))}`,
      `\u{1F4CD} *Origen:* ${clean(d.get('origen'))}`,
      `\u{1F3C1} *Destino:* ${clean(d.get('destino'))}`,
      `\u{1F4C5} *Fecha tentativa:* ${formattedDate}`,
      `\u{1F91D} *Carga y descarga:* ${clean(d.get('ayudantes'))}`,
      `\u{1F4E6} *Detalles:* ${details || 'Sin detalles adicionales'}`,
      '',
      'Hola, Alex. ¿Me puedes indicar disponibilidad y valor aproximado?'
    ].join('\n');
    const url = `https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(message)}`;
    const popup = window.open('', '_blank');
    if (!popup) { window.location.assign(url); }
    else {
      popup.opener = null;
      popup.location.href = url;
      status.dataset.state = 'info';
      status.textContent = 'WhatsApp listo. Presiona Enviar para completar tu solicitud.';
    }
  });
})();
