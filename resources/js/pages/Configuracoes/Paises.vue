<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

defineProps({
    paises: Array
})

const form = useForm({
    nome: '',
    codigo: '',
})

function submit() {
    form.post('/configuracoes/paises', {
        onSuccess: () => form.reset()
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Países</h1>

                <Link href="/configuracoes" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 mb-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome *</label>
                        <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">{{ form.errors.nome }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Código</label>
                        <input v-model="form.codigo" placeholder="PT" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Adicionar País
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Código</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="p in paises" :key="p.id" class="border-t">
                            <td class="p-3">{{ p.nome }}</td>
                            <td class="p-3">{{ p.codigo }}</td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="paises.length === 0" class="p-6 text-center text-gray-400">
                    Sem países.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
