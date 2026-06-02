<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    artigo: Object,
    lines: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold">
                        {{ artigo.nome }}
                    </h1>

                    <p class="text-gray-500">
                        Negócios onde este produto aparece.
                    </p>
                </div>

                <Link
                    href="/deals-product-stats"
                    class="text-blue-600 hover:underline"
                >
                    Voltar
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Negócio</th>
                            <th class="p-3">Cliente</th>
                            <th class="p-3">Responsável</th>
                            <th class="p-3">Quantidade</th>
                            <th class="p-3">Valor</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="line in lines"
                            :key="line.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3">
                                <Link
                                    :href="`/deals/${line.deal.id}`"
                                    class="text-blue-600 hover:underline"
                                >
                                    {{ line.deal.title }}
                                </Link>
                            </td>

                            <td class="p-3">
                                {{ line.deal.entidade?.nome ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ line.deal.owner?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ line.quantity }}
                            </td>

                            <td class="p-3 font-bold text-blue-600">
                                €{{ (line.quantity * line.unit_price).toFixed(2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="lines.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Este produto ainda não aparece em negócios.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
