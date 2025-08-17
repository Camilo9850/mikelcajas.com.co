@extends('web.plantilla')

@section('contenido')
<div class="container" style="max-width:600px;margin:40px auto;">
    <h2 class="text-center mb-4" style="font-weight:700;">Chat IA - Asistente Virtual 🤖</h2>
    
    <div id="chat-box" style="
        background:#f9fafb;
        border-radius:12px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
        padding:20px;
        min-height:240px;
        max-height:450px;
        overflow-y:auto;
        transition: all 0.3s;
    "></div>
    
    <form id="chat-form" style="display:flex;gap:8px;margin-top:12px;">
        <input type="text" id="mensaje" name="mensaje" class="form-control" placeholder="Escribe tu mensaje..." autocomplete="off" required style="
            flex:1;
            border-radius:25px 0 0 25px;
            padding:10px 16px;
            border:1.5px solid #e53e3e;
        ">
        <button type="submit" class="btn btn-danger" style="
            border-radius:0 25px 25px 0;
            padding:10px 20px;
            font-weight:600;
            box-shadow:0 2px 8px rgba(0,0,0,0.12);
            transition:all 0.25s;
        ">Enviar</button>
    </form>
</div>

<script>
const chatBox = document.getElementById('chat-box');
const chatForm = document.getElementById('chat-form');
const mensajeInput = document.getElementById('mensaje');

// Función para agregar mensaje con animación
function appendMessage(role, text) {
    const div = document.createElement('div');
    div.style.margin = '10px 0';
    div.style.display = 'flex';
    div.style.justifyContent = role==='user' ? 'flex-end' : 'flex-start';
    
    const span = document.createElement('span');
    span.innerHTML = text;
    span.style.background = role==='user' ? '#e53e3e' : '#fff';
    span.style.color = role==='user' ? '#fff' : '#111';
    span.style.padding = '10px 16px';
    span.style.borderRadius = '18px';
    span.style.maxWidth = '80%';
    span.style.wordBreak = 'break-word';
    span.style.boxShadow = role==='user' ? '0 2px 8px rgba(229,62,62,0.3)' : '0 2px 8px rgba(0,0,0,0.05)';
    span.style.opacity = 0;
    span.style.transform = 'translateY(20px)';
    span.style.transition = 'all 0.4s ease';

    div.appendChild(span);
    chatBox.appendChild(div);

    // Animación
    setTimeout(()=>{
        span.style.opacity = 1;
        span.style.transform = 'translateY(0)';
        chatBox.scrollTop = chatBox.scrollHeight;
    },50);
}

// Mensaje de bienvenida con efecto "typing"
function welcomeMessage() {
    const mensaje = `<b>Hola! 👋 Soy tu asistente virtual.</b><br>¿En qué te puedo ayudar?<br><br>
<b>Menú de opciones:</b><br>
1. Consultar productos<br>
2. Preguntar por precios<br>
3. Estado de pedido<br>
4. Hablar con un asesor<br>
5. ¿Cómo comprar?<br>
<i>Responde con el número de la opción que deseas.</i>`;
    
    let index = 0;
    const interval = setInterval(()=>{
        if(index >= mensaje.length){
            clearInterval(interval);
            return;
        }
        appendMessage('ia', mensaje.slice(0, index+1));
        index++;
    },5);
}

// Inicializar mensaje de bienvenida
window.addEventListener('DOMContentLoaded', function() {
    welcomeMessage();
});

// Enviar mensaje
chatForm.addEventListener('submit', function(e){
    e.preventDefault();
    const mensaje = mensajeInput.value.trim();
    if(!mensaje) return;
    appendMessage('user', mensaje);
    mensajeInput.value = '';

    fetch('/chatgpt',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({mensaje})
    })
    .then(res=>res.json())
    .then(data=>{
        let respuesta = data.choices && data.choices[0] && data.choices[0].message && data.choices[0].message.content 
                        ? data.choices[0].message.content 
                        : 'Sin respuesta de la IA.';
        appendMessage('ia', respuesta);
    })
    .catch(()=> appendMessage('ia','<b>¡Ups! Error al conectar con la IA.</b>'));
});
</script>
@endsection
