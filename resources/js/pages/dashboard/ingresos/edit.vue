<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

interface Servicio {
    id: number;
    nombre: string;
    precio: number;
}

interface Ingreso {
    id: number;
    id_servicio: number;
    monto_total: number;
    estado: string;
}

const props = defineProps<{
    ingreso: Ingreso;
    servicios: Servicio[];
}>();

const form = useForm({
    id_servicio: props.ingreso.id_servicio,
    monto_total: props.ingreso.monto_total,
    estado: props.ingreso.estado,
});

// Autocalcula el precio si decide cambiar de servicio en la edición
const onServicioChange = (event: Event) => {
    const servicioId = (event.target as HTMLSelectElement).value;
    const selectedServicio = props.servicios.find(s => s.id === Number(servicioId));
    
    if (selectedServicio) {
        form.monto_total = selectedServicio.precio.toString() as any;
    }
};

const submit = () => {
    form.put(`/ingresos/${props.ingreso.id}`);
};
</script>

<template>
    <Head :title="`Editar Ingreso #${ingreso.id}`" />

    <AppLayout>
        <div class="p-6 max-w-2xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Editar Ingreso #{{ ingreso.id }}</h1>
                <Link href="/ingresos" class="text-sm text-blue-600 hover:underline">Volver</Link>
            </div>

            <form @submit.prevent="submit" class="bg-white dark:bg-zinc-900 p-6 rounded-lg border border-sidebar-border space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Servicio Asociado</label>
                    <select 
                        v-model="form.id_servicio" 
                        @change="onServicioChange"
                        class="w-full rounded-md border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-2 text-sm text-gray-900 dark:text-gray-100"
                        required
                    >
                        <option value="" disabled>Seleccione un servicio</option>
                        <option v-for="servicio in servicios" :key="servicio.id" :value="servicio.id">
                            {{ servicio.nombre }} - ${{ servicio.precio }}
                        </option>
                    </select>
                    <span v-if="form.errors.id_servicio" class="text-xs text-red-500 mt-1 block">{{ form.errors.id_servicio }}</span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Monto Total ($)</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        v-model="form.monto_total" 
                        class="w-full rounded-md border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-2 text-sm text-gray-900 dark:text-gray-100"
                        required 
                    />
                    <span v-if="form.errors.monto_total" class="text-xs text-red-500 mt-1 block">{{ form.errors.monto_total }}</span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                    <select 
                        v-model="form.estado" 
                        class="w-full rounded-md border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-2 text-sm text-gray-900 dark:text-gray-100"
                        required
                    >
                        <option value="Pagado">Pagado</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                    <span v-if="form.errors.estado" class="text-xs text-red-500 mt-1 block">{{ form.errors.estado }}</span>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <Link href="/ingresos" class="px-4 py-2 border rounded-md text-sm text-gray-700 dark:text-gray-300">Cancelar</Link>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700 transition" :disabled="form.processing">
                        Actualizar Ingreso
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>