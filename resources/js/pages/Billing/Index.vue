<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { router } from '@inertiajs/vue3'
import { CreditCard, CheckCircle } from 'lucide-vue-next'

defineProps({
    tenant: Object,
    plans: Array,
    usage: Object,
    logs: Array,
})

function cancelar() {
    if (confirm('Cancelar subscrição no fim do ciclo?')) {
        router.post('/billing/cancel')
    }
}

function retomar() {
    if (confirm('Remover cancelamento da subscrição?')) {
        router.post('/billing/resume')
    }
}

function alterarPlano(id) {
    if (confirm('Alterar para este plano?')) {
        router.post('/billing/change-plan', {
            plan_id: id,
        })
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Billing & Planos</h1>
                <p class="text-gray-500">
                    Gere o plano e os limites do workspace ativo.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Plano atual</p>

                    <h2 class="text-2xl font-bold">
                        {{ tenant.plan?.name ?? 'Sem plano' }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Utilizadores: {{ usage.users }} /
                        {{ tenant.plan?.max_users ?? 'Ilimitado' }}
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <CreditCard class="w-8 h-8 text-blue-600" />
                </div>
            </div>

            <div
                v-if="tenant.pending_plan"
                class="bg-yellow-50 text-yellow-800 rounded-2xl p-4 border border-yellow-100"
            >
                Downgrade agendado para {{ tenant.pending_plan.name }} no fim do ciclo.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div
                    v-for="plan in plans"
                    :key="plan.id"
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition"
                    :class="tenant.plan_id === plan.id ? 'border-blue-600 ring-2 ring-blue-100' : ''"
                >
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-bold">{{ plan.name }}</h2>

                            <p class="text-3xl font-bold mt-2">
                                €{{ Number(plan.price).toFixed(2) }}
                            </p>
                        </div>

                        <CheckCircle
                            v-if="tenant.plan_id === plan.id"
                            class="w-6 h-6 text-blue-600"
                        />
                    </div>

                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p>
                            Utilizadores:
                            {{ plan.max_users ?? 'Ilimitado' }}
                        </p>

                        <p>
                            Relatórios premium:
                            {{ plan.premium_reports ? 'Sim' : 'Não' }}
                        </p>

                        <p>
                            API:
                            {{ plan.api_access ? 'Sim' : 'Não' }}
                        </p>

                        <p>
                            Trial:
                            {{ plan.trial_days }} dias
                        </p>
                    </div>

                    <button
                        v-if="tenant.plan_id !== plan.id"
                        @click="alterarPlano(plan.id)"
                        class="mt-6 w-full bg-blue-600 text-white py-2.5 rounded-xl hover:bg-blue-700 transition font-medium"
                    >
                        Escolher plano
                    </button>

                    <button
                        v-else
                        disabled
                        class="mt-6 w-full bg-gray-100 text-gray-500 py-2.5 rounded-xl font-medium"
                    >
                        Plano atual
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div
                    v-if="tenant.cancel_at"
                    class="bg-red-50 text-red-800 rounded-2xl p-5 border border-red-100 flex justify-between items-center"
                >
                    <span>
                        Subscrição será cancelada em {{ tenant.cancel_at }}.
                    </span>

                    <button
                        @click="retomar"
                        class="bg-white text-red-700 px-4 py-2 rounded-xl border border-red-200 hover:bg-red-50 transition"
                    >
                        Retomar
                    </button>
                </div>

                <div
                    v-else
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex justify-between items-center"
                >
                    <div>
                        <h2 class="font-bold">Cancelar subscrição</h2>
                        <p class="text-sm text-gray-500">
                            O acesso mantém-se até ao fim do ciclo atual.
                        </p>
                    </div>

                    <button
                        @click="cancelar"
                        class="bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700 transition"
                    >
                        Cancelar
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Utilizadores</p>
                    <h2 class="text-2xl font-bold">
                        {{ usage.users }} / {{ usage.max_users ?? '∞' }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Relatórios Premium</p>
                    <h2 class="text-2xl font-bold">
                        {{ usage.premium_reports ? 'Ativo' : 'Bloqueado' }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">API Access</p>
                    <h2 class="text-2xl font-bold">
                        {{ usage.api_access ? 'Ativo' : 'Bloqueado' }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Trial</p>
                    <h2 class="text-lg font-bold">
                        {{ usage.trial_expired ? 'Expirado' : 'Ativo' }}
                    </h2>
                    <p class="text-xs text-gray-500">
                        Até {{ usage.trial_ends_at ?? '-' }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 lg:col-span-2">
                    <div class="flex justify-between mb-2">
                        <h2 class="font-bold">Limite de utilizadores</h2>

                        <span class="text-sm text-gray-500">
                            {{ usage.users }} / {{ usage.max_users ?? 'Ilimitado' }}
                        </span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div
                            class="bg-blue-600 h-3 rounded-full transition-all"
                            :style="{
                                width: usage.max_users
                                    ? Math.min((usage.users / usage.max_users) * 100, 100) + '%'
                                    : '100%'
                            }"
                        ></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold mb-4">Histórico de alterações</h2>

                <div v-if="logs.length === 0" class="text-gray-400 text-sm">
                    Ainda não existem alterações de plano.
                </div>

                <div
                    v-for="log in logs"
                    :key="log.id"
                    class="border-b last:border-b-0 py-3 text-sm"
                >
                    <div class="font-medium">
                        {{ log.old_plan?.name ?? 'Sem plano' }}
                        →
                        {{ log.new_plan?.name ?? 'Sem plano' }}
                    </div>

                    <div class="text-gray-500">
                        {{ log.change_type }} por {{ log.user?.name ?? 'Sistema' }}
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
