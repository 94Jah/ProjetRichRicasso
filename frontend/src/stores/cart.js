import { defineStore } from 'pinia'

function load() {
  try { return JSON.parse(localStorage.getItem('rr_cart') || '[]') } catch { return [] }
}

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: load()
  }),
  getters: {
    count: (s) => s.items.reduce((n, it) => n + it.quantity, 0),
    total: (s) => s.items.reduce((sum, it) => sum + it.unit_price * it.quantity, 0)
  },
  actions: {
    persist() { localStorage.setItem('rr_cart', JSON.stringify(this.items)) },
    add(product, size) {
      const key = `${product.id}:${size.id}`
      const found = this.items.find(i => i.key === key)
      if (found) found.quantity += 1
      else this.items.push({
        key,
        product_id: product.id,
        name: product.name,
        unit_price: Number(product.price),
        size_id: size.id,
        size_label: size.label,
        quantity: 1,
        image: product.public_image_url || null,
      })
      this.persist()
    },
    setQty(key, qty) {
      const it = this.items.find(i => i.key === key)
      if (!it) return
      it.quantity = Math.max(1, qty)
      this.persist()
    },
    remove(key) {
      this.items = this.items.filter(i => i.key !== key)
      this.persist()
    },
    clear() {
      this.items = []
      this.persist()
    }
  }
})
