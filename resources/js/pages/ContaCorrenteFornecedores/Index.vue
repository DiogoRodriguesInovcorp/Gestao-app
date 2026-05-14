<script setup>
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    fornecedores: Array
})

function dinheiro(valor) {
    return Number(valor ?? 0).toFixed(2)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Conta Corrente Fornecedores</h1>
                <p class="text-sm text-gray-500">
                    Resumo financeiro por fornecedor.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Fornecedor</th>
                            <th class="p-3">NIF</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Total Faturado</th>
                            <th class="p-3">Total Pago</th>
                            <th class="p-3">Pendente</th>
                            <th class="p-3">Saldo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="fornecedor in fornecedores"
                            :key="fornecedor.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3 font-medium">{{ fornecedor.nome }}</td>
                            <td class="p-3">{{ fornecedor.nif }}</td>
                            <td class="p-3">{{ fornecedor.email }}</td>
                            <td class="p-3">€ {{ dinheiro(fornecedor.total_faturado) }}</td>
                            <td class="p-3">€ {{ dinheiro(fornecedor.total_pago) }}</td>
                            <td class="p-3">€ {{ dinheiro(fornecedor.total_pendente) }}</td>
                            <td class="p-3 font-bold">€ {{ dinheiro(fornecedor.saldo) }}</td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="fornecedores.length === 0" class="p-6 text-center text-gray-400">
                    Sem fornecedores para apresentar.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
