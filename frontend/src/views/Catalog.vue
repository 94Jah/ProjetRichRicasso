<template>
  <div>
    <div class="text-h4 font-weight-bold mb-4">Catalogue</div>

    <v-card rounded="xl" border class="pa-4 mb-6">
      <v-row dense>
        <v-col cols="12" md="3">
          <v-select label="Type" :items="typeItems" v-model="filters.type" clearable />
        </v-col>
        <v-col cols="12" md="3">
          <v-select label="Couleur" :items="colorItems" v-model="filters.color" clearable item-title="label" item-value="value" />
        </v-col>
        <v-col cols="12" md="3">
          <v-select label="Taille (chemises)" :items="sizeItems" v-model="filters.size_id" clearable item-title="label" item-value="id" />
        </v-col>
        <v-col cols="6" md="1.5">
          <v-text-field label="Min $" type="number" min="0" v-model.number="filters.min_price" />
        </v-col>
        <v-col cols="6" md="1.5">
          <v-text-field label="Max $" type="number" min="0" v-model.number="filters.max_price" />
        </v-col>
        <v-col cols="12" md="1.5" class="d-flex align-end">
          <v-btn color="primary" @click="load">Filtrer</v-btn>
        </v-col>
      </v-row>
    </v-card>

    <v-row dense>
      <v-col v-for="p in products" :key="p.id" cols="12" sm="6" md="4" lg="3">
        <v-card rounded="xl" border>
          <v-img :src="p.public_image_url" height="170" cover />
          <v-card-title class="text-subtitle-1 font-weight-bold">{{ p.name }}</v-card-title>
          <v-card-subtitle>{{ formatPrice(p.price) }} $ • {{ p.type === 'tie' ? 'Cravate' : 'Chemise' }}</v-card-subtitle>
          <v-card-actions>
            <v-btn variant="tonal" color="primary" :to="`/product/${p.id}`">Voir</v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>

    <div v-if="!products.length" class="text-center mt-10" style="opacity:.8">
      Aucun produit trouvé.
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import api from '../services/api'

const products = ref([])

const filters = reactive({
  type: null,
  color: null,
  size_id: null,
  min_price: null,
  max_price: null,
})

const typeItems = [
  { title: 'Cravate', value: 'tie' },
  { title: 'Chemise', value: 'shirt' },
]

const colorItems = [
  { label: 'Rose néon (#ff71ce)', value: '#ff71ce' },
  { label: 'Cyan (#01cdfe)', value: '#01cdfe' },
  { label: 'Vert (#05ffa1)', value: '#05ffa1' },
  { label: 'Violet (#b967ff)', value: '#b967ff' },
  { label: 'Jaune pastel (#fffb96)', value: '#fffb96' },
  { label: 'Violet profond (#3d0066)', value: '#3d0066' },
  { label: 'Corail (#ffb3b3)', value: '#ffb3b3' },
  { label: 'Onyx (#120458)', value: '#120458' },
]

const sizeItems = [
  { id: 2, label: '44' }, { id: 3, label: '46' }, { id: 4, label: '48' }, { id: 5, label: '50' },
  { id: 6, label: '52' }, { id: 7, label: '54' }, { id: 8, label: '56' },
]

onMounted(load)

async function load() {
  // prevent negatives
  if (filters.min_price != null) filters.min_price = Math.max(0, filters.min_price)
  if (filters.max_price != null) filters.max_price = Math.max(0, filters.max_price)

  const params = {}
  for (const [k, v] of Object.entries(filters)) {
    if (v !== null && v !== '') params[k] = v
  }
  const { data } = await api.get('/products', { params })
  products.value = data.items || []
}

function formatPrice(v) {
  return Number(v).toFixed(2)
}
</script>
