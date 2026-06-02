<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Bot } from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/crm-chat" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Bot class="w-4 h-4" /> Chat CRM</h2>
                    <p class="text-sm text-gray-500">Configure o chatbot para atendimento ao cliente.</p>
                </Link>

                <Link href="/ai-suggestions" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Bot class="w-4 h-4" /> Sugestões de IA</h2>
                    <p class="text-sm text-gray-500">Receba sugestões geradas por inteligência artificial.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
