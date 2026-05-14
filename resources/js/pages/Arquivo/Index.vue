<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, router } from '@inertiajs/vue3'

defineProps({
    documentos: Array,
    entidades: Array
})

const form = useForm({
    nome: '',
    entidade_id: '',
    observacoes: '',
    ficheiro: null,
})

function submit() {
    form.post('/arquivo', {
        forceFormData: true,
        onSuccess: () => form.reset(),
    })
}

function apagarDocumento(id) {
    if (confirm('Apagar documento?')) {
        router.delete(`/arquivo/${id}`)
    }
}

function tamanhoFormatado(bytes) {
    if (!bytes) return '-'
    return (bytes / 1024).toFixed(1) + ' KB'
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold">Arquivo Digital</h1>
                <p class="text-sm text-gray-500">Guardar documentos de forma protegida.</p>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-xl shadow p-6 mb-6 space-y-4"
            >
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome *</label>
                        <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">
                            {{ form.errors.nome }}
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Entidade</label>
                        <select v-model="form.entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Sem entidade</option>
                            <option v-for="e in entidades" :key="e.id" :value="e.id">
                                {{ e.nome }} - {{ e.tipo }}
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Observações</label>
                    <textarea
                        v-model="form.observacoes"
                        rows="3"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                    ></textarea>
                </div>

                <div>
                    <label class="text-sm font-medium">Ficheiro *</label>
                    <input
                        type="file"
                        class="mt-1 block"
                        @change="e => form.ficheiro = e.target.files[0]"
                    />
                    <p v-if="form.errors.ficheiro" class="text-red-500 text-sm mt-1">
                        {{ form.errors.ficheiro }}
                    </p>
                </div>

                <div class="flex justify-end">
                    <button
                        :disabled="form.processing"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
                    >
                        Guardar Documento
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Entidade</th>
                            <th class="p-3">Ficheiro</th>
                            <th class="p-3">Tamanho</th>
                            <th class="p-3">Data</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="d in documentos" :key="d.id" class="border-t hover:bg-gray-50">
                            <td class="p-3 font-medium">{{ d.nome }}</td>
                            <td class="p-3">{{ d.entidade?.nome ?? '-' }}</td>
                            <td class="p-3">{{ d.nome_original }}</td>
                            <td class="p-3">{{ tamanhoFormatado(d.tamanho) }}</td>
                            <td class="p-3">{{ d.created_at }}</td>

                            <td class="p-3 flex gap-3">
                                <a
                                    :href="`/arquivo/${d.id}/download`"
                                    class="text-blue-600 hover:underline"
                                >
                                    Download
                                </a>

                                <button
                                    @click="apagarDocumento(d.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="documentos.length === 0" class="p-6 text-center text-gray-400">
                    Sem documentos no arquivo.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
