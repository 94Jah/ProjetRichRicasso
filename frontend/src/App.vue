<template>
  <v-app>
    <v-app-bar flat color="surface" density="comfortable">
      <v-container class="d-flex align-center justify-space-between">
        <div class="text-h6 font-weight-black" style="letter-spacing:.08em; color:#fffb96;">
          Rich Ricasso
        </div>

        <div class="d-flex align-center ga-2">
          <v-btn variant="text" to="/" prepend-icon="home">Accueil</v-btn>
          <v-btn variant="text" to="/catalog" prepend-icon="store">Catalogue</v-btn>
          <v-btn variant="text" to="/cart" prepend-icon="cart">Panier ({{ cart.count }})</v-btn>

          <v-menu v-if="auth.user">
            <template #activator="{ props }">
              <v-btn v-bind="props" variant="text" prepend-icon="account">{{ auth.user.name }}</v-btn>
            </template>
            <v-list>
              <v-list-item title="Déconnexion" prepend-icon="logout" @click="auth.logout()" />
            </v-list>
          </v-menu>

          <template v-else>
            <v-btn variant="text" to="/login" prepend-icon="login">Connexion</v-btn>
            <v-btn variant="tonal" to="/register">Inscription</v-btn>
          </template>
        </div>
      </v-container>
    </v-app-bar>

    <v-main>
      <v-container class="py-8">
        <router-view />
      </v-container>
    </v-main>

    <v-footer color="surface" class="py-6">
      <v-container class="d-flex align-center justify-space-between flex-wrap ga-3">
        <div class="text-caption">© {{ new Date().getFullYear() }} Rich Ricasso</div>
        <div class="text-caption" style="opacity:.8">SPA Vue + Vuetify • API PHP • Stripe</div>
      </v-container>
    </v-footer>
  </v-app>
</template>

<script setup>
import { useCartStore } from './stores/cart'
import { useAuthStore } from './stores/auth'
const cart = useCartStore()
const auth = useAuthStore()
</script>
