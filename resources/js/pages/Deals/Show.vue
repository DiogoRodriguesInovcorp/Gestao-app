<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
    deal: Object,
    artigos: Array,
})

const activityForm = useForm({
    type: 'note',
    title: '',
    description: '',
    due_at: '',
})

const filtroAtividade = ref('all')

const atividadesFiltradas = computed(() => {
    if (filtroAtividade.value === 'all') {
        return props.deal.activities
    }

    return props.deal.activities.filter(activity => activity.type === filtroAtividade.value)
})

function cancelarFollowUp() {
    if (confirm('Cancelar follow up automático?')) {
        router.post(`/deals/${props.deal.id}/cancel-follow-up`, {}, {
            preserveScroll: true,
        })
    }
}

const lineForm = useForm({
    artigo_id: '',
    description: '',
    quantity: 1,
    unit_price: 0,
})

function artigoSelecionado() {
    const artigo = props.artigos.find(a => String(a.id) === String(lineForm.artigo_id))

    if (artigo) {
        lineForm.description = artigo.nome
        lineForm.unit_price = artigo.preco
    }
}

function adicionarLinha() {
    lineForm.post(`/deals/${props.deal.id}/lines`, {
        preserveScroll: true,
        onSuccess: () => lineForm.reset(),
    })
}

function apagarLinha(id) {
    if (confirm('Remover produto do negócio?')) {
        router.delete(`/deals/${props.deal.id}/lines/${id}`, {
            preserveScroll: true,
        })
    }
}


const proposalForm = useForm({
    proposal_file: null,
})

const sendProposalForm = useForm({
    email_body: `Olá,

Segue em anexo a proposta referente ao negócio.

Fico disponível para qualquer questão.

Obrigado.`,
})

function uploadProposal() {
    proposalForm.post(`/deals/${props.deal.id}/proposal`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => proposalForm.reset(),
    })
}

function sendProposal() {
    if (confirm('Enviar proposta ao cliente?')) {
        sendProposalForm.post(`/deals/${props.deal.id}/send-proposal`, {
            preserveScroll: true,
        })
    }
}

function criarAtividade() {
    activityForm.post(`/deals/${props.deal.id}/activities`, {
        preserveScroll: true,
        onSuccess: () => {
            activityForm.reset()
        },
    })
}

