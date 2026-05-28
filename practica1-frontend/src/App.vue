<script setup>
import { ref, onMounted } from 'vue'
import { getProductos, createProducto, updateProducto, deleteProducto } from './services/productoService'

// Estados globales de la aplicación
const productos = ref([])
const errorMensaje = ref('')
const exitoMensaje = ref('')
const editando = ref(false)

// Estructura reactiva del formulario (v-model)
const form = ref({
  id: null,
  nombre: '',
  descripcion: '',
  precio: 0,
  stock: 0
})

// 1. READ: Cargar productos desde Laravel al iniciar la página [Usa onMounted]
const cargarProductos = async () => {
  try {
    const response = await getProductos()
    // Guardamos los datos recibidos en nuestro estado reactivo
    productos.value = response.data
  } catch (error) {
    errorMensaje.value = 'Error al conectar con el servidor de Laravel. Revisa que la API esté encendida.'
  }
}

// Limpiar el formulario y apagar el modo edición
const resetForm = () => {
  form.value = { id: null, nombre: '', descripcion: '', precio: 0, stock: 0 }
  editando.value = false
}

// 2. CREATE y UPDATE: Guardar o editar productos sin recargar la página (Modo dual)
const guardarProducto = async () => {
  errorMensaje.value = ''
  exitoMensaje.value = ''
  try {
    if (editando.value) {
      // Si estamos editando, llamamos a la función de actualizar (PUT)
      await updateProducto(form.value.id, form.value)
      exitoMensaje.value = '¡Producto actualizado con éxito! 💕'
    } else {
      // Si no, creamos un nuevo registro (POST)
      await createProducto(form.value)
      exitoMensaje.value = '¡Producto creado con éxito! ✨'
    }
    resetForm()
    await cargarProductos() // Refresca la tabla automáticamente
  } catch (error) {
    errorMensaje.value = 'Ocurrió un error al procesar el producto. Revisa los datos de entrada.'
  }
}

// Pasa los datos de la tabla al formulario para empezar a editar
const iniciarEdicion = (producto) => {
  editando.value = true
  form.value = { ...producto } // Copia los datos para no alterar la tabla antes de guardar
}

// 3. DELETE: Botón eliminar con confirmación nativa en pantalla
const eliminarProducto = async (id) => {
  if (confirm('¿De verdad deseas eliminar este producto? 🎀')) {
    errorMensaje.value = ''
    exitoMensaje.value = ''
    try {
      await deleteProducto(id)
      exitoMensaje.value = 'Producto eliminado correctamente.'
      await cargarProductos() // Refresca la lista
    } catch (error) {
      errorMensaje.value = 'No se pudo eliminar el producto del servidor.'
    }
  }
}

// Ciclo de vida: Ejecuta la carga apenas se monta el componente en el navegador
onMounted(() => {
  cargarProductos()
})
</script>

<template>
  <div class="container">
    <h1>🎀 Administración de Productos 🎀</h1>

    <div v-if="exitoMensaje" class="alert success">{{ exitoMensaje }}</div>
    <div v-if="errorMensaje" class="alert danger">{{ errorMensaje }}</div>

    <div class="card">
      <h2>{{ editando ? 'Editar Producto 📝' : 'Añadir Nuevo Producto 🛍️' }}</h2>
      <form @submit.prevent="guardarProducto">
        <div class="form-group">
          <label>Nombre del Producto:</label>
          <input v-model="form.nombre" type="text" required placeholder="Ej. Vestido Coquette" />
        </div>
        
        <div class="form-group">
          <label>Descripción:</label>
          <textarea v-model="form.descripcion" placeholder="Añade detalles del producto..."></textarea>
        </div>

        <div class="form-items">
          <div class="form-group half">
            <label>Precio ($):</label>
            <input v-model.number="form.precio" type="number" step="0.01" required />
          </div>

          <div class="form-group half">
            <label>Stock disponible:</label>
            <input v-model.number="form.stock" type="number" required />
          </div>
        </div>

        <div class="button-group">
          <button type="submit" class="btn primary">
            {{ editando ? 'Actualizar Cambios' : 'Guardar Producto' }}
          </button>
          <button v-if="editando" type="button" @click="resetForm" class="btn secondary">
            Cancelar
          </button>
        </div>
      </form>
    </div>

    <h2>Catálogo Registrado ✨</h2>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="prod in productos" :key="prod.id">
          <td><strong>{{ prod.id }}</strong></td>
          <td>{{ prod.nombre }}</td>
          <td>{{ prod.descripcion || 'Sin descripción' }}</td>
          <td class="price-tag">${{ prod.precio }}</td>
          <td>{{ prod.stock }} pz</td>
          <td>
            <button @click="iniciarEdicion(prod)" class="btn warning">Editar</button>
            <button @click="eliminarProducto(prod.id)" class="btn danger">Eliminar</button>
          </td>
        </tr>
        <tr v-if="productos.length === 0">
          <td colspan="6" class="empty-state">No hay productos en la base de datos. ¡Agrega el primero! 💕</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
