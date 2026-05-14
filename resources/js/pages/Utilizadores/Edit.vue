<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    utilizador: Object,
    roles: Array
})

const form = useForm({
    name: props.utilizador.name ?? '',
    email: props.utilizador.email ?? '',
    telemovel: props.utilizador.telemovel ?? '',
    password: '',
    ativo: Boolean(props.utilizador.ativo),
    role: props.utilizador.roles?.[0]?.name ?? '',
})

function submit() {
    form.put(`/utilizadores/${props.utilizador.id}`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Editar Utilizador</h1>

                <Link href="/utilizadores" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl shadow space-y-5">
                <div>
                    <label class="text-sm font-medium">Nome *</label>
                    <input v-model="form.name" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Email *</label>
                    <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Telemóvel</label>
                    <input v-model="form.telemovel" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium">Nova password</label>
                    <input v-model="form.password" type="password" placeholder="Deixar vazio para manter" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Grupo de Permissões *</label>
                    <select v-model="form.role" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="">Selecionar grupo</option>
                        <option v-for="role in roles" :key="role.id" :value="role.name">
                            {{ role.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.role" class="text-red-500 text-sm mt-1">
                        {{ form.errors.role }}
                    </p>
                </div>

                <label class="flex items-center gap-2">
                    <input v-model="form.ativo" type="checkbox" />
                    Ativo
                </label>

                <div class="flex justify-end">
                    <button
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
