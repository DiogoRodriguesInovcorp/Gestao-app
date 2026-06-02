<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Users, Briefcase, Package, Wrench, FileText} from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/people" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Users class="w-4 h-4" /> Pessoas</h2>
                    <p class="text-sm text-gray-500">Gestão de pessoas.</p>
                </Link>

                <Link href="/deals" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Briefcase class="w-4 h-4" /> Negócios</h2>
                    <p class="text-sm text-gray-500">Gestão de negócios.</p>
                </Link>

                <Link href="/deals-product-stats" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Package class="w-4 h-4" /> Estatísticas</h2>
                    <p class="text-sm text-gray-500">Visualização de estatísticas.</p>
                </Link>

                <Link href="/deal-automations" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Wrench class="w-4 h-4" /> Automação</h2>
                    <p class="text-sm text-gray-500">Automatize processos de negócios.</p>
                </Link>

                <Link href="/lead-forms" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><FileText class="w-4 h-4" /> Formulários de Lead</h2>
                    <p class="text-sm text-gray-500">Crie e gerencie formulários para capturar leads.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
