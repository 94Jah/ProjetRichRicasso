<template>
  <v-card rounded="xl" border class="pa-6 mx-auto" style="max-width:720px">
    <div class="text-h5 font-weight-bold mb-2">Paiement réussi</div>
    <div class="mb-4" style="opacity:.85">Merci ! Nous confirmons votre commande…</div>

    <v-alert v-if="state==='paid'" type="success" variant="tonal" class="mb-4">
      Commande confirmée ✅
    </v-alert>

    <v-alert v-else-if="state==='error'" type="error" variant="tonal" class="mb-4">
      {{ errorMsg }}
    </v-alert>

    <v-btn color="primary" to="/catalog" class="mt-2">Retour au catalogue</v-btn>
  </v-card>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../services/api'
import { useCartStore } from '../stores/cart'

const route = useRoute()
const cart = useCartStore()

const state = ref('loading')
const errorMsg = ref('')

onMounted(async () => {
  const sessionId = route.query.session_id
  if (!sessionId) {
    state.value = 'error'
    errorMsg.value = 'session_id manquant'
    return
  }
  try {
    await api.get('/checkout/confirm', { params: { session_id: sessionId } })
    state.value = 'paid'
    cart.clear()
  } catch (e) {
    state.value = 'error'
    errorMsg.value = e?.response?.data?.error || 'Erreur'
  }
})
</script>
