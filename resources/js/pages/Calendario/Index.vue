<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    eventos: { type: Array, default: () => [] },
    entidades: { type: Array, default: () => [] },
    utilizadores: { type: Array, default: () => [] },
    filtros: { type: Object, default: () => ({}) },
})

const hoje = new Date()
const ano = ref(hoje.getFullYear())
const mes = ref(hoje.getMonth())

const modalAberto = ref(false)
const dataSelecionada = ref(null)

const nomesMeses = [
    'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
]

const diasSemana = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom']

const form = useForm({
    data_evento: '',
    hora: '',
    duracao: '',
    entidade_id: '',
    tipo: '',
    acao: '',
    descricao: '',
    partilha: '',
    conhecimento: '',
    estado: true,
})

const diasCalendario = computed(() => {
    const primeiroDia = new Date(ano.value, mes.value, 1)
    const ultimoDia = new Date(ano.value, mes.value + 1, 0)

    let inicioSemana = primeiroDia.getDay()
    inicioSemana = inicioSemana === 0 ? 6 : inicioSemana - 1

    const dias = []

    for (let i = 0; i < inicioSemana; i++) {
        dias.push(null)
    }

    for (let dia = 1; dia <= ultimoDia.getDate(); dia++) {
        const data = `${ano.value}-${String(mes.value + 1).padStart(2, '0')}-${String(dia).padStart(2, '0')}`

        dias.push({
            dia,
            data,
            eventos: props.eventos.filter(e => e.data === data || e.data_evento === data)
        })
    }

    return dias
})

function mesAnterior() {
    if (mes.value === 0) {
        mes.value = 11
        ano.value--
    } else {
        mes.value--
    }
}

function mesSeguinte() {
    if (mes.value === 11) {
        mes.value = 0
        ano.value++
    } else {
        mes.value++
    }
}

function abrirModal(dia) {
    if (!dia) return

    form.reset()
    dataSelecionada.value = dia.data
    form.data_evento = dia.data
    modalAberto.value = true
}

function fecharModal() {
    modalAberto.value = false
    dataSelecionada.value = null
    form.reset()
}

function guardarEvento() {
    form.post('/calendario/eventos', {
        preserveScroll: true,
        onSuccess: () => fecharModal(),
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-6 gap-6">
                <div>
                    <h1 class="text-2xl font-bold">Calendário</h1>
                    <p class="text-sm text-gray-500">
                        Clica num dia para criar um evento.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-4">
                    <form method="GET" action="/calendario" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium">Utilizador</label>
                            <select name="user_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                                <option value="">Todos</option>
                                <option
                                    v-for="u in utilizadores"
                                    :key="u.id"
                                    :value="u.id"
                                    :selected="String(filtros?.user_id ?? '') === String(u.id)"
                                >
                                    {{ u.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Entidade</label>
                            <select name="entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                                <option value="">Todas</option>
                                <option
                                    v-for="e in entidades"
                                    :key="e.id"
                                    :value="e.id"
                                    :selected="String(filtros?.entidade_id ?? '') === String(e.id)"
                                >
                                    {{ e.nome }}
                                </option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                                Filtrar
                            </button>

                            <a href="/calendario" class="px-4 py-2 border rounded-lg">
                                Limpar
                            </a>
                        </div>
                    </form>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="mesAnterior"
                        class="px-3 py-2 border rounded-lg hover:bg-gray-100"
                    >
                        ←
                    </button>

                    <div class="text-lg font-semibold min-w-48 text-center">
                        {{ nomesMeses[mes] }} {{ ano }}
                    </div>

                    <button
                        type="button"
                        @click="mesSeguinte"
                        class="px-3 py-2 border rounded-lg hover:bg-gray-100"
                    >
                        →
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <div class="grid grid-cols-7 bg-gray-100 border-b">
                    <div
                        v-for="dia in diasSemana"
                        :key="dia"
                        class="p-3 text-center font-semibold text-sm"
                    >
                        {{ dia }}
                    </div>
                </div>

                <div class="grid grid-cols-7">
                    <button
                        v-for="(dia, index) in diasCalendario"
                        :key="index"
                        type="button"
                        @click="abrirModal(dia)"
                        class="min-h-32 border-r border-b p-3 text-left hover:bg-blue-50 transition"
                        :class="dia ? 'cursor-pointer bg-white' : 'bg-gray-50 cursor-default'"
                        :disabled="!dia"
                    >
                        <template v-if="dia">
                            <div class="font-bold mb-2">
                                {{ dia.dia }}
                            </div>

                            <div class="space-y-1">
                                <div
                                    v-for="evento in dia.eventos"
                                    :key="evento.id"
                                    class="bg-blue-600 text-white text-xs px-2 py-1 rounded truncate"
                                >
                                    {{ evento.hora ? evento.hora + ' - ' : '' }}
                                    {{ evento.descricao || evento.tipo || 'Evento' }}
                                </div>
                            </div>
                        </template>
                    </button>
                </div>
            </div>

            <div
                v-if="modalAberto"
                class="fixed inset-0 bg-black/60 flex items-center justify-center"
                style="z-index: 999999;"
            >
                <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">
                            Novo Evento - {{ dataSelecionada }}
                        </h2>

                        <button
                            type="button"
                            @click="fecharModal"
                            class="text-gray-500 hover:text-red-500 text-xl"
                        >
                            ✕
                        </button>
                    </div>

                    <form @submit.prevent="guardarEvento" class="space-y-4">
                        <input type="hidden" v-model="form.data">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium">Hora</label>
                                <input
                                    type="time"
                                    v-model="form.hora"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="text-sm font-medium">Duração</label>
                                <input
                                    type="number"
                                    v-model="form.duracao"
                                    placeholder="Minutos"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium">Partilha</label>
                                <input
                                    v-model="form.partilha"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="text-sm font-medium">Conhecimento</label>
                                <input
                                    v-model="form.conhecimento"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Entidade</label>
                            <select
                                v-model="form.entidade_id"
                                class="mt-1 w-full border rounded-lg px-3 py-2"
                            >
                                <option value="">Sem entidade</option>
                                <option
                                    v-for="e in entidades"
                                    :key="e.id"
                                    :value="e.id"
                                >
                                    {{ e.nome }} - {{ e.tipo }}
                                </option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium">Tipo</label>
                                <input
                                    v-model="form.tipo"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="text-sm font-medium">Ação</label>
                                <input
                                    v-model="form.acao"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Descrição</label>
                            <textarea
                                v-model="form.descricao"
                                rows="4"
                                class="mt-1 w-full border rounded-lg px-3 py-2"
                            ></textarea>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button
                                type="button"
                                @click="fecharModal"
                                class="px-4 py-2 border rounded-lg"
                            >
                                Cancelar
                            </button>

                            <button
                                type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                                :disabled="form.processing"
                            >
                                Guardar Evento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
