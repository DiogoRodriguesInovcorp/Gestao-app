<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Calendar, Folder } from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/calendario" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Calendar class="w-4 h-4" /> Calendário</h2>
                    <p class="text-sm text-gray-500">Gestão de eventos e atividades.</p>
                </Link>

                <Link href="/arquivo" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Folder class="w-4 h-4" /> Arquivo</h2>
                    <p class="text-sm text-gray-500">Gestão de documentos e arquivos.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