function mudarEstado(stage) {
    router.put(`/deals/${props.deal.id}`, {
        stage,
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold">
                            {{ deal.title }}
                        </h1>

                        <span
                            class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700"
                        >
                            {{ deal.stage }}
                        </span>
                    </div>

                    <p class="text-gray-500 mt-2">
                        {{ deal.entidade?.nome ?? 'Sem entidade' }}
                    </p>
                </div>

                <Link
                    href="/deals"
                    class="text-blue-600 hover:underline"
                >
                    Voltar
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- LEFT -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold mb-4">
                            Informações do negócio
                        </h2>

                        <div class="grid grid-cols-2 gap-6 text-sm">
                            <div>
                                <p class="text-gray-500">Valor</p>
                                <p class="font-bold text-2xl">
                                    € {{ Number(deal.value).toFixed(2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Probabilidade</p>
                                <p class="font-bold text-2xl">
                                    {{ deal.probability }}%
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Responsável</p>
                                <p class="font-medium">
                                    {{ deal.owner?.name ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">
                                    Fecho previsto
                                </p>

                                <p class="font-medium">
                                    {{ deal.expected_close_date ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold mb-4">
                            Produtos do negócio
                        </h2>

                        <form @submit.prevent="adicionarLinha" class="space-y-4 border-b pb-6 mb-6">
                            <div>
                                <label class="text-sm font-medium">Artigo</label>
                                <select
                                    v-model="lineForm.artigo_id"
                                    @change="artigoSelecionado"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                                    <option value="">Produto manual</option>
                                    <option
                                        v-for="artigo in artigos"
                                        :key="artigo.id"
                                        :value="artigo.id"
                                    >
                                        {{ artigo.nome }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Descrição</label>
                                <input
                                    v-model="lineForm.description"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                />
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-sm font-medium">Quantidade</label>
                                    <input
                                        v-model="lineForm.quantity"
                                        type="number"
                                        min="1"
                                        class="mt-1 w-full border rounded-lg px-3 py-2"
                                    />
                                </div>

                                <div>
                                    <label class="text-sm font-medium">Preço unitário</label>
                                    <input
                                        v-model="lineForm.unit_price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="mt-1 w-full border rounded-lg px-3 py-2"
                                    />
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                                    :disabled="lineForm.processing"
                                >
                                    Adicionar produto
                                </button>
                            </div>
                        </form>

                        <div class="space-y-3">
                            <div
                                v-for="line in deal.lines"
                                :key="line.id"
                                class="flex justify-between items-center border rounded-xl p-3"
                            >
                                <div>
                                    <p class="font-medium">
                                        {{ line.description || line.artigo?.nome }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ line.quantity }} x €{{ Number(line.unit_price).toFixed(2) }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="font-bold">
                                        €{{ (line.quantity * line.unit_price).toFixed(2) }}
                                    </span>

                                    <button
                                        @click="apagarLinha(line.id)"
                                        class="text-red-600 text-sm hover:underline"
                                    >
                                        Remover
                                    </button>
                                </div>
                            </div>

                            <div v-if="deal.lines.length === 0" class="text-sm text-gray-400">
                                Ainda não existem produtos neste negócio.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold">
                                Atividades
                            </h2>
                        </div>

                        <!-- FORM -->
                        <form
                            @submit.prevent="criarAtividade"
                            class="space-y-4 border-b pb-6 mb-6"
                        >
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-sm font-medium">
                                        Tipo
                                    </label>

                                    <select
                                        v-model="activityForm.type"
                                        class="mt-1 w-full border rounded-lg px-3 py-2"
                                    >
                                        <option value="note">Nota</option>
                                        <option value="call">Chamada</option>
                                        <option value="task">Tarefa</option>
                                        <option value="meeting">Reunião</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-sm font-medium">
                                        Data
                                    </label>

                                    <input
                                        v-model="activityForm.due_at"
                                        type="datetime-local"
                                        class="mt-1 w-full border rounded-lg px-3 py-2"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium">
                                    Título
                                </label>

                                <input
                                    v-model="activityForm.title"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                />
                            </div>

                            <div>
                                <label class="text-sm font-medium">
                                    Descrição
                                </label>

                                <textarea
                                    v-model="activityForm.description"
                                    rows="3"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                ></textarea>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                                    :disabled="activityForm.processing"
                                >
                                    Guardar atividade
                                </button>
                            </div>
                        </form>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <button
                                type="button"
                                @click="filtroAtividade = 'all'"
                                class="px-3 py-1.5 rounded-lg text-sm border"
                                :class="filtroAtividade === 'all' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white'"
                            >
                                Todos
                            </button>

                            <button
                                type="button"
                                @click="filtroAtividade = 'note'"
                                class="px-3 py-1.5 rounded-lg text-sm border"
                                :class="filtroAtividade === 'note' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white'"
                            >
                                Notas
                            </button>

                            <button
                                type="button"
                                @click="filtroAtividade = 'call'"
                                class="px-3 py-1.5 rounded-lg text-sm border"
                                :class="filtroAtividade === 'call' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white'"
                            >
                                Chamadas
                            </button>

                            <button
                                type="button"
                                @click="filtroAtividade = 'meeting'"
                                class="px-3 py-1.5 rounded-lg text-sm border"
                                :class="filtroAtividade === 'meeting' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white'"
                            >
                                Reuniões
                            </button>

                            <button
                                type="button"
                                @click="filtroAtividade = 'task'"
                                class="px-3 py-1.5 rounded-lg text-sm border"
                                :class="filtroAtividade === 'task' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white'"
                            >
                                Tarefas
                            </button>
                        </div>

                        <!-- LISTA -->
                        <div class="space-y-4">
                            <div
                                v-for="activity in atividadesFiltradas"
                                :key="activity.id"
                                class="border-l-2 border-blue-200 pl-4 py-3 bg-gray-50 rounded-r-xl"
                            >
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium">
                                            {{ activity.title }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ activity.description }}
                                        </p>
                                    </div>

                                    <span
                                        class="text-xs px-2 py-1 rounded-full"
                                        :class="{
                                            'bg-blue-100 text-blue-700': activity.type === 'note',
                                            'bg-green-100 text-green-700': activity.type === 'call',
                                            'bg-purple-100 text-purple-700': activity.type === 'meeting',
                                            'bg-yellow-100 text-yellow-700': activity.type === 'task',
                                        }"
                                    >
                                        {{ activity.type }}
                                    </span>
                                </div>

                                <div class="mt-2 text-xs text-gray-400 flex gap-4">
                                    <span>
                                        {{ activity.user?.name ?? 'Sistema' }}
                                    </span>

                                    <span v-if="activity.due_at">
                                        {{ activity.due_at }}
                                    </span>
                                </div>
                            </div>

                            <div
                                v-if="atividadesFiltradas.length === 0"
                                class="text-sm text-gray-400"
                            >
                                Ainda não existem atividades.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">
                            Alterar etapa
                        </h2>

                        <div class="space-y-2">
                            <button
                                @click="mudarEstado('lead')"
                                class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100"
                            >
                                Lead
                            </button>

                            <button
                                @click="mudarEstado('proposta')"
                                class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100"
                            >
                                Proposta
                            </button>

                            <button
                                @click="mudarEstado('negociacao')"
                                class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100"
                            >
                                Negociação
                            </button>

                            <button
                                @click="mudarEstado('follow_up')"
                                class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100"
                            >
                                Follow Up
                            </button>

                            <button
                                @click="mudarEstado('ganho')"
                                class="w-full text-left px-4 py-2 rounded-lg bg-green-100 text-green-700"
                            >
                                Ganho
                            </button>

                            <button
                                @click="mudarEstado('perdido')"
                                class="w-full text-left px-4 py-2 rounded-lg bg-red-100 text-red-700"
                            >
                                Perdido
                            </button>
                        </div>
                    </div>

                    <div
                        v-if="deal.follow_up_active"
                        class="bg-blue-50 text-blue-800 rounded-2xl p-4 border border-blue-100"
                    >
                        <h2 class="font-bold mb-1">
                            Follow Up automático ativo
                        </h2>

                        <p class="text-sm mb-3">
                            Próximo envio: {{ deal.follow_up_next_at }}
                        </p>

                        <button
                            @click="cancelarFollowUp"
                            class="bg-white text-blue-700 px-4 py-2 rounded-lg border border-blue-200 text-sm"
                        >
                            Cancelar follow up
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">
                            Proposta
                        </h2>

                        <div v-if="deal.proposal_file" class="mb-4 text-sm text-green-700 bg-green-50 p-3 rounded-lg">
                            Proposta carregada.
                        </div>

                        <form @submit.prevent="uploadProposal" class="space-y-3 mb-6">
                            <input
                                type="file"
                                @change="proposalForm.proposal_file = $event.target.files[0]"
                                class="w-full border rounded-lg px-3 py-2 text-sm"
                            />

                            <button
                                class="bg-gray-900 text-white px-4 py-2 rounded-lg w-full"
                                :disabled="proposalForm.processing"
                            >
                                Carregar proposta
                            </button>
                        </form>

                        <div v-if="deal.proposal_file" class="space-y-3">
                            <label class="text-sm font-medium">
                                Texto do email
                            </label>

                            <textarea
                                v-model="sendProposalForm.email_body"
                                rows="6"
                                class="w-full border rounded-lg px-3 py-2 text-sm"
                            ></textarea>

                            <button
                                @click="sendProposal"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full"
                                :disabled="sendProposalForm.processing"
                            >
                                Enviar proposta ao cliente
                            </button>

                            <p v-if="deal.proposal_sent_at" class="text-xs text-gray-500">
                                Enviada em {{ deal.proposal_sent_at }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">
                            Contacto
                        </h2>

                        <div v-if="deal.person">
                            <p class="font-medium">
                                {{ deal.person.name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ deal.person.email }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ deal.person.phone }}
                            </p>
                        </div>

                        <div v-else class="text-gray-400 text-sm">
                            Sem contacto associado.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
