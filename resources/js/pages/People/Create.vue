<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineProps({
    entidades: Array,
})

const form = useForm({
    entidade_id: '',
    name: '',
    email: '',
    phone: '',
    position: '',
    notes: '',
})

function submit() {
    form.post('/people')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Nova Pessoa</h1>
                    <p class="text-sm text-gray-500">
                        Regista um contacto individual.
                    </p>
                </div>

                <Link href="/people" class="text-blue-600 hover:underline">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div>
                    <label class="text-sm font-medium">Entidade</label>
                    <select v-model="form.entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Sem entidade</option>
                        <option v-for="entidade in entidades" :key="entidade.id" :value="entidade.id">
                            {{ entidade.nome }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium">Nome</label>
                    <input v-model="form.name" class="mt-1 w-full border rounded-lg px-3 py-2">
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telefone</label>
                        <input v-model="form.phone" class="mt-1 w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Função</label>
                    <input v-model="form.position" class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="text-sm font-medium">Notas</label>
                    <textarea v-model="form.notes" rows="4" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <Link href="/people" class="px-4 py-2 border rounded-lg">
                        Cancelar
                    </Link>

                    <button
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                        :disabled="form.processing"
                    >
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
