<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    fornecedor: Object
})

const form = useForm({
    nif: props.fornecedor.nif,
    nome: props.fornecedor.nome,
    morada: props.fornecedor.morada,
    codigo_postal: props.fornecedor.codigo_postal,
    localidade: props.fornecedor.localidade,
    pais: props.fornecedor.pais,
    telefone: props.fornecedor.telefone,
    telemovel: props.fornecedor.telemovel,
    website: props.fornecedor.website,
    email: props.fornecedor.email,
    rgpd: Boolean(props.fornecedor.rgpd),
    observacoes: props.fornecedor.observacoes,
    ativo: Boolean(props.fornecedor.ativo),
})

function submit() {
    form.put(`/fornecedores/${props.fornecedor.id}`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Editar Fornecedor</h1>

                <Link href="/fornecedores" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl shadow space-y-4">

                <label class="block font-medium">NIF</label>
                <input v-model="form.nif" class="input" />
                <label class="block font-medium">Nome</label>
                <input v-model="form.nome" class="input" />
                <label class="block font-medium">Morada</label>
                <input v-model="form.morada" class="input" />
                <label class="block font-medium">Código Postal</label>
                <input v-model="form.codigo_postal" class="input" />
                <label class="block font-medium">Localidade</label>
                <input v-model="form.localidade" class="input" />
                <label class="block font-medium">País</label>
                <input v-model="form.pais" class="input" />
                <label class="block font-medium">Telefone</label>
                <input v-model="form.telefone" class="input" />
                <label class="block font-medium">Telemóvel</label>
                <input v-model="form.telemovel" class="input" />
                <label class="block font-medium">Website</label>
                <input v-model="form.website" class="input" />
                <label class="block font-medium">Email</label>
                <input v-model="form.email" class="input" />

                <label class="block font-medium">Observações</label>
                <textarea v-model="form.observacoes" class="input"></textarea>

                <div class="flex gap-4">
                    <label><input type="checkbox" v-model="form.rgpd" /> RGPD</label>
                    <label><input type="checkbox" v-model="form.ativo" /> Ativo</label>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Atualizar
                </button>

            </form>
        </div>
    </AppLayout>
</template>
