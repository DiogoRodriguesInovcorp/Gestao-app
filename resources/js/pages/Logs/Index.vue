<script setup>
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    logs: Object
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Logs</h1>
                <p class="text-sm text-gray-500">
                    Histórico de ações realizadas na aplicação.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Data</th>
                            <th class="p-3">Hora</th>
                            <th class="p-3">Utilizador</th>
                            <th class="p-3">Menu</th>
                            <th class="p-3">Ação</th>
                            <th class="p-3">IP</th>
                            <th class="p-3">Dispositivo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="log in logs.data"
                            :key="log.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3">
                                {{ new Date(log.created_at).toLocaleDateString('pt-PT') }}
                            </td>

                            <td class="p-3">
                                {{ new Date(log.created_at).toLocaleTimeString('pt-PT') }}
                            </td>

                            <td class="p-3">
                                {{ log.user?.name ?? 'Sistema' }}
                            </td>

                            <td class="p-3">
                                {{ log.menu }}
                            </td>

                            <td class="p-3">
                                {{ log.acao }}
                            </td>

                            <td class="p-3">
                                {{ log.ip }}
                            </td>

                            <td class="p-3 max-w-xs truncate">
                                {{ log.dispositivo }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="logs.data.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem logs.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
