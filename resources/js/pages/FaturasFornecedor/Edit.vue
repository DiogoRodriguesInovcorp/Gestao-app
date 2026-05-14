<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    fatura: Object,
    fornecedores: Array
})

const form = useForm({
    _method: 'put',
    numero: props.fatura.numero ?? '',
    data_fatura: props.fatura.data_fatura ?? '',
    data_vencimento: props.fatura.data_vencimento ?? '',
    fornecedor_id: props.fatura.fornecedor_id ?? '',
    valor_total: props.fatura.valor_total ?? '',
    estado: props.fatura.estado ?? 'pendente',

    documento: null,
    comprovativo: null,

    enviar_email: false,
})

function submit() {
    form.post(`/faturas-fornecedor/${props.fatura.id}`, {
        forceFormData: true,
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">
                        Editar Fatura Fornecedor
                    </h1>

                    <p class="text-sm text-gray-500">
                        Atualizar estado e comprovativos.
                    </p>
                </div>

                <Link
                    href="/faturas-fornecedor"
                    class="px-4 py-2 rounded-lg border hover:bg-gray-100"
                >
                    Voltar
                </Link>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-xl shadow p-6 space-y-6"
            >

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium">Número *</label>

                        <input
                            v-model="form.numero"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />

                        <p v-if="form.errors.numero" class="text-red-500 text-sm mt-1">
                            {{ form.errors.numero }}
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Fornecedor *</label>

                        <select
                            v-model="form.fornecedor_id"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        >
                            <option value="">Selecionar fornecedor</option>

                            <option
                                v-for="f in fornecedores"
                                :key="f.id"
                                :value="f.id"
                            >
                                {{ f.nome }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Data Fatura *</label>

                        <input
                            type="date"
                            v-model="form.data_fatura"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Data Vencimento *</label>

                        <input
                            type="date"
                            v-model="form.data_vencimento"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Valor Total *</label>

                        <input
                            type="number"
                            step="0.01"
                            v-model="form.valor_total"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Estado *</label>

                        <select
                            v-model="form.estado"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                        >
                            <option value="pendente">Pendente</option>
                            <option value="paga">Paga</option>
                        </select>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium">
                            Comprovativo Pagamento
                        </label>

                        <input
                            type="file"
                            @input="form.comprovativo = $event.target.files[0]"
                            class="mt-1 w-full border p-2 rounded-lg"
                        />
                    </div>

                </div>

                <label
                    v-if="form.estado === 'paga'"
                    class="flex items-center gap-2"
                >
                    <input
                        type="checkbox"
                        v-model="form.enviar_email"
                    />

                    Enviar comprovativo por email ao fornecedor
                </label>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
                    >
                        Guardar Alterações
                    </button>
                </div>

            </form>
        </div>
    </AppLayout>
</template>
