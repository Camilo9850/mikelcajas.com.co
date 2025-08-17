<!-- Chat IA Flotante Widget Mejorado -->
<div id="chat-ia-float" style="position:fixed;bottom:32px;right:32px;z-index:9999; font-family:Arial, sans-serif;">
  <!-- Botón flotante -->
  <div id="chat-ia-toggle" style="background:#e53e3e;border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(0,0,0,0.2);cursor:pointer;transition:transform 0.2s;">
    <i class="fa fa-comments" style="font-size:2rem;color:#fff;"></i>
  </div>

  <!-- Caja de chat -->
  <div id="chat-ia-box" style="display:none;background:#fff;border-radius:18px;box-shadow:0 6px 24px rgba(0,0,0,0.12);padding:20px;width:350px;max-width:95vw;position:absolute;bottom:70px;right:0;transition:all 0.3s;">
    <!-- Cabecera -->
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
      <div style="background:#e53e3e;border-radius:12px;width:38px;height:38px;display:flex;align-items:center;justify-content:center;">
        <i class="fa fa-robot" style="font-size:1.3rem;color:#fff;"></i>
      </div>
      <div>
        <strong style="color:#e53e3e;font-size:1.1rem;">Asistente Virtual</strong><br>
        <span style="font-size:0.95rem;color:#444;">¿En qué puedo ayudarte?</span>
      </div>
    </div>

    <!-- Mensajes -->
    <div id="chat-ia-messages" style="background:#f8f8f8;border-radius:12px;padding:12px;min-height:100px;max-height:220px;overflow-y:auto;font-size:0.98rem;transition:all 0.3s;"></div>

    <!-- Formulario -->
    <form id="chat-ia-form" style="display:flex;gap:6px;align-items:center;margin-top:8px;">
      <input type="text" id="chat-ia-input" class="form-control" placeholder="Escribe tu mensaje..." autocomplete="off" required style="flex:1;border-radius:8px 0 0 8px;border:1.5px solid #e53e3e;padding:8px 12px;">
      <button type="submit" class="btn" style="background:#e53e3e;color:#fff;font-weight:600;border-radius:0 8px 8px 0;padding:8px 16px;font-size:1rem;"><i class="fa fa-paper-plane"></i></button>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const toggleBtn = document.getElementById('chat-ia-toggle');
  const chatBox = document.getElementById('chat-ia-box');
  const messages = document.getElementById('chat-ia-messages');
  const form = document.getElementById('chat-ia-form');
  const input = document.getElementById('chat-ia-input');

  // Toggle chat box
  toggleBtn.onclick = () => {
    if(chatBox.style.display === 'none'){
      chatBox.style.display = 'block';
      toggleBtn.style.transform = 'rotate(20deg)';
      setTimeout(()=> toggleBtn.style.transform = 'rotate(0deg)',200);
      input.focus();
    } else {
      chatBox.style.display = 'none';
    }
  };

  // Función para agregar mensajes con animación
  function appendMessage(role, text){
    const div = document.createElement('div');
    div.style.margin = '8px 0';
    div.style.display = 'flex';
    div.style.justifyContent = role==='user'?'flex-end':'flex-start';
    
    const span = document.createElement('span');
    span.innerHTML = text;
    span.style.background = role==='user'?'#e53e3e':'#fff';
    span.style.color = role==='user'?'#fff':'#222';
    span.style.padding = '8px 14px';
    span.style.borderRadius = '18px';
    span.style.maxWidth = '80%';
    span.style.wordBreak = 'break-word';
    span.style.boxShadow = role==='user'?'0 2px 8px rgba(229,62,62,0.3)':'0 2px 8px rgba(0,0,0,0.05)';
    span.style.opacity = 0;
    span.style.transform = 'translateY(20px)';
    span.style.transition = 'all 0.35s ease';

    div.appendChild(span);
    messages.appendChild(div);

    setTimeout(()=>{
      span.style.opacity = 1;
      span.style.transform = 'translateY(0)';
      messages.scrollTop = messages.scrollHeight;
    },50);
  }

  // Mensaje inicial
  appendMessage('ia','<b>Hola! 👋 Soy tu asistente virtual.</b><br>Escribe tu pregunta o selecciona un producto para ver detalles.');

  // Enviar mensaje
  form.addEventListener('submit', function(e){
    e.preventDefault();
    const msg = input.value.trim();
    if(!msg) return;
    appendMessage('user', msg);
    input.value = '';

    fetch('/chatbot',{
      method:'POST',
      headers:{
        'Content-Type':'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: JSON.stringify({message: msg})
    })
    .then(res=>res.json())
    .then(data=>{
      let reply = data.reply || 'Sin respuesta del bot.';
      appendMessage('ia', reply);
    })
    .catch(()=> appendMessage('ia','<b>Error al conectar con el bot.</b>'));
  });
});
</script>
