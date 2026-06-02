<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
    deals: Array,
    stages: Object,
})

function dealsByStage(stage) {
    return props.deals.filter(d => d.stage === stage)
}

function mudarStage(id, stage) {
    router.put(`/deals/${id}`, {
        stage,
    }, {
        preserveScroll: true,
    })
}


function onMove(event, stage) {
    const deal = event.item.__draggable_context.element

    router.put(`/deals/${deal.id}`, {
        stage,
    }, {
        preserveScroll: true,
    })
}

function total(stage) {
    return dealsByStage(stage)
        .reduce((sum, d) => sum + Number(d.value || 0), 0)
}
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Pipeline CRM</h1>

                <p class="text-gray-500">
                    Gestão visual dos negócios.
                </p>
            </div>

            <a
                href="/deals/create"
                class="bg-blue-600 text-white px-5 py-2 rounded-xl"
            >
                + Novo Negócio
            </a>
        </div>

        <div class="flex gap-4 overflow-x-auto pb-4">
            <div
                v-for="(label, stage) in stages"
                :key="stage"
                class="min-w-[320px] bg-gray-100 rounded-2xl p-4"
            >
                <div class="mb-4">
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold text-lg">
                            {{ label }}
                        </h2>

                        <span class="text-sm bg-white px-2 py-1 rounded-lg">
                            {{ dealsByStage(stage).length }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-500 mt-1">
                        € {{ total(stage).toFixed(2) }}
                    </p>
                </div>

                <div class="space-y-3 min-h-[200px]">
                    <div
                        v-for="deal in dealsByStage(stage)"
                        :key="deal.id"
                        class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:shadow-md transition"
                    >
                        <div class="flex justify-between items-start">
                            <div>
                                <Link
                                    :href="`/deals/${deal.id}`"
                                    class="font-semibold hover:text-blue-600"
                                >
                                    {{ deal.title }}
                                </Link>

                                <p class="text-sm text-gray-500">
                                    {{ deal.entidade?.nome ?? 'Sem entidade' }}
                                </p>
                            </div>

                            <span class="text-sm font-bold text-blue-600">
                                € {{ Number(deal.value).toFixed(2) }}
                            </span>
                        </div>

                        <div class="mt-4 flex justify-between text-xs text-gray-500">
                            <span>
                                {{ deal.person?.name ?? 'Sem contacto' }}
                            </span>

                            <span>
                                {{ deal.probability }}%
                            </span>
                        </div>

                        <div class="mt-3">

                             <Link
                                :href="`/deals/${deal.id}`"
                                class="text-xs text-blue-600 hover:underline"
                            >
                                Ver detalhe
                            </Link>

                            <select
                                :value="deal.stage"
                                @change="mudarStage(deal.id, $event.target.value)"
                                class="w-full border rounded-lg px-2 py-1 text-xs"
                            >
                                <option
                                    v-for="(label, stageKey) in stages"
                                    :key="stageKey"
                                    :value="stageKey"
                                >
                                    {{ label }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
