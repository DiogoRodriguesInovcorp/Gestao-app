<script setup>
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    clientes: Array
})

function dinheiro(valor) {
    return Number(valor ?? 0).toFixed(2)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Conta Corrente Clientes</h1>
                <p class="text-sm text-gray-500">
                    Resumo financeiro por cliente.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Cliente</th>
                            <th class="p-3">NIF</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Débito</th>
                            <th class="p-3">Crédito</th>
                            <th class="p-3">Saldo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="cliente in clientes"
                            :key="cliente.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3 font-medium">{{ cliente.nome }}</td>
                            <td class="p-3">{{ cliente.nif }}</td>
                            <td class="p-3">{{ cliente.email }}</td>
                            <td class="p-3">€ {{ dinheiro(cliente.total_debito) }}</td>
                            <td class="p-3">€ {{ dinheiro(cliente.total_credito) }}</td>
                            <td class="p-3 font-bold">€ {{ dinheiro(cliente.saldo) }}</td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="clientes.length === 0" class="p-6 text-center text-gray-400">
                    Sem clientes para apresentar.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
