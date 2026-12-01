<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

interface Servicio {
    nombre: string;
}

interface Ingreso {
    id: number;
    estado: string;
    monto_total: number;
    servicio?: Servicio;
}

defineProps<{
    ingresos: Ingreso[];
    balanceTotal: number;
    pendientesTotal: number;
    pendientesCantidad: number;
}>();

const eliminarIngreso = (id: number) => {
    if (confirm('¿Estás seguro de que deseas eliminar este ingreso?')) {
        router.delete(`/ingresos/${id}`);
    }
};
</script>

<template>
    <Head title="Gestión de Ingresos" />

    <AppLayout>
        <div class="p-6 space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Balance de Ingresos</h1>
                <Link href="/ingresos/create" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Registrar Ingreso
                </Link>
            </div>

            <!-- Tarjetas de Balance -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Balance Pagado -->
                <div class="p-6 rounded-xl bg-blue-600 text-white shadow-md flex flex-col gap-1">
                    <span class="text-sm uppercase tracking-wider opacity-80">Balance Total (Pagados)</span>
                    <span class="text-4xl font-extrabold">${{ balanceTotal }}</span>
                </div>

                <!-- Resumen Pendientes -->
                <div class="p-6 rounded-xl bg-amber-600 text-white shadow-md flex flex-col gap-1">
                    <span class="text-sm uppercase tracking-wider opacity-80">Pendientes de Cobro</span>
                    <div class="flex items-baseline gap-3">
                        <span class="text-4xl font-extrabold">${{ pendientesTotal }}</span>
                        <span class="text-sm font-medium bg-amber-700/60 px-2 py-0.5 rounded-full">
                            {{ pendientesCantidad }} pendiente(s)
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tabla de Ingresos -->
            <div class="overflow-x-auto rounded-lg border border-sidebar-border bg-white dark:bg-zinc-900 shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-sidebar-border text-xs font-semibold text-gray-500 uppercase bg-gray-50 dark:bg-zinc-950">
                            <th class="p-4">ID</th>
                            <th class="p-4">Servicio</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4 text-right">Monto Total</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sidebar-border/40 text-sm">
                        <tr v-for="ingreso in ingresos" :key="ingreso.id" class="hover:bg-gray-50 dark:hover:bg-zinc-800/50 transition">
                            <td class="p-4 font-mono text-xs">#{{ ingreso.id }}</td>
                            <td class="p-4 font-medium">{{ ingreso.servicio?.nombre || 'Servicio #' + ingreso.id }}</td>
                            <td class="p-4">
                                <span 
                                    class="px-2 py-1 text-xs rounded font-medium"
                                    :class="{
                                        'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400': ingreso.estado === 'Pagado',
                                        'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400': ingreso.estado === 'Pendiente',
                                        'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400': ingreso.estado === 'Cancelado',
                                    }"
                                >
                                    {{ ingreso.estado }}
                                </span>
                            </td>
                            <td class="p-4 text-right font-semibold text-green-600">${{ ingreso.monto_total }}</td>
                            <td class="p-4 text-center space-x-2">
                                <Link :href="`/ingresos/${ingreso.id}/edit`" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">
                                    Editar
                                </Link>
                                <button @click="eliminarIngreso(ingreso.id)" class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                        <tr v-if="ingresos.length === 0">
                            <td colspan="5" class="p-6 text-center text-gray-500">No hay ingresos registrados todavía.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>