<template>
  <div class="p-4 bg-gray-100 h-screen flex flex-col">
    <h1 class="text-2xl font-bold mb-4">🤖 ChatBot Clima</h1>

    <!-- Ventana de mensajes -->
    <div class="flex-1 bg-white p-4 shadow rounded overflow-y-auto">
      <div v-for="(msg, i) in messages" :key="i" class="mb-2">
        <strong>{{ msg.from }}:</strong> {{ msg.text }}
      </div>
    </div>

    <!-- Input para escribir -->
    <form @submit.prevent="sendMessage" class="mt-4 flex">
      <input
        v-model="newMessage"
        class="flex-1 border rounded p-2"
        placeholder="Escribe tu mensaje..."
      />
      <button
        class="ml-2 bg-blue-500 text-white px-4 py-2 rounded"
        type="submit"
      >
        Enviar
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const messages = ref([
  { from: 'Bot', text: '👋 Bienvenido, soy tu asistente. ¿Qué quieres saber del clima?' }
])
const newMessage = ref('')

async function sendMessage() {
  if (!newMessage.value) return

  messages.value.push({ from: 'Tú', text: newMessage.value })

  try {
    const res = await fetch('/api/chat', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: newMessage.value }),
    })

    if (!res.ok) throw new Error('Error en la API')
    const data = await res.json()

    messages.value.push({ from: 'Bot', text: data.reply })
  } catch (e) {
    messages.value.push({ from: 'Bot', text: '⚠️ Error al conectar con el servidor.' })
  }

  newMessage.value = ''
}
</script>
<!-- # cGFuZ29saW4= -->