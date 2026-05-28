import axios from 'axios'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api' // URL de tu API de Laravel
})

// Funciones CRUD para consumir la API
export const getProductos = () => api.get('/productos')
export const createProducto = (data) => api.post('/productos', data)
export const updateProducto = (id, data) => api.put(`/productos/${id}`, data)
export const deleteProducto = (id) => api.delete(`/productos/${id}`)