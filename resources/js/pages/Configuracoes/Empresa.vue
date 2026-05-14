<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    empresa: Object
})

const form = useForm({
    nome: props.empresa?.nome ?? '',
    nif: props.empresa?.nif ?? '',
    morada: props.empresa?.morada ?? '',
    codigo_postal: props.empresa?.codigo_postal ?? '',
    localidade: props.empresa?.localidade ?? '',
})

function submit() {
    form.post('/configuracoes/empresa')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Configuração da Empresa</h1>

                <Link href="/configuracoes" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 space-y-5">
                <div>
                    <label class="text-sm font-medium">Nome *</label>
                    <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">{{ form.errors.nome }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Número Contribuinte</label>
                    <input v-model="form.nif" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium">Morada</label>
                    <input v-model="form.morada" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Código Postal</label>
                        <input v-model="form.codigo_postal" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Localidade</label>
                        <input v-model="form.localidade" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Guardar Empresa
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
