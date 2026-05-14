<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    contactos: Array
})

function apagarContacto(id) {
    if (confirm('Tens a certeza que queres apagar este contacto?')) {
        router.delete(`/contactos/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Contactos</h1>
                    <p class="text-sm text-gray-500">Gestão de contactos das entidades.</p>
                </div>

                <Link href="/contactos/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    + Novo Contacto
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Apelido</th>
                            <th class="p-3">Função</th>
                            <th class="p-3">Entidade</th>
                            <th class="p-3">Telefone</th>
                            <th class="p-3">Telemóvel</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="c in contactos" :key="c.id" class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ c.nome }}</td>
                            <td class="p-3">{{ c.apelido }}</td>
                            <td class="p-3">{{ c.funcao }}</td>
                            <td class="p-3">{{ c.entidade?.nome }}</td>
                            <td class="p-3">{{ c.telefone }}</td>
                            <td class="p-3">{{ c.telemovel }}</td>
                            <td class="p-3">{{ c.email }}</td>

                            <td class="p-3 flex gap-3">
                                <Link :href="`/contactos/${c.id}/edit`" class="text-blue-600 hover:underline">
                                    Editar
                                </Link>

                                <button @click="apagarContacto(c.id)" class="text-red-600 hover:underline">
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="contactos.length === 0" class="p-6 text-center text-gray-400">
                    Sem contactos ainda.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
