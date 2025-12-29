import { defineStore } from 'pinia'
import api from '../services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem('rr_token') || '',
    user: JSON.parse(localStorage.getItem('rr_user') || 'null')
  }),
  actions: {
    async login(email, password) {
      const { data } = await api.post('/auth/login', { email, password })
      this.token = data.token
      this.user = data.user
      localStorage.setItem('rr_token', this.token)
      localStorage.setItem('rr_user', JSON.stringify(this.user))
    },
    async register(name, email, password) {
      const { data } = await api.post('/auth/register', { name, email, password })
      this.token = data.token
      this.user = data.user
      localStorage.setItem('rr_token', this.token)
      localStorage.setItem('rr_user', JSON.stringify(this.user))
    },
    logout() {
      this.token = ''
      this.user = null
      localStorage.removeItem('rr_token')
      localStorage.removeItem('rr_user')
    }
  }
})
