<template>
  <div v-if="data">
    <v-row dense>
      <v-col cols="12" md="6">
        <v-sheet rounded="xl" border class="overflow-hidden">
          <v-carousel v-if="data.images_full?.length" height="380" hide-delimiters>
            <v-carousel-item v-for="(src, idx) in data.images_full" :key="idx">
              <v-img :src="src" height="380" cover />
            </v-carousel-item>
          </v-carousel>
        </v-sheet>
      </v-col>

      <v-col cols="12" md="6">
        <div class="text-h4 font-weight-bold mb-2">{{ data.product.name }}</div>
        <div class="text-subtitle-1 mb-4" style="opacity:.85">{{ data.product.description }}</div>
        <div class="text-h6 font-weight-bold mb-2">{{ formatPrice(data.product.price) }} $</div>
        <div class="mb-6" style="opacity:.85">{{ data.product.type === 'tie' ? 'Cravate' : 'Chemise' }}</div>

        <v-select
          v-model="selectedSize"
          label="Taille"
          :items="data.sizes"
          item-title="label"
          return-object
          :item-props="(it) => ({ subtitle: `${it.quantity} dispo` })"
        />

        <v-btn color="primary" class="mt-4" :disabled="!selectedSize || selectedSize.quantity <= 0" @click="addToCart">
          Ajouter au panier
        </v-btn>

        <div v-if="added" class="mt-3 text-success d-flex align-center ga-2">
          <v-icon icon="check" /> Ajouté !
        </div>
      </v-col>
    </v-row>
  </div>

  <div v-else class="text-center py-10" style="opacity:.8">Chargement…</div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import api from '../services/api'
import { useCartStore } from '../stores/cart'

const props = defineProps({ id: String })
const cart = useCartStore()

const sizesUi = computed(() => {
  if (!data.value) return []

 
  if (data.value.product?.type === 'tie') {
    return [{
      value: 'TU',
      label: 'TU (Taille unique)',
      quantity: 999 
    }]
  }

  return (data.value.sizes ?? []).map(s => ({
    ...s,
    label: s.label ?? String(s.value ?? s.size ?? s) 
  }))
})

const data = ref(null)
const selectedSize = ref(null)
const added = ref(false)

onMounted(async () => {
  const { data: res } = await api.get(`/products/${props.id}`)
  data.value = res

  if (data.value?.product?.type === 'tie') {
    const tu = data.value.sizes?.find(s => s.label === 'TU') ?? data.value.sizes?.[0] ?? null
    selectedSize.value = tu
  }
})

function addToCart() {
  if (!data.value || !selectedSize.value) return
  cart.add(data.value.product, selectedSize.value)
  added.value = true
  setTimeout(() => (added.value = false), 1200)
}

function formatPrice(v) {
  return Number(v).toFixed(2)
}
</script>
