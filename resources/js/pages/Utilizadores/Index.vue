<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    utilizadores: Array
})

function apagar(id) {
    if (confirm('Apagar utilizador?')) {
        router.delete(`/utilizadores/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Utilizadores</h1>

                <Link href="/utilizadores/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    + Novo Utilizador
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Telemóvel</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Ações</th>
                            <th class="p-3">Grupo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="u in utilizadores" :key="u.id" class="border-t hover:bg-gray-50">
                            <td class="p-3 font-medium">{{ u.name }}</td>
                            <td class="p-3">{{ u.email }}</td>
                            <td class="p-3">{{ u.telemovel }}</td>
                            <td class="p-3">
                                {{ u.roles?.[0]?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                <span
                                    class="px-2 py-1 text-xs rounded"
                                    :class="u.ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                >
                                    {{ u.ativo ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>

                            <td class="p-3 flex gap-3">
                                <Link :href="`/utilizadores/${u.id}/edit`" class="text-blue-600 hover:underline">
                                    Editar
                                </Link>

                                <button @click="apagar(u.id)" class="text-red-600 hover:underline">
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="utilizadores.length === 0" class="p-6 text-center text-gray-400">
                    Sem utilizadores.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
