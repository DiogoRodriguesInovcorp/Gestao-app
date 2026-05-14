<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    conta: Object
})

const form = useForm({
    banco: props.conta.banco ?? '',
    iban: props.conta.iban ?? '',
    bic: props.conta.bic ?? '',
    saldo_inicial: props.conta.saldo_inicial ?? 0,
    ativo: Boolean(props.conta.ativo),
})

function submit() {
    form.put(`/contas-bancarias/${props.conta.id}`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Editar Conta Bancária</h1>

                <Link href="/contas-bancarias" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 space-y-5">
                <div>
                    <label class="text-sm font-medium">Banco *</label>
                    <input v-model="form.banco" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.banco" class="text-red-500 text-sm mt-1">{{ form.errors.banco }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">IBAN *</label>
                    <input v-model="form.iban" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.iban" class="text-red-500 text-sm mt-1">{{ form.errors.iban }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">BIC/SWIFT</label>
                    <input v-model="form.bic" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium">Saldo Inicial</label>
                    <input type="number" step="0.01" v-model="form.saldo_inicial" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <label class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.ativo" />
                    Ativa
                </label>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
