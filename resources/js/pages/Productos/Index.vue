<template>
    <h3>holaaa</h3>
<a href="/productos/create" class="btn">Nuevo Product</a>

<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Accion</th>
        </tr>
    </thead>
    <tbody>
        <tr v-for = "p in productos" :key = "p.id">
            <td>{{ p.id }}</td>
            <td>{{ p.nombre }}</td>
            <td>{{ p.precio }}</td>
            <td>{{ p.stock }}</td>
            <td>
                <a :href="`/productos/${p.id}/edit`">Editar</a>

                <button @click="eliminar(p.id)" >Eliminar</button>
            </td>
        </tr>
    </tbody>
</table>

</template>


<script setup>
import {router} from '@inertiajs/vue3'

const props = defineProps({
    productos : Array
})

const eliminar = (id) =>{
    if(confirm ("Desea eliminar este producto ?")){
        router.delete(`/productos/${id}`)
    }
}

</script>