<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

defineProps({
    ivas: Array
})

const form = useForm({
    nome: '',
    percentagem: '',
})

function submit() {
    form.post('/configuracoes/iva', {
        onSuccess: () => form.reset()
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">IVA</h1>

                <Link href="/configuracoes" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 mb-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome *</label>
                        <input v-model="form.nome" placeholder="IVA Normal" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">{{ form.errors.nome }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Percentagem *</label>
                        <input v-model="form.percentagem" type="number" step="0.01" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.percentagem" class="text-red-500 text-sm mt-1">{{ form.errors.percentagem }}</p>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Adicionar IVA
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Percentagem</th>
                            <th class="p-3">Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="i in ivas" :key="i.id" class="border-t">
                            <td class="p-3">{{ i.nome }}</td>
                            <td class="p-3">{{ i.percentagem }}%</td>
                            <td class="p-3">
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                    Ativo
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="ivas.length === 0" class="p-6 text-center text-gray-400">
                    Sem taxas de IVA.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
