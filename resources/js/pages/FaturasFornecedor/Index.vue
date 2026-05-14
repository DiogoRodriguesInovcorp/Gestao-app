<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    faturas: Array
})

function apagar(id) {
    if (confirm('Apagar fatura?')) {
        router.delete(`/faturas-fornecedor/${id}`)
    }
}
</script>

<template>
<AppLayout>

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Faturas de Fornecedor</h1>

        <Link href="/faturas-fornecedor/create"
              class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + Nova Fatura
        </Link>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Data</th>
                    <th class="p-3">Número</th>
                    <th class="p-3">Fornecedor</th>
                    <th class="p-3">Valor</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3">Ações</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="f in faturas" :key="f.id" class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ f.data_fatura }}</td>
                    <td class="p-3">{{ f.numero }}</td>
                    <td class="p-3">{{ f.fornecedor?.nome }}</td>
                    <td class="p-3 font-medium">€ {{ f.valor_total }}</td>

                    <td class="p-3">
                        <span
                            class="px-2 py-1 text-xs rounded"
                            :class="f.estado === 'paga'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700'"
                        >
                            {{ f.estado }}
                        </span>
                    </td>

                    <td class="p-3 flex gap-3">

                        <Link
                            :href="`/faturas-fornecedor/${f.id}/edit`" class="text-blue-600 hover:underline">
                            Editar
                        </Link>
                        
                        <button @click="apagar(f.id)" class="text-red-600">
                            Apagar
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-if="faturas.length === 0" class="p-6 text-center text-gray-400">
            Sem faturas ainda.
        </div>

    </div>

</div>

</AppLayout>
</template>