/* Contenedor principal con tipografía más suave */
.container { 
  max-width: 850px; 
  margin: 0 auto; 
  padding: 30px 20px; 
  font-family: 'Poppins', 'Segoe UI', sans-serif; 
  color: #5a4b4f; 
}

/* Títulos principales elegantes */
h1 {
  color: #d46a84;
  text-align: center;
  margin-bottom: 30px;
  font-weight: 600;
  font-size: 28px;
}

h2 {
  color: #e38ea2;
  margin-top: 30px;
  margin-bottom: 15px;
  font-weight: 500;
}

/* Tarjeta del formulario estilo Coqueto/Pastel */
.card { 
  background: #fff5f7; 
  padding: 25px; 
  border-radius: 20px; 
  margin-bottom: 30px; 
  border: 1px solid #fcdde4; 
  box-shadow: 0 8px 25px rgba(243, 182, 196, 0.2);
}

/* Estructura de inputs en fila */
.form-items {
  display: flex;
  gap: 15px;
}

.half {
  flex: 1;
}

.form-group { 
  margin-bottom: 18px; 
}

.form-group label { 
  display: block; 
  margin-bottom: 8px; 
  font-weight: bold; 
  font-size: 14px; 
  color: #aa5c70;
}

/* Cajas de texto redondeadas y delicadas */
.form-group input, .form-group textarea { 
  width: 100%; 
  padding: 12px; 
  border: 1px solid #f7cad5; 
  border-radius: 12px; 
  box-sizing: border-box; 
  background-color: #ffffff;
  color: #5a4b4f;
  font-size: 14px;
  transition: all 0.3s ease;
}

.form-group textarea {
  resize: vertical;
  height: 80px;
}

/* Efecto cuando el usuario escribe en las cajas */
.form-group input:focus, .form-group textarea:focus {
  border-color: #e38ea2;
  outline: none;
  box-shadow: 0 0 8px rgba(227, 142, 162, 0.4);
}

.button-group {
  margin-top: 10px;
}

/* Botones con estilo tierno y redondeado */
.btn { 
  padding: 10px 22px; 
  border: none; 
  border-radius: 14px; 
  cursor: pointer; 
  font-weight: bold; 
  margin-right: 8px; 
  transition: all 0.2s ease;
  font-size: 14px;
}

.btn:hover {
  transform: translateY(-1.5px);
  box-shadow: 0 4px 12px rgba(227, 142, 162, 0.2);
}

/* Botón Guardar / Actualizar (Rosa Coqueto Principal) */
.primary { 
  background-color: #ff8fa3; 
  color: white; 
}
.primary:hover {
  background-color: #ff758f;
}

/* Botón Cancelar (Gris sutil) */
.secondary { 
  background-color: #cbd5e1; 
  color: #475569; 
}
.secondary:hover {
  background-color: #94a3b8;
}

/* Botón Editar (Rosa Claro Pastel) */
.warning { 
  background-color: #fbc4ab; 
  color: #7a3e21; 
}
.warning:hover {
  background-color: #ffb5a7;
}

/* Botón Eliminar (Rojo Pastel Intenso) */
.danger { 
  background-color: #ff4d6d; 
  color: white; 
}
.danger:hover {
  background-color: #cc2a49;
}

/* Tabla de datos minimalista chic */
.table { 
  width: 100%; 
  border-collapse: collapse; 
  margin-top: 10px; 
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(243, 182, 196, 0.1);
}

.table th, .table td { 
  padding: 14px 16px; 
  text-align: left; 
}

.table th { 
  background-color: #ffe5ec; 
  color: #8c3f52;
  font-weight: 600;
  border-bottom: 2px solid #fbc4d2;
}

.table td {
  border-bottom: 1px solid #fff0f3;
  font-size: 14px;
}

.price-tag {
  font-weight: bold;
  color: #ff4d6d;
}

/* Efecto al pasar el mouse por las filas de la tabla */
.table tbody tr:hover {
  background-color: #fff9fa;
}

.empty-state {
  text-align: center; 
  color: #aa5c70; 
  padding: 30px !important;
  font-style: italic;
}

/* Mensajes de Alerta/Notificación bonitos */
.alert { 
  padding: 14px; 
  margin-bottom: 20px; 
  border-radius: 14px; 
  font-weight: 500;
  text-align: center;
  font-size: 14px;
}

.success { 
  background-color: #e8f5e9; 
  color: #2e7d32; 
  border: 1px solid #c8e6c9; 
}

.danger { 
  background-color: #ffe5ec; 
  color: #b7094c; 
  border: 1px solid #ffccd5; 
}
</style>