# Diagrama de flujo del Chatbot

```
[Inicio]
  ↓
Bot: "¡Hola! 👋 Soy tu asistente virtual. ¿En qué puedo ayudarte?"
  ↓
[Menú de opciones]
1. Consultar productos
2. Preguntar por precios
3. Estado de pedido
4. Hablar con un asesor
  ↓
┌───────────────┬──────────────────────┬──────────────────────┬────────────────────────────┐
│ Opción 1      │ Opción 2             │ Opción 3             │ Opción 4                   │
│ Consultar     │ Preguntar por precios│ Estado de pedido     │ Hablar con asesor          │
│ productos     │                      │                      │                            │
├───────────────┼──────────────────────┼──────────────────────┼────────────────────────────┤
│ Bot: "¿Qué    │ Bot: "Nuestros       │ Bot: "Por favor      │ Bot: "Te conecto con       │
│ categoría te  │ precios están en la  │ ingresa tu número de │ un asesor humano..."       │
│ interesa?"    │ sección de la tienda │ pedido"              │                            │
│ [Lista de     │ online"              │ [Muestra estado o    │ [Fin]                      │
│ productos]    │ [Fin]                │ error]               │                            │
│ [Fin]         │                      │ [Fin]                │                            │
└───────────────┴──────────────────────┴──────────────────────┴────────────────────────────┘
```

Este diagrama describe el flujo principal del chatbot, desde el saludo inicial hasta las respuestas para cada opción del menú.
