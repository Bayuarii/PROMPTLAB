import { defineStore } from 'pinia'
import api from '@/services/api'

    interface User {
        id: number
        name: string
        email: string
    }

export const useAuthStore = defineStore ('auth', {
    state: () => ({
        user: null as User | null,
        token: localStorage.getItem('token') || null ,
    }),

    getters: {
        //cek apakah user sudah login
        isAuthenticated: (state) => !!state.token,
    },

    actions: {
        
        async login(email: string, password: string) {
            const res = await api.post('/login', {
                email, 
                password})
            this.token = res.data.data.token
            localStorage.setItem('token', this.token!)
            await this.fetchUser()
        },

        async register(name: string, email: string, password: string, passwordConfirmation: string){
            const res = await api.post('/register', {
                name, 
                email, 
                password,
                password_confirmation: passwordConfirmation})
            this.token = res.data.data.token
            localStorage.setItem('token', this.token!)
            await this.fetchUser()
        },

        async logout() {
            try {
                await api.post('/logout')
            } catch (error) {
                console.error('Logout failed on server', error)
            } finally {
                this.token = null
                this.user = null
                localStorage.removeItem('token')
            }
        },

        async fetchUser() {
            const res = await api.get('/user')
            this.user = res.data.data
        },

        async resetPassword(data: any) {
            const res = await api.post('/reset-password', data)
            return res.data
        },

        async updateProfile(data: { name: string, email: string }) {
            const res = await api.put('/profile', data)
            if (res.data.status === 'success' && this.user) {
                this.user.name = data.name
                this.user.email = data.email
            }
            return res.data
        },

        async updatePassword(data: any) {
            const res = await api.put('/profile/password', data)
            return res.data
        }
    }
})