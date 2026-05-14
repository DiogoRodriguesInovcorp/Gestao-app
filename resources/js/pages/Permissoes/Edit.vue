<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    role: Object,
    permissions: Array
})

const form = useForm({
    name: props.role.name,
    permissions: props.role.permissions.map(p => p.name),
})

const menus = [
    'clientes',
    'fornecedores',
    'contactos',
    'propostas',
    'encomendas',
    'faturas_fornecedor',
    'arquivo',
    'calendario',
    'utilizadores',
    'configuracoes',
]

const actions = ['create', 'read', 'update', 'delete']

function togglePermission(permissionName) {
    if (form.permissions.includes(permissionName)) {
        form.permissions = form.permissions.filter(p => p !== permissionName)
    } else {
        form.permissions.push(permissionName)
    }
}

function submit() {
    form.put(`/permissoes/${props.role.id}`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Editar Grupo</h1>

                <Link href="/permissoes" class="border px-4 py-2 rounded-lg hover:bg-gray-100">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 space-y-6">
                <div>
                    <label class="text-sm font-medium">Nome do Grupo *</label>
                    <input
                        v-model="form.name"
                        :disabled="role.name === 'admin'"
                        class="mt-1 w-full border rounded-lg px-3 py-2 disabled:bg-gray-100"
                    />
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left">Menu</th>
                                <th v-for="action in actions" :key="action" class="p-3 text-center">
                                    {{ action }}
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="menu in menus" :key="menu" class="border-t">
                                <td class="p-3 font-medium">{{ menu }}</td>

                                <td v-for="action in actions" :key="action" class="p-3 text-center">
                                    <input
                                        type="checkbox"
                                        :checked="form.permissions.includes(`${menu}.${action}`)"
                                        @change="togglePermission(`${menu}.${action}`)"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
