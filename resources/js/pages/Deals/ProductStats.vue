<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
    stats: Array,
    filters: Object,
    users: Array,
})

const form = reactive({
    date_from: props.filters?.date_from ?? '',
    date_to: props.filters?.date_to ?? '',
    stage: props.filters?.stage ?? '',
    owner_id: props.filters?.owner_id ?? '',
})

function filtrar() {
    router.get('/deals-product-stats', form, {
        preserveState: true,
        preserveScroll: true,
    })
}

function exportar() {
    const params = new URLSearchParams(form).toString()
    window.location.href = `/deals-product-stats/export?${params}`
}

</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="mb-6">
                <h1 class="text-3xl font-bold">Estatísticas de Produtos</h1>
                <p class="text-gray-500">
                    Produtos mais presentes nos negócios.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <input
                    v-model="form.date_from"
                    type="date"
                    class="border rounded-lg px-3 py-2"
                />

                <input
                    v-model="form.date_to"
                    type="date"
                    class="border rounded-lg px-3 py-2"
                />

                <select v-model="form.stage" class="border rounded-lg px-3 py-2">
                    <option value="">Todos os estados</option>
                    <option value="lead">Lead</option>
                    <option value="proposta">Proposta</option>
                    <option value="negociacao">Negociação</option>
                    <option value="follow_up">Follow Up</option>
                    <option value="ganho">Ganho</option>
                    <option value="perdido">Perdido</option>
                </select>

                <select v-model="form.owner_id" class="border rounded-lg px-3 py-2">
                    <option value="">Todos os responsáveis</option>
                    <option
                        v-for="user in users"
                        :key="user.id"
                        :value="user.id"
                    >
                        {{ user.name }}
                    </option>
                </select>

                <div class="flex gap-2">
                    <button
                        @click="filtrar"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                    >
                        Filtrar
                    </button>

                    <button
                        @click="exportar"
                        class="border px-4 py-2 rounded-lg"
                    >
                        CSV
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Produto</th>
                            <th class="p-3">Quantidade</th>
                            <th class="p-3">Valor Total</th>
                            <th class="p-3">Nº Negócios</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="item in stats"
                            :key="item.artigo_id + '-' + item.description"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3 font-medium">
                                <Link
                                    v-if="item.artigo_id"
                                    :href="`/deals-product-stats/${item.artigo_id}`"
                                    class="text-blue-600 hover:underline"
                                >
                                    {{ item.artigo?.nome ?? item.description ?? 'Produto manual' }}
                                </Link>

                                <span v-else>
                                    {{ item.description ?? 'Produto manual' }}
                                </span>
                            </td>

                            <td class="p-3">
                                {{ item.total_quantity }}
                            </td>

                            <td class="p-3 font-bold text-blue-600">
                                €{{ Number(item.total_value).toFixed(2) }}
                            </td>

                            <td class="p-3">
                                {{ item.deals_count }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="stats.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem produtos associados a negócios.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
