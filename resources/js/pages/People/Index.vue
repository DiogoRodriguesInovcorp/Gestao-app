<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    people: Array,
})

function apagar(id) {
    if (confirm('Apagar pessoa?')) {
        router.delete(`/people/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Pessoas</h1>
                    <p class="text-sm text-gray-500">
                        Contactos individuais associados às entidades.
                    </p>
                </div>

                <Link
                    href="/people/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                >
                    + Nova Pessoa
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Entidade</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Telefone</th>
                            <th class="p-3">Função</th>
                            <th class="p-3 w-32">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="person in people"
                            :key="person.id"
                            class="hover:bg-gray-50 cursor-pointer"
                            @click="$inertia.visit(`/people/${person.id}`)"
                        >
                            <td class="p-3 font-medium">{{ person.name }}</td>
                            <td class="p-3">{{ person.entidade?.nome ?? '-' }}</td>
                            <td class="p-3">{{ person.email ?? '-' }}</td>
                            <td class="p-3">{{ person.phone ?? '-' }}</td>
                            <td class="p-3">{{ person.position ?? '-' }}</td>

                            <td class="p-3">
                                <button
                                    @click="apagar(person.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="people.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem pessoas.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
