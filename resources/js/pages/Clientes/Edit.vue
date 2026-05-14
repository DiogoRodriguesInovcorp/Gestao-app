<script setup>
    import AppLayout from '@/layouts/AppLayout.vue'
    import { useForm, Link } from '@inertiajs/vue3'

    const props = defineProps({
        cliente: Object
    })

    const form = useForm({
        nif: props.cliente.nif ?? '',
        nome: props.cliente.nome ?? '',
        morada: props.cliente.morada ?? '',
        codigo_postal: props.cliente.codigo_postal ?? '',
        localidade: props.cliente.localidade ?? '',
        pais: props.cliente.pais ?? '',
        telefone: props.cliente.telefone ?? '',
        telemovel: props.cliente.telemovel ?? '',
        website: props.cliente.website ?? '',
        email: props.cliente.email ?? '',
        rgpd: Boolean(props.cliente.rgpd),
        observacoes: props.cliente.observacoes ?? '',
        ativo: Boolean(props.cliente.ativo),
    })

    function submit() {
        form.put(`/clientes/${props.cliente.id}`)
    }
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Editar Cliente</h1>
                    <p class="text-sm text-gray-500">{{ cliente.nome }}</p>
                </div>

                <Link href="/clientes" class="px-4 py-2 rounded-lg border hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">NIF *</label>
                        <input v-model="form.nif" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nif" class="text-red-500 text-sm mt-1">{{ form.errors.nif }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nome *</label>
                        <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.nome" class="text-red-500 text-sm mt-1">{{ form.errors.nome }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Morada</label>
                        <input v-model="form.morada" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Código Postal</label>
                        <input v-model="form.codigo_postal" placeholder="1234-567" class="mt-1 w-full border rounded-lg px-3 py-2" />
                        <p v-if="form.errors.codigo_postal" class="text-red-500 text-sm mt-1">{{ form.errors.codigo_postal }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Localidade</label>
                        <input v-model="form.localidade" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">País</label>
                        <input v-model="form.pais" class="mt-1 w-full border rounded-lg px-3 py-2" />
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
                        <label class="text-sm font-medium">Website</label>
                        <input v-model="form.website" class="mt-1 w-full border rounded-lg px-3 py-2" />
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
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
                    >
                        Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
