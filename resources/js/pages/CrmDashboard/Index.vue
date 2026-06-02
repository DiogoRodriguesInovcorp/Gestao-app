<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Briefcase, Euro, TrendingUp, Bot } from 'lucide-vue-next'

defineProps({
    stats: Object,
    stages: Object,
    attentionDeals: Array,
})

function money(value) {
    return '€' + Number(value || 0).toFixed(2)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">CRM Dashboard</h1>
                <p class="text-gray-500">
                    Visão geral comercial do workspace ativo.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Briefcase class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Negócios</p>
                    <h2 class="text-3xl font-bold">{{ stats.total_deals }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Euro class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Pipeline</p>
                    <h2 class="text-3xl font-bold">{{ money(stats.pipeline_value) }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <TrendingUp class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Receita prevista</p>
                    <h2 class="text-3xl font-bold">{{ money(stats.expected_revenue) }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Bot class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Sugestões AI</p>
                    <h2 class="text-3xl font-bold">{{ stats.pending_ai_suggestions }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-bold mb-4">Funil Comercial</h2>

                    <div class="space-y-4">
                        <div
                            v-for="stage in stages"
                            :key="stage.label"
                        >
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium">{{ stage.label }}</span>
                                <span>{{ stage.count }} negócios · {{ money(stage.value) }}</span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div
                                    class="bg-blue-600 h-2 rounded-full"
                                    :style="{ width: Math.min(stage.count * 15, 100) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-bold mb-4">
                        Negócios a precisar atenção
                    </h2>

                    <div v-if="attentionDeals.length === 0" class="text-gray-400 text-sm">
                        Nenhum negócio em risco.
                    </div>

                    <div
                        v-for="deal in attentionDeals"
                        :key="deal.id"
                        class="border-b last:border-b-0 py-3"
                    >
                        <Link
                            :href="`/deals/${deal.id}`"
                            class="font-medium text-blue-600 hover:underline"
                        >
                            {{ deal.title }}
                        </Link>

                        <p class="text-sm text-gray-500">
                            {{ deal.stage }} · {{ money(deal.value) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
