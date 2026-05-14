<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    contacto: Object,
    entidades: Array
})

const form = useForm({
    entidade_id: props.contacto.entidade_id ?? '',
    nome: props.contacto.nome ?? '',
    apelido: props.contacto.apelido ?? '',
    funcao: props.contacto.funcao ?? '',
    telefone: props.contacto.telefone ?? '',
    telemovel: props.contacto.telemovel ?? '',
    email: props.contacto.email ?? '',
    rgpd: Boolean(props.contacto.rgpd),
    observacoes: props.contacto.observacoes ?? '',
    ativo: Boolean(props.contacto.ativo),
})

function submit() {
    form.put(`/contactos/${props.contacto.id}`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Editar Contacto</h1>
                    <p class="text-sm text-gray-500">{{ contacto.nome }} {{ contacto.apelido }}</p>
                </div>

                <Link href="/contactos" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl shadow space-y-5">
                <div>
                    <label class="text-sm font-medium">Entidade *</label>
                    <select v-model="form.entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Selecionar entidade</option>
                        <option v-for="e in entidades" :key="e.id" :value="e.id">
                            {{ e.nome }} - {{ e.tipo }}
                        </option>
                    </select>
                    <p v-if="form.errors.entidade_id" class="text-red-500 text-sm mt-1">
                        {{ form.errors.entidade_id }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome *</label>
                        <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">{{ form.errors.nome }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Apelido</label>
                        <input v-model="form.apelido" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Função</label>
                        <input v-model="form.funcao" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telefone</label>
                        <input v-model="form.telefone" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telemóvel</label>
                        <input v-model="form.telemovel" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Observações</label>
                    <textarea v-model="form.observacoes" rows="4" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2">
                        <input v-model="form.rgpd" type="checkbox" />
                        Consentimento RGPD
                    </label>

                    <label class="flex items-center gap-2">
                        <input v-model="form.ativo" type="checkbox" />
                        Ativo
                    </label>
                </div>

                <div class="flex justify-end">
                    <button :disabled="form.processing" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50">
                        Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>