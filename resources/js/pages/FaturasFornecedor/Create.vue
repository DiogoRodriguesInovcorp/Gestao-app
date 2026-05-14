<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

defineProps({
    fornecedores: Array
})

const form = useForm({
    numero: '',
    data_fatura: '',
    data_vencimento: '',
    fornecedor_id: '',
    valor_total: '',
    estado: 'pendente',
    documento: null,
    comprovativo: null,
})

function submit() {
    form.post('/faturas-fornecedor', {
        forceFormData: true
    })
}
</script>

<template>
<AppLayout>

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Nova Fatura</h1>
            <p class="text-sm text-gray-500">Registar fatura de fornecedor</p>
        </div>

        <Link href="/faturas-fornecedor"
              class="border px-4 py-2 rounded-lg">
            Voltar
        </Link>
    </div>

    <form @submit.prevent="submit"
          class="bg-white p-6 rounded-xl shadow space-y-5">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label>Número</label>
                <input v-model="form.numero" class="w-full border p-2 rounded" />
            </div>

            <div>
                <label>Fornecedor</label>
                <select v-model="form.fornecedor_id" class="w-full border p-2 rounded">
                    <option value="">Selecionar</option>
                    <option v-for="f in fornecedores" :value="f.id">
                        {{ f.nome }}
                    </option>
                </select>
            </div>

            <div>
                <label>Data Fatura</label>
                <input type="date" v-model="form.data_fatura" class="w-full border p-2 rounded" />
            </div>

            <div>
                <label>Data Vencimento</label>
                <input type="date" v-model="form.data_vencimento" class="w-full border p-2 rounded" />
            </div>

            <div>
                <label>Valor (€)</label>
                <input type="number" v-model="form.valor_total" step="0.01" class="w-full border p-2 rounded" />
            </div>

            <div>
                <label>Estado</label>
                <select v-model="form.estado" class="w-full border p-2 rounded">
                    <option value="pendente">Pendente</option>
                    <option value="paga">Paga</option>
                </select>
            </div>

        </div>

        <!-- Uploads -->

        <div>
            <label>Comprovativo</label>
            <input class="mt-1 w-full border p-2 rounded-lg" type="file" @change="e => form.comprovativo = e.target.files[0]" />
        </div>

        <div class="flex justify-end">
            <button class="bg-blue-600 text-white px-5 py-2 rounded">
                Guardar Fatura
            </button>
        </div>

    </form>

</div>

</AppLayout>
</template>
