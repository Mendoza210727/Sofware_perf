<template>
    <div>
        <h4>{{ producto?.id ?'Editar Producto' : 'Nuevo Producto' }}</h4>
    </div>

    <form @submit.prevent="enviar">
        <div>
            <label class="ml-2">nombre</label>
            <input v-model="nombre" type="text">
        </div>
        <div>
            <label class="ml-2">precio</label>
            <input v-model="precio" type="text">
        </div>
        <div>
            <label class="ml-2">Stock</label>
            <input v-model="stock"  type="text">
        </div>
         <button type="submit">Guardar</button>
    </form>

</template>



<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    producto: Object
})

const nombre = ref(props.producto?.nombre || '')
const precio = ref(props.producto?.precio || 0)
const stock = ref(props.producto?.stock || 0)

const enviar = () => {
    if(props.producto?.id){
        // Actualizar producto
        router.put(`/productos/${props.producto.id}`, {
            nombre: nombre.value,
            precio: precio.value,
            stock: stock.value
        })
    } else {
        // Crear producto
        router.post('/productos', {
            nombre: nombre.value,
            precio: precio.value,
            stock: stock.value
        })
    }
}

</script>