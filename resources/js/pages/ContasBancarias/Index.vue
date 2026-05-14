<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    contas: Array
})

function apagar(id) {
    if (confirm('Apagar conta bancária?')) {
        router.delete(`/contas-bancarias/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Contas Bancárias</h1>

                <Link href="/contas-bancarias/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    + Nova Conta
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Banco</th>
                            <th class="p-3">IBAN</th>
                            <th class="p-3">BIC</th>
                            <th class="p-3">Saldo Inicial</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="conta in contas" :key="conta.id" class="border-t hover:bg-gray-50">
                            <td class="p-3 font-medium">{{ conta.banco }}</td>
                            <td class="p-3">{{ conta.iban }}</td>
                            <td class="p-3">{{ conta.bic ?? '-' }}</td>
                            <td class="p-3">€ {{ conta.saldo_inicial }}</td>

                            <td class="p-3">
                                <span
                                    class="px-2 py-1 text-xs rounded"
                                    :class="conta.ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                >
                                    {{ conta.ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </td>

                            <td class="p-3 flex gap-3">
                                <Link :href="`/contas-bancarias/${conta.id}/edit`" class="text-blue-600 hover:underline">
                                    Editar
                                </Link>

                                <button @click="apagar(conta.id)" class="text-red-600 hover:underline">
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="contas.length === 0" class="p-6 text-center text-gray-400">
                    Sem contas bancárias.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
