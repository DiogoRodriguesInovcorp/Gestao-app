<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    propostas: Array
})

function converter(id) {
    if (confirm('Converter esta proposta em encomenda?')) {
        router.post(`/propostas/${id}/converter`)
    }
}

function apagar(id) {
    if (confirm('Apagar proposta?')) {
        router.delete(`/propostas/${id}`)
    }
}
</script>

<template>
<AppLayout>

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Propostas</h1>

            <Link
                href="/propostas/create"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg"
            >
                + Nova Proposta
            </Link>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Nº</th>
                        <th class="p-3">Data</th>
                        <th class="p-3">Cliente</th>
                        <th class="p-3">Validade</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="p in propostas" :key="p.id" class="border-t hover:bg-gray-50">
                        <td class="p-3">{{ p.numero }}</td>
                        <td class="p-3">{{ p.data_proposta }}</td>
                        <td class="p-3">{{ p.cliente }}</td>
                        <td class="p-3">{{ p.validade }}</td>
                        <td class="p-3 font-medium">€ {{ p.valor_total }}</td>

                        <td class="p-3">
                            <span
                                class="px-2 py-1 text-xs rounded"
                                :class="p.estado === 'fechado' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'"
                            >
                                {{ p.estado }}
                            </span>
                        </td>

                        <td class="p-3 gap-2 flex">

                            <button
                                @click="converter(p.id)" class="text-green-600 hover:underline">
                                Converter
                            </button>

                            <button @click="apagar(p.id)" class="text-red-600">
                                Apagar
                            </button>

                            <a
                                :href="`/propostas/${p.id}/pdf`" class="text-blue-600">
                                PDF
                            </a>

                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

</AppLayout>
</template>
