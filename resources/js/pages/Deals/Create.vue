<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineProps({
    entidades: Array,
    people: Array,
    users: Array,
})

const form = useForm({
    entidade_id: '',
    person_id: '',
    owner_id: '',
    title: '',
    value: 0,
    stage: 'lead',
    probability: 0,
    expected_close_date: '',
})

function submit() {
    form.post('/deals')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Novo Negócio</h1>
                    <p class="text-sm text-gray-500">
                        Cria uma oportunidade comercial no pipeline.
                    </p>
                </div>

                <Link href="/deals" class="text-blue-600 hover:underline">
                    Voltar
                </Link>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4"
            >
                <div>
                    <label class="text-sm font-medium">Título</label>
                    <input
                        v-model="form.title"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Ex: Proposta website empresa XPTO"
                    />

                    <p v-if="form.errors.title" class="text-red-500 text-sm mt-1">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Entidade</label>
                        <select v-model="form.entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Sem entidade</option>
                            <option
                                v-for="entidade in entidades"
                                :key="entidade.id"
                                :value="entidade.id"
                            >
                                {{ entidade.nome }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Pessoa</label>
                        <select v-model="form.person_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Sem pessoa</option>
                            <option
                                v-for="person in people"
                                :key="person.id"
                                :value="person.id"
                            >
                                {{ person.name }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium">Valor</label>
                        <input
                            v-model="form.value"
                            type="number"
                            step="0.01"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Probabilidade (%)</label>
                        <input
                            v-model="form.probability"
                            type="number"
                            min="0"
                            max="100"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Data prevista</label>
                        <input
                            v-model="form.expected_close_date"
                            type="date"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Etapa</label>
                    <select v-model="form.stage" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="lead">Lead</option>
                        <option value="proposta">Proposta</option>
                        <option value="negociacao">Negociação</option>
                        <option value="follow_up">Follow Up</option>
                        <option value="ganho">Ganho</option>
                        <option value="perdido">Perdido</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Responsável</label>
                    <select v-model="form.owner_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Eu</option>
                        <option
                            v-for="user in users"
                            :key="user.id"
                            :value="user.id"
                        >
                            {{ user.name }}
                        </option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <Link href="/deals" class="px-4 py-2 border rounded-lg">
                        Cancelar
                    </Link>

                    <button
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                        :disabled="form.processing"
                    >
                        Guardar Negócio
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
