<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineProps({
    clientes: Array,
    utilizadores: Array,
})

const form = useForm({
    numero: '',
    data: '',
    cliente_id: '',
    user_id: '',
    descricao: '',
    estado: 'pendente',
    observacoes: '',
})

function submit() {
    form.post('/ordens-trabalho')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Nova Ordem de Trabalho</h1>

                <Link href="/ordens-trabalho" class="text-blue-600 hover:underline">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl shadow space-y-4">
                <div>
                    <label class="text-sm font-medium">Número</label>
                    <input v-model="form.numero" type="text" class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Data</label>
                    <input v-model="form.data" type="date" class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Cliente</label>
                    <select v-model="form.cliente_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Selecionar cliente</option>
                        <option v-for="cliente in clientes" :key="cliente.id" :value="cliente.id">
                            {{ cliente.nome }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Técnico</label>
                    <select v-model="form.user_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Sem técnico</option>
                        <option v-for="utilizador in utilizadores" :key="utilizador.id" :value="utilizador.id">
                            {{ utilizador.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Estado</label>
                    <select v-model="form.estado" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="pendente">Pendente</option>
                        <option value="em_curso">Em curso</option>
                        <option value="concluida">Concluída</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Descrição</label>
                    <textarea v-model="form.descricao" rows="4" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div>
                    <label class="text-sm font-medium">Observações</label>
                    <textarea v-model="form.observacoes" rows="3" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <Link href="/ordens-trabalho" class="px-4 py-2 border rounded-lg">
                        Cancelar
                    </Link>

                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg" :disabled="form.processing">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
