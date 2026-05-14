<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    encomendas: Array
})

function converterFornecedores(id) {
    if (confirm('Converter esta encomenda em encomendas fornecedor?')) {
        router.post(`/encomendas/${id}/converter-fornecedores`, {}, {
            onSuccess: () => {
                alert('Encomendas fornecedor criadas com sucesso.')
            },
            onError: (errors) => {
                alert(Object.values(errors)[0] ?? 'Erro ao converter.')
            },
        })
    }
}

function apagar(id) {
    if (confirm('Apagar encomenda?')) {
        router.delete(`/encomendas/${id}`)
    }
}
</script>

<template>
<AppLayout>

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Encomendas</h1>

            <Link
                href="/encomendas/create"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg"
            >
                + Nova Encomenda
            </Link>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Nº</th>
                        <th class="p-3">Data</th>
                        <th class="p-3">Cliente</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="e in encomendas" :key="e.id" class="border-t hover:bg-gray-50">
                        <td class="p-3">{{ e.numero }}</td>
                        <td class="p-3">{{ e.data }}</td>
                        <td class="p-3">{{ e.cliente }}</td>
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

                        <td class="p-3 gap-2 flex">

                            <a
                                :href="`/encomendas/${e.id}/pdf`" class="text-blue-600 hover:underline">
                                PDF
                            </a>

                            <button
                                @click="converterFornecedores(e.id)" class="text-green-600 hover:underline">
                                Converter Fornecedor
                            </button>

                            <button @click="apagar(e.id)" class="text-red-600">
                                Apagar
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

</AppLayout>
</template>
