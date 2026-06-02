<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { User, Mail, Phone, Building2 } from 'lucide-vue-next'

defineProps({
    person: Object,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">
                        {{ person.name }}
                    </h1>

                    <p class="text-gray-500">
                        Contacto CRM
                    </p>
                </div>

                <Link
                    href="/people"
                    class="px-4 py-2 border rounded-xl hover:bg-gray-50"
                >
                    Voltar
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <User class="w-5 h-5 text-blue-600" />
                        <h2 class="font-bold">
                            Informação
                        </h2>
                    </div>

                    <div class="space-y-4">

                        <div>
                            <p class="text-xs text-gray-400">
                                Nome
                            </p>

                            <p class="font-medium">
                                {{ person.name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">
                                Email
                            </p>

                            <p>
                                {{ person.email || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">
                                Telefone
                            </p>

                            <p>
                                {{ person.phone || '-' }}
                            </p>
                        </div>

                    </div>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                    <div class="flex items-center gap-3 mb-5">
                        <Building2 class="w-5 h-5 text-blue-600" />

                        <h2 class="font-bold">
                            Negócios associados
                        </h2>
                    </div>

                    <div
                        v-if="!person.deals?.length"
                        class="text-gray-400"
                    >
                        Sem negócios associados.
                    </div>

                    <div
                        v-for="deal in person.deals"
                        :key="deal.id"
                        class="border-b py-3 last:border-0"
                    >
                        <Link
                            :href="`/deals/${deal.id}`"
                            class="font-medium text-blue-600 hover:underline"
                        >
                            {{ deal.title }}
                        </Link>

                        <p class="text-sm text-gray-500">
                            {{ deal.stage }}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </AppLayout>
</template>
