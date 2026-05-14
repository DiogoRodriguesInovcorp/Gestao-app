<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Package, Factory, Globe, Percent, FileText } from 'lucide-vue-next'    
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/artigos" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Package class="w-4 h-4" /> Artigos</h2>
                    <p class="text-sm text-gray-500">Gestão de artigos.</p>
                </Link>

                <Link href="/configuracoes/empresa" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Factory class="w-4 h-4" /> Empresa</h2>
                    <p class="text-sm text-gray-500">Dados da empresa.</p>
                </Link>

                <Link href="/configuracoes/paises" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Globe class="w-4 h-4" /> Países</h2>
                    <p class="text-sm text-gray-500">Tabela de países.</p>
                </Link>

                <Link href="/configuracoes/iva" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Percent class="w-4 h-4" /> IVA</h2>
                    <p class="text-sm text-gray-500">Taxas de IVA.</p>
                </Link>

                <Link href="/logs" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><FileText class="w-4 h-4" /> Logs</h2>
                    <p class="text-sm text-gray-500">Registo de atividades.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
