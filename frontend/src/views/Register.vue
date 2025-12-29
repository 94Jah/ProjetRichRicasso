<template>
  <v-card rounded="xl" border class="pa-6 mx-auto" style="max-width:520px">
    <div class="text-h5 font-weight-bold mb-4">Inscription</div>
    <v-text-field label="Nom" v-model="name" />
    <v-text-field label="Email" v-model="email" />
    <v-text-field label="Mot de passe" type="password" v-model="password" />
    <v-btn color="primary" class="mt-2" @click="submit">Créer le compte</v-btn>
    <div v-if="err" class="mt-3 text-error">{{ err }}</div>
  </v-card>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()
const name = ref('')
const email = ref('')
const password = ref('')
const err = ref('')

async function submit() {
  err.value = ''
  try {
    await auth.register(name.value, email.value, password.value)
    router.push('/')
  } catch (e) {
    err.value = e?.response?.data?.error || 'Erreur'
  }
}
</script>
