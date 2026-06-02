<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { router, useForm } from '@inertiajs/vue3'

defineProps({
    automations: Array,
})

const form = useForm({
    name: '',
    inactive_days: 7,
    action_type: 'task',
    activity_title: 'Follow up necessário',
    activity_description: '',
    active: true,
})

function submit() {
    form.post('/deal-automations', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function apagar(id) {
    if (confirm('Apagar automação?')) {
        router.delete(`/deal-automations/${id}`, {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Automações de Negócios</h1>
                <p class="text-gray-500">
                    Cria regras para negócios sem atividade.
                </p>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4"
            >
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome da regra</label>
                        <input v-model="form.name" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Dias sem atividade</label>
                        <input v-model="form.inactive_days" type="number" min="1" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Tipo de atividade</label>
                    <select v-model="form.action_type" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="task">Tarefa</option>
                        <option value="call">Chamada</option>
                        <option value="meeting">Reunião</option>
                        <option value="note">Nota</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Título da atividade</label>
                    <input v-model="form.activity_title" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium">Descrição</label>
                    <textarea v-model="form.activity_description" rows="3" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.active" type="checkbox" />
                    Ativa
                </label>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Guardar automação
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Regra</th>
                            <th class="p-3">Condição</th>
                            <th class="p-3">Ação</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="automation in automations"
                            :key="automation.id"
                            class="border-t"
                        >
                            <td class="p-3 font-medium">{{ automation.name }}</td>
                            <td class="p-3">{{ automation.inactive_days }} dias sem atividade</td>
                            <td class="p-3">{{ automation.activity_title }}</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-1 rounded text-xs"
                                    :class="automation.active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                >
                                    {{ automation.active ? 'Ativa' : 'Pausada' }}
                                </span>
                            </td>
                            <td class="p-3">
                                <button @click="apagar(automation.id)" class="text-red-600 hover:underline">
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="automations.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem automações.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
