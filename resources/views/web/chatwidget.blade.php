<!-- Chatbot flotante -->
<div id="chatbot-widget" style="position:fixed;bottom:32px;right:32px;z-index:9999;">
  <!-- Botón flotante -->
  <button id="open-chatbot" style="
      background:#e53e3e;
      color:#fff;
      border:none;
      border-radius:50%;
      width:60px;
      height:60px;
      box-shadow:0 4px 16px rgba(0,0,0,0.18);
      font-size:2rem;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      transition:transform .3s;
    ">
    <i class="fa fa-comments"></i>
  </button>

  <!-- Modal del chatbot -->
  <div id="chatbot-modal" style="
      display:none;
      position:fixed;
      bottom:100px;
      right:32px;
      width:370px;
      max-width:95vw;
      background:#fff;
      border-radius:18px;
      box-shadow:0 4px 24px rgba(0,0,0,0.18);
      padding:0 0 18px 0;
      z-index:10000;
      flex-direction:column;
      opacity:0;
      transform: translateY(50px);
      transition: all .4s ease;
    ">
    <div style="background:#e53e3e;border-radius:18px 18px 0 0;padding:18px 24px;display:flex;align-items:center;gap:12px;">
      <i class="fa fa-comments" style="font-size:1.6rem;color:#fff;"></i>
      <span style="font-size:1.2rem;font-weight:700;color:#fff;">Asistente Virtual</span>
      <button id="close-chatbot" style="margin-left:auto;background:none;border:none;color:#fff;font-size:1.3rem;cursor:pointer;">&times;</button>
    </div>
    <div id="chat-box-widget" style="
        background:#f8f8f8;
        border-radius:0 0 12px 12px;
        padding:18px;
        min-height:180px;
        max-height:260px;
        overflow-y:auto;
        font-size:1rem;
      "></div>
    <form id="chat-form-widget" style="display:flex;gap:8px;align-items:center;padding:10px 12px 0 12px;">
      <input type="text" id="mensaje-widget" name="mensaje" class="form-control" placeholder="Escribe tu mensaje..." autocomplete="off" required style="flex:1;border-radius:8px 0 0 8px;border:1.5px solid #e53e3e;">
      <button type="submit" class="btn" style="background:#e53e3e;color:#fff;font-weight:600;border-radius:0 8px 8px 0;padding:8px 16px;font-size:1rem;">
        Enviar <i class="fa fa-paper-plane"></i>
      </button>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const openBtn = document.getElementById('open-chatbot');
  const modal = document.getElementById('chatbot-modal');
  const closeBtn = document.getElementById('close-chatbot');
  const chatBoxW = document.getElementById('chat-box-widget');
  const chatFormW = document.getElementById('chat-form-widget');
  const mensajeInputW = document.getElementById('mensaje-widget');

  // Función para mostrar el modal con animación
  function showModal() {
    modal.style.display = 'flex';
    setTimeout(()=> {
      modal.style.opacity = 1;
      modal.style.transform = 'translateY(0)';
      mensajeInputW.focus();
    }, 50);

    // Mensaje de bienvenida
    appendMessageW('ia', '<b>Hola, soy tu asistente virtual 🤖</b><br>¿En qué te puedo ayudar? Escribe "menu" para empezar.');
  }

  function hideModal() {
    modal.style.opacity = 0;
    modal.style.transform = 'translateY(50px)';
    setTimeout(()=> modal.style.display='none', 400);
  }

  openBtn.onclick = showModal;
  closeBtn.onclick = hideModal;
  window.addEventListener('mousedown', function(e){
    if(modal.style.display==='flex' && !modal.contains(e.target) && e.target!==openBtn){hideModal();}
  });

  // Función para añadir mensajes al chat con animación
  function appendMessageW(role, text) {
    const div = document.createElement('div');
    div.style.margin = '8px 0';
    div.style.display = 'flex';
    div.style.justifyContent = role==='user' ? 'flex-end' : 'flex-start';
    div.style.opacity = 0;
    div.style.transform = 'translateY(20px)';
    div.style.transition = 'all 0.35s ease';

    const span = document.createElement('span');
    span.innerHTML = text;
    span.style.padding = '10px 16px';
    span.style.borderRadius = '16px';
    span.style.maxWidth = '80%';
    span.style.fontSize = '0.95rem';
    span.style.boxShadow = '0 2px 8px rgba(0,0,0,0.05)';
    span.style.wordBreak = 'break-word';
    span.style.background = role==='user' ? '#e53e3e' : '#f1f1f1';
    span.style.color = role==='user' ? '#fff' : '#111';

    div.appendChild(span);
    chatBoxW.appendChild(div);
    setTimeout(()=> {
      div.style.opacity = 1;
      div.style.transform = 'translateY(0)';
      chatBoxW.scrollTop = chatBoxW.scrollHeight;
    }, 50);
  }

  // Enviar mensaje
  chatFormW.addEventListener('submit', function(e){
    e.preventDefault();
    const mensaje = mensajeInputW.value.trim();
    if(!mensaje) return;
    appendMessageW('user', mensaje);
    mensajeInputW.value = '';

    // Llamada al backend
    fetch('/chatgpt', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({ mensaje })
    })
    .then(res=>res.json())
    .then(data => {
      let respuesta = data.reply ? data.reply : 'Sin respuesta de la IA.';
      appendMessageW('ia', respuesta);
    })
    .catch(()=> appendMessageW('ia','<b>¡Ups! Hubo un error al conectar con el asistente.</b>'));
  });
});
</script>

<style>
/* Hover del botón flotante */
#open-chatbot:hover {
  transform: scale(1.1);
}
/* Scroll suave */
#chat-box-widget {
  scroll-behavior: smooth;
}
/* Agregar animación de entrada */
</style>
