<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { router } from '@inertiajs/vue3'

defineProps({
    encomendas: Array
})

function apagar(id) {
    if (confirm('Apagar encomenda fornecedor?')) {
        router.delete(`/encomendas-fornecedor/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Encomendas Fornecedor</h1>
                <p class="text-sm text-gray-500">
                    Encomendas agrupadas por fornecedor.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nº</th>
                            <th class="p-3">Data</th>
                            <th class="p-3">Fornecedor</th>
                            <th class="p-3">Encomenda Cliente</th>
                            <th class="p-3">Valor Total</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="e in encomendas" :key="e.id" class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ e.numero }}</td>
                            <td class="p-3">{{ e.data }}</td>
                            <td class="p-3">{{ e.fornecedor }}</td>
                            <td class="p-3">#{{ e.encomenda_cliente }}</td>
                            <td class="p-3 font-medium">€ {{ e.valor_total }}</td>

                            <td class="p-3">
                                <span
                                    class="px-2 py-1 text-xs rounded"
                                    :class="e.estado === 'fechado'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700'"
                                >
                                    {{ e.estado }}
                                </span>
                            </td>

                            <td class="p-3">
                                <button
                                    @click="apagar(e.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="encomendas.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem encomendas fornecedor.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
