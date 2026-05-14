<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    fornecedores: Array
})

function apagarFornecedor(id) {
    if (confirm('Tens a certeza que queres apagar este fornecedor?')) {
        router.delete(`/fornecedores/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Fornecedores</h1>

                <Link
                    href="/fornecedores/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    + Novo Fornecedor
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">NIF</th>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Telefone</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="f in fornecedores"
                            :key="f.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3">{{ f.nif }}</td>
                            <td class="p-3">{{ f.nome }}</td>
                            <td class="p-3">{{ f.telefone }}</td>
                            <td class="p-3">{{ f.email }}</td>

                            <td class="p-3 flex gap-3">
                                <Link
                                    :href="`/fornecedores/${f.id}/edit`"
                                    class="text-blue-600 hover:underline"
                                >
                                    Editar
                                </Link>

                                <button
                                    @click="apagarFornecedor(f.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="fornecedores.length === 0" class="p-6 text-center text-gray-400">
                    Sem fornecedores...
                </div>
            </div>
        </div>
    </AppLayout>
</template>