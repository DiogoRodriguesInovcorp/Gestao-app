<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

function apagar(id) {
    if (confirm('Apagar artigo?')) {
        router.delete(`/artigos/${id}`)
    }
}

defineProps({
    artigos: Array
})
</script>

<template>
<AppLayout>

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Artigos</h1>

        <Link
            href="/artigos/create"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            + Novo Artigo
        </Link>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Referência</th>
                    <th class="p-3 text-left">Nome</th>
                    <th class="p-3 text-left">Preço</th>
                    <th class="p-3 text-left">Ações</th>
                </tr>
            </thead>

            <tbody>

                <tr
                    v-for="artigo in artigos"
                    :key="artigo.id"
                    class="border-t"
                >
                    <td class="p-3">{{ artigo.referencia }}</td>
                    <td class="p-3">{{ artigo.nome }}</td>
                    <td class="p-3">{{ artigo.preco }}€</td>

                    <td class="p-3 flex gap-2">

                        <Link
                            :href="`/artigos/${artigo.id}/edit`"
                            class="text-yellow-600"
                        >
                            Editar
                        </Link>

                        <button
                            @click="apagar(artigo.id)"
                            class="text-red-600"
                        >
                            Apagar
                        </button>

                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</AppLayout>
</template>
