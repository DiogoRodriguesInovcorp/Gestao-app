<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { FileText, Package, Factory, Wrench } from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/propostas" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><FileText class="w-4 h-4" /> Propostas</h2>
                    <p class="text-sm text-gray-500">Gestão de propostas.</p>
                </Link>

                <Link href="/encomendas" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Package class="w-4 h-4" /> Encomendas</h2>
                    <p class="text-sm text-gray-500">Gestão de encomendas.</p>
                </Link>

                <Link href="/encomendas-fornecedor" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Factory class="w-4 h-4" /> Encomendas Fornecedor</h2>
                    <p class="text-sm text-gray-500">Gestão de encomendas de fornecedores.</p>
                </Link>

                <Link href="/ordens-trabalho" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Wrench class="w-4 h-4" /> Ordens de Trabalho</h2>
                    <p class="text-sm text-gray-500">Gestão de ordens de trabalho.</p>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
