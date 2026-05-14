<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    clientes: Array,
    fornecedores: Array,
    artigos: Array
})

const linhas = ref([
    { artigo_id: '', fornecedor_id: '', quantidade: 1, preco: 0 }
])

const form = useForm({
    cliente_id: '',
    estado: 'rascunho',
    linhas: linhas.value
})

function adicionarLinha() {
    linhas.value.push({ artigo_id: '', fornecedor_id: '', quantidade: 1, preco: 0 })
}

function removerLinha(index) {
    linhas.value.splice(index, 1)
}

function submit() {
    form.linhas = linhas.value
    form.post('/encomendas')
}
</script>

<template>
<AppLayout>

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Nova Encomenda</h1>

        <Link href="/encomendas" class="border px-4 py-2 rounded-lg">
            Voltar
        </Link>
    </div>

    <!-- CLIENTE -->
    <div class="bg-white p-4 rounded-xl shadow mb-6">
        <label class="block mb-2 font-medium">Cliente</label>

        <select v-model="form.cliente_id" class="w-full border rounded p-2">
            <option value="">Selecionar cliente</option>
            <option v-for="c in clientes" :key="c.id" :value="c.id">
                {{ c.nome }}
            </option>
        </select>
    </div>

    <!-- LINHAS -->
    <div class="bg-white p-4 rounded-xl shadow">

        <div class="flex justify-between mb-4">
            <h2 class="font-bold">Linhas</h2>

            <button @click="adicionarLinha" class="bg-green-500 text-white px-3 py-1 rounded">
                + Linha
            </button>
        </div>

        <div v-for="(linha, index) in linhas" :key="index" class="grid grid-cols-5 gap-2 mb-2">

            <!-- ARTIGO -->
            <select v-model="linha.artigo_id" class="border p-2">
                <option value="">Artigo</option>
                <option v-for="a in artigos" :value="a.id">
                    {{ a.nome }}
                </option>
            </select>

            <!-- FORNECEDOR -->
            <select v-model="linha.fornecedor_id" class="border p-2">
                <option value="">Fornecedor</option>
                <option v-for="f in fornecedores" :value="f.id">
                    {{ f.nome }}
                </option>
            </select>

            <!-- QTD -->
            <input type="number" v-model="linha.quantidade" class="border p-2" min="1" />

            <!-- PREÇO -->
            <input type="number" v-model="linha.preco" class="border p-2" min="0" step="0.01" />

            <!-- REMOVE -->
            <button @click="removerLinha(index)" class="text-red-600">
                X
            </button>

        </div>

    </div>

    <!-- ESTADO -->
    <div class="mt-4">
        <label class="mr-2">Estado:</label>

        <select v-model="form.estado" class="border p-2">
            <option value="rascunho">Rascunho</option>
            <option value="fechado">Fechado</option>
        </select>
    </div>

    <!-- SUBMIT -->
    <div class="mt-6">
        <button @click="submit" class="bg-blue-600 text-white px-5 py-2 rounded">
            Guardar Encomenda
        </button>
    </div>

</div>

</AppLayout>
</template>