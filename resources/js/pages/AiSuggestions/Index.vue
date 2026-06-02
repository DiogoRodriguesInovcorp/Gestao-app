<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { Bot, CheckCircle, Clock, Archive, Lightbulb } from 'lucide-vue-next'

defineProps({
    suggestions: Array,
})

function aceitar(id) {
    router.post(`/ai-suggestions/${id}/accept`, {}, {
        preserveScroll: true,
    })
}

function adiar(id) {
    router.post(`/ai-suggestions/${id}/postpone`, {}, {
        preserveScroll: true,
    })
}

function arquivar(id) {
    router.post(`/ai-suggestions/${id}/archive`, {}, {
        preserveScroll: true,
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-2">
                        <Bot class="w-8 h-8 text-blue-600" />
                        Sugestões AI
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Recomendações automáticas para ajudar a equipa comercial.
                    </p>
                </div>

                <Link
                    href="/crm-chat"
                    class="bg-white border border-gray-100 shadow-sm px-4 py-2 rounded-xl text-sm hover:bg-blue-50 hover:text-blue-700"
                >
                    Abrir Chat CRM
                </Link>
            </div>

            <div
                v-if="suggestions.length === 0"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center"
            >
                <Bot class="w-12 h-12 mx-auto text-gray-300 mb-3" />

                <h2 class="text-xl font-bold">
                    Sem sugestões pendentes
                </h2>

                <p class="text-gray-500 mt-1">
                    Quando a AI detetar oportunidades ou riscos, elas aparecem aqui.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="suggestion in suggestions"
                    :key="suggestion.id"
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition"
                >
                    <div class="flex justify-between gap-4">
                        <div class="flex gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <Lightbulb class="w-5 h-5" />
                            </div>

                            <div>
                                <h2 class="font-bold text-lg">
                                    {{ suggestion.title }}
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ suggestion.deal?.title ?? 'Sem negócio associado' }}
                                </p>
                            </div>
                        </div>

                        <span class="text-xs bg-yellow-50 text-yellow-700 px-2 py-1 rounded-lg h-fit">
                            Pendente
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <p class="text-xs uppercase text-gray-400 font-semibold mb-1">
                                Razão
                            </p>

                            <p class="text-sm text-gray-700">
                                {{ suggestion.reason ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase text-gray-400 font-semibold mb-1">
                                Ação sugerida
                            </p>

                            <p class="text-sm text-gray-700">
                                {{ suggestion.suggested_action ?? '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 text-xs">Cliente</p>
                                <p class="font-medium truncate">
                                    {{ suggestion.deal?.entidade?.nome ?? suggestion.deal?.person?.name ?? '-' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 text-xs">Data sugerida</p>
                                <p class="font-medium truncate">
                                    {{ suggestion.suggested_due_at ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <button
                            @click="aceitar(suggestion.id)"
                            class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm hover:bg-blue-700 transition"
                        >
                            <CheckCircle class="w-4 h-4" />
                            Aceitar
                        </button>

                        <button
                            @click="adiar(suggestion.id)"
                            class="flex items-center gap-2 border px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition"
                        >
                            <Clock class="w-4 h-4" />
                            Adiar
                        </button>

                        <button
                            @click="arquivar(suggestion.id)"
                            class="flex items-center gap-2 border px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition"
                        >
                            <Archive class="w-4 h-4" />
                            Arquivar
                        </button>

                        <Link
                            v-if="suggestion.deal"
                            :href="`/deals/${suggestion.deal.id}`"
                            class="ml-auto text-blue-600 text-sm hover:underline flex items-center"
                        >
                            Ver negócio
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
