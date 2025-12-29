<template>
  <div>
    <div class="text-h4 font-weight-bold mb-4">Panier</div>

    <v-alert v-if="$route.query.canceled" type="warning" variant="tonal" class="mb-4">
      Paiement annulé.
    </v-alert>

    <v-card rounded="xl" border class="mb-6">
      <v-table>
        <thead>
          <tr>
            <th>Produit</th>
            <th>Taille</th>
            <th>Prix</th>
            <th>Qté</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="it in cart.items" :key="it.key">
            <td class="d-flex align-center ga-3 py-3">
              <v-avatar rounded="lg" size="56" v-if="it.image">
                <v-img :src="it.image" cover />
              </v-avatar>
              <div>
                <div class="font-weight-bold">{{ it.name }}</div>
                <div class="text-caption" style="opacity:.75">#{{ it.product_id }}</div>
              </div>
            </td>
            <td>{{ it.size_label }}</td>
            <td>{{ formatPrice(it.unit_price) }} $</td>
            <td style="max-width:120px">
              <v-text-field
                type="number"
                min="1"
                hide-details
                density="compact"
                v-model.number="it.quantity"
                @update:modelValue="(v) => cart.setQty(it.key, Number(v) || 1)"
              />
            </td>
            <td class="text-right">
              <v-btn variant="text" color="error" @click="cart.remove(it.key)">Retirer</v-btn>
            </td>
          </tr>
        </tbody>
      </v-table>

      <v-divider />

      <div class="pa-4 d-flex align-center justify-space-between">
        <div class="text-h6 font-weight-bold">Total</div>
        <div class="text-h6 font-weight-bold">{{ formatPrice(cart.total) }} $</div>
      </div>
    </v-card>

    <div class="d-flex ga-3">
      <v-btn variant="tonal" to="/catalog">Continuer</v-btn>
      <v-btn color="primary" :disabled="!cart.items.length" @click="checkout">Payer avec Stripe</v-btn>
      <v-btn variant="text" color="error" :disabled="!cart.items.length" @click="cart.clear">Vider</v-btn>
    </div>
  </div>
</template>

<script setup>
import api from '../services/api'
import { useCartStore } from '../stores/cart'

const cart = useCartStore()

async function checkout() {
  const payload = {
    items: cart.items.map(i => ({
      product_id: i.product_id,
      size_id: i.size_id ?? i.size?.id,
      quantity: i.quantity,
    }))
  }
  const { data } = await api.post('/checkout/session', payload)
  window.location.href = data.checkout_url
}

function formatPrice(v) {
  return Number(v).toFixed(2)
}
</script>
