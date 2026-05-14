<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    roles: Array
})

function apagar(id) {
    if (confirm('Apagar grupo de permissões?')) {
        router.delete(`/permissoes/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Permissões</h1>

                <Link href="/permissoes/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    + Novo Grupo
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Grupo</th>
                            <th class="p-3">Nº Permissões</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="role in roles" :key="role.id" class="border-t hover:bg-gray-50">
                            <td class="p-3 font-medium">{{ role.name }}</td>
                            <td class="p-3">{{ role.permissions.length }}</td>

                            <td class="p-3 flex gap-3">
                                <Link :href="`/permissoes/${role.id}/edit`" class="text-blue-600 hover:underline">
                                    Editar
                                </Link>

                                <button
                                    v-if="role.name !== 'admin'"
                                    @click="apagar(role.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="roles.length === 0" class="p-6 text-center text-gray-400">
                    Sem grupos de permissões.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
