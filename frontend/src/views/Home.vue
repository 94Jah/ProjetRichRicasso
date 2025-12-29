<template>
  <div>
    <v-row class="align-center" dense>
      <v-col cols="12" md="6">
        <div class="text-h3 font-weight-bold mb-3" style="text-shadow:0 0 18px rgba(1,205,254,.35)">
          Vaporwave Couture
        </div>
        <div class="text-body-1 mb-6" style="opacity:.9">
          La maison Rich Ricasso présente sa nouvelle gamme d'été en soie unisexe — inspirée par la culture vaporwave, les tons pastel et le luxe absolu !
        </div>
        <v-btn color="primary" size="large" to="/catalog">Découvrir la collection</v-btn>
      </v-col>

      <v-col cols="12" md="6">
        <v-sheet rounded="xl" border class="overflow-hidden">
          <v-carousel v-if="items.length" height="320" hide-delimiters>
            <v-carousel-item v-for="p in items" :key="p.id">
              <div class="d-flex flex-column fill-height">
                <v-img :src="p.public_image_url" height="260" cover />
                <div class="px-4 py-3 d-flex align-center justify-space-between">
                  <div class="font-weight-bold">{{ p.name }}</div>
                  <v-btn size="small" variant="tonal" :to="`/product/${p.id}`">Voir</v-btn>
                </div>
              </div>
            </v-carousel-item>
          </v-carousel>

          <div v-else class="pa-8 text-center" style="opacity:.8">
            Chargement…
          </div>
        </v-sheet>
      </v-col>
    </v-row>

    <v-divider class="my-8" />

    <div class="text-h5 font-weight-bold mb-4">Pièces phares</div>
    <v-row dense>
      <v-col v-for="p in items" :key="`card-${p.id}`" cols="12" md="4">
        <v-card rounded="xl" border>
          <v-img :src="p.public_image_url" height="180" cover />
          <v-card-title class="font-weight-bold">{{ p.name }}</v-card-title>
          <v-card-subtitle>{{ formatPrice(p.price) }} $ • {{ p.type === 'tie' ? 'Cravate' : 'Chemise' }}</v-card-subtitle>
          <v-card-actions>
            <v-btn color="primary" variant="tonal" :to="`/product/${p.id}`">Voir le produit</v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const items = ref([])

onMounted(async () => {
  const { data } = await api.get('/products/featured?limit=3')
  items.value = data.items || []
})

function formatPrice(v) {
  return Number(v).toFixed(2)
}
</script>
