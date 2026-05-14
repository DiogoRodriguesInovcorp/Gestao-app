<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    ordens: Array,
})

function apagar(id) {
    if (confirm('Eliminar ordem de trabalho?')) {
        router.delete(`/ordens-trabalho/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Ordens de Trabalho</h1>
                    <p class="text-sm text-gray-500">
                        Gestão de intervenções e serviços.
                    </p>
                </div>

                <Link
                    href="/ordens-trabalho/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                >
                    Nova Ordem
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Número</th>
                            <th class="p-3">Data</th>
                            <th class="p-3">Cliente</th>
                            <th class="p-3">Técnico</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3 w-32">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="ordem in ordens"
                            :key="ordem.id"
                            class="border-t"
                        >
                            <td class="p-3">{{ ordem.numero }}</td>

                            <td class="p-3">
                                {{ ordem.data }}
                            </td>

                            <td class="p-3">
                                {{ ordem.cliente?.nome }}
                            </td>

                            <td class="p-3">
                                {{ ordem.utilizador?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ ordem.estado }}
                            </td>

                            <td class="p-3">
                                <button
                                    @click="apagar(ordem.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="ordens.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem ordens de trabalho.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
