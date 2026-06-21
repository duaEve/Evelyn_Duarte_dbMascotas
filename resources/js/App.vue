<template>
  <div class="neu-container">
    <h1 style="text-align: center; margin-bottom: 30px;">🐾 Sistema de Gestión - Mascotas DB</h1>

    <div class="neu-card">
      <h3 style="margin-top: 0; color: var(--accent-color);">📋 Registrar Nueva Mascota</h3>
      <form @submit.prevent="guardarMascota">
        
        <label style="font-weight: bold; display: block; margin-bottom: 5px;">Nombre de la Mascota:</label>
        <input v-model="nuevaMascota.nombre_mascota" type="text" class="neu-input" placeholder="Ej. Firulais" required>

        <label style="font-weight: bold; display: block; margin-bottom: 5px;">Edad (en años):</label>
        <input v-model="nuevaMascota.edad" type="number" class="neu-input" placeholder="Ej. 3" min="0" required>

        <label style="font-weight: bold; display: block; margin-bottom: 5px;">Especie:</label>
        <select v-model="nuevaMascota.id_especie" class="neu-input" required>
          <option value="" disabled selected>Selecciona la especie...</option>
          <option v-for="esp in especies" :key="esp.id" :value="esp.id">
            {{ esp.nombre_especie }}
          </option>
        </select>

        <button type="submit" class="neu-btn">💾 Guardar en Mascotas DB</button>
      </form>
    </div>

    <div class="neu-card">
      <h3 style="margin-top: 0; color: var(--text-color);">📋 Mascotas Registradas en el Sistema</h3>
      <table class="neu-table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Especie</th>
            <th style="text-align: center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="mascota in mascotas" :key="mascota.id">
            <td>{{ mascota.nombre_mascota }}</td>
            <td>{{ mascota.edad }} años</td>
            <td>
              <span v-if="mascota.especie" style="background: #cbd5e1; padding: 4px 8px; border-radius: 5px; font-size: 0.9em;">
                {{ mascota.especie.nombre_especie }}
              </span>
              <span v-else style="color: #94a3b8; font-style: italic;">Sin especie</span>
            </td>
            <td style="text-align: center;">
              <button @click="eliminarMascota(mascota.id)" class="neu-btn neu-btn-danger">🗑️ Eliminar</button>
            </td>
          </tr>
          <tr v-if="mascotas.length === 0">
            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 20px;">
              No hay mascotas registradas en mascotas_db todavía.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// --- ESTADOS DE LA APLICACIÓN ---
const mascotas = ref([]);
const especies = ref([]);
const nuevaMascota = ref({
  nombre_mascota: '',
  edad: '',
  id_especie: ''
});

// URL de la API de tu servidor Laravel local
const API_URL = 'http://127.0.0.1:8000/api';

// --- FUNCIONES ---

// 1. Cargar datos desde la API al abrir la página
const cargarDatos = async () => {
  try {
    // Petición a MascotaController
    const resMascotas = await axios.get(`${API_URL}/mascotas`);
    mascotas.value = resMascotas.data;

    // Petición a EspecieController
    const resEspecies = await axios.get(`${API_URL}/especies`);
    especies.value = resEspecies.data;
  } catch (error) {
    console.error("Error al conectar con la API de Laravel:", error);
  }
};

// 2. Guardar una mascota en la base de datos
const guardarMascota = async () => {
  try {
    // Enviamos los datos al método store de MascotaController
    const res = await axios.post(`${API_URL}/mascotas`, nuevaMascota.value);
    
    // Agregamos la nueva mascota directamente a la tabla para que se vea al instante
    mascotas.value.push(res.data);
    
    // Limpiamos los campos del formulario
    nuevaMascota.value = { nombre_mascota: '', edad: '', id_especie: '' };
    alert("¡Mascota guardada con éxito en mascotas_db!");
  } catch (error) {
    console.error(error);
    alert("Hubo un error al guardar. Verifica que los controladores estén corriendo.");
  }
};

// 3. Eliminar una mascota de la base de datos
const eliminarMascota = async (id) => {
  if (confirm("¿Estás seguro de que deseas eliminar esta mascota de la base de datos?")) {
    try {
      // Enviamos la petición de borrado al método destroy de MascotaController
      await axios.delete(`${API_URL}/mascotas/${id}`);
      
      // La quitamos de la lista visual sin tener que recargar la página
      mascotas.value = mascotas.value.filter(m => m.id !== id);
    } catch (error) {
      alert("No se pudo eliminar la mascota.");
    }
  }
};

// Disparar la carga de datos automática cuando la pantalla termine de cargarse
onMounted(cargarDatos);
</script>