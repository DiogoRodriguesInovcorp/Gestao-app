<script setup>
    import AppLayout from '@/layouts/AppLayout.vue'
    import { Link, router } from '@inertiajs/vue3'

    function apagarCliente(id) {
        if (confirm('Tens a certeza que queres apagar este cliente?')) {
            router.delete(`/clientes/${id}`)
        }
    }

    defineProps({
        clientes: Array
    })
</script>

<template>
    <AppLayout>

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Clientes</h1>
                <p class="text-sm text-gray-500">Lista de clientes</p>
            </div>

            <Link
                href="/clientes/create"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
            >
                + Novo Cliente
            </Link>
        </div>

        <!-- TABELA -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Nº</th>
                        <th class="p-3">NIF</th>
                        <th class="p-3">Nome</th>
                        <th class="p-3">Telefone</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="c in clientes"
                        :key="c.id"
                        class="border-t hover:bg-gray-50 transition"
                    >
                        <td class="p-3">{{ c.numero }}</td>
                        <td class="p-3">{{ c.nif }}</td>
                        <td class="p-3 font-medium">{{ c.nome }}</td>
                        <td class="p-3">{{ c.telefone }}</td>
                        <td class="p-3">{{ c.email }}</td>

                        <td class="p-3">
                            <span
                                class="px-2 py-1 text-xs rounded-full"
                                :class="c.ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                            >
                                {{ c.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="p-3">
                            <Link
                                :href="`/clientes/${c.id}/edit`"
                                class="text-blue-600 hover:underline"
                            >
                                Editar
                            </Link>
                            <button
                                @click="apagarCliente(c.id)"
                                class="text-red-600 hover:underline"
                            >
                                Apagar
                            </button>
                        </td>
                    </tr>
                </tbody>

            </table>

            <!-- VAZIO -->
            <div v-if="clientes.length === 0" class="p-6 text-center text-gray-400">
                Sem clientes ainda
            </div>

        </div>

    </AppLayout>
</template>
