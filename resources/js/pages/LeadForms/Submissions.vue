<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    form: Object,
    submissions: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Submissões</h1>
                    <p class="text-gray-500">
                        {{ form.name }}
                    </p>
                </div>

                <Link href="/lead-forms" class="text-blue-600 hover:underline">
                    Voltar
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Empresa</th>
                            <th class="p-3">IP</th>
                            <th class="p-3">Negócio</th>
                            <th class="p-3">Data</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="submission in submissions"
                            :key="submission.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3">
                                {{ submission.data?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ submission.data?.email ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ submission.data?.company ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ submission.ip ?? '-' }}
                            </td>

                            <td class="p-3">
                                <Link
                                    v-if="submission.deal"
                                    :href="`/deals/${submission.deal.id}`"
                                    class="text-blue-600 hover:underline"
                                >
                                    {{ submission.deal.title }}
                                </Link>

                                <span v-else>-</span>
                            </td>

                            <td class="p-3">
                                {{ submission.created_at }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="submissions.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem submissões.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
