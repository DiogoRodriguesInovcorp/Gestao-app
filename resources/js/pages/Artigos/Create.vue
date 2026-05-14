<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
    referencia: '',
    nome: '',
    descricao: '',
    preco: '',
    iva: '',
    observacoes: '',
    ativo: true
})

function submit() {
    form.post('/artigos')
}
</script>

<template>
<AppLayout>

<div class="max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Novo Artigo</h1>

        <Link href="/artigos" class="border px-4 py-2 rounded">
            Voltar
        </Link>
    </div>

    <div class="bg-white rounded-xl shadow p-6 space-y-4">

        <div>
            <label class="block mb-1">Referência</label>

            <input
                v-model="form.referencia"
                class="w-full border p-2 rounded"
            >
        </div>

        <div>
            <label class="block mb-1">Nome</label>

            <input
                v-model="form.nome"
                class="w-full border p-2 rounded"
            >
        </div>

        <div>
            <label class="block mb-1">Descrição</label>

            <textarea
                v-model="form.descricao"
                class="w-full border p-2 rounded"
            ></textarea>
        </div>

        <div>
            <label class="block mb-1">Preço</label>

            <input
                type="number"
                step="0.01"
                v-model="form.preco"
                class="w-full border p-2 rounded"
            >
        </div>

        <div>
            <label class="block mb-1">IVA (%)</label>

            <input
                type="number"
                step="0.01"
                v-model="form.iva"
                class="w-full border p-2 rounded"
            >
        </div>

        <div>
            <label class="block mb-1">Observações</label>

            <textarea
                v-model="form.observacoes"
                class="w-full border p-2 rounded"
            ></textarea>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" v-model="form.ativo">

            Ativo
        </label>

        <button
            @click="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Guardar
        </button>

    </div>

</div>

</AppLayout>
</template>
