<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

defineProps({
    stats: Object,
    ultimas_propostas: Array,
    ultimas_encomendas: Array,
    proximos_eventos: Array,
})

function destino(url) {
    return page.props.auth?.user ? url : '/login'
}

</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Dashboard</h1>
                <p class="text-gray-500">Resumo geral da aplicação de gestão.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <Link :href="destino('/clientes')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Clientes</p>
                    <p class="text-3xl font-bold">{{ stats.clientes }}</p>
                </Link>

                <Link :href="destino('/fornecedores')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Fornecedores</p>
                    <p class="text-3xl font-bold">{{ stats.fornecedores }}</p>
                </Link>

                <Link :href="destino('/propostas')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Propostas</p>
                    <p class="text-3xl font-bold">{{ stats.propostas }}</p>
                </Link>

                <Link :href="destino('/encomendas')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Encomendas</p>
                    <p class="text-3xl font-bold">{{ stats.encomendas }}</p>
                </Link>

                <Link :href="destino('/contactos')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Contactos</p>
                    <p class="text-3xl font-bold">{{ stats.contactos }}</p>
                </Link>

                <Link :href="destino('/faturas-fornecedor')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Faturas pendentes</p>
                    <p class="text-3xl font-bold">{{ stats.faturas_pendentes }}</p>
                </Link>

                <Link :href="destino('/arquivo')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Documentos</p>
                    <p class="text-3xl font-bold">{{ stats.documentos }}</p>
                </Link>

                <Link :href="destino('/calendario')" class="bg-white rounded-xl shadow p-5 hover:shadow-md">
                    <p class="text-sm text-gray-500">Eventos</p>
                    <p class="text-3xl font-bold">{{ stats.eventos }}</p>
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-bold mb-4">Últimas propostas</h2>

                    <div v-if="ultimas_propostas.length === 0" class="text-gray-400 text-sm">
                        Sem propostas.
                    </div>

                    <div v-for="p in ultimas_propostas" :key="p.id" class="border-b py-2 text-sm">
                        <div class="font-medium">#{{ p.numero }} — {{ p.cliente?.nome }}</div>
                        <div class="text-gray-500">{{ p.estado }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-bold mb-4">Últimas encomendas</h2>

                    <div v-if="ultimas_encomendas.length === 0" class="text-gray-400 text-sm">
                        Sem encomendas.
                    </div>

                    <div v-for="e in ultimas_encomendas" :key="e.id" class="border-b py-2 text-sm">
                        <div class="font-medium">#{{ e.numero }} — {{ e.cliente?.nome }}</div>
                        <div class="text-gray-500">{{ e.estado }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-bold mb-4">Próximos eventos</h2>

                    <div v-if="proximos_eventos.length === 0" class="text-gray-400 text-sm">
                        Sem eventos.
                    </div>

                    <div v-for="ev in proximos_eventos" :key="ev.id" class="border-b py-2 text-sm">
                        <div class="font-medium">{{ ev.data_evento }} {{ ev.hora }}</div>
                        <div class="text-gray-500">
                            {{ ev.descricao || ev.tipo || 'Evento' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
