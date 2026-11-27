import axios from 'axios'

const api = axios.create({
    baseURL: 'http://autoprompt-api.test/api', //api backend
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    },
})

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token')

    if (token && config.headers) {
        config.headers.Authorization = `Bearer ${token}`
    }

    return config
})

export default api

    