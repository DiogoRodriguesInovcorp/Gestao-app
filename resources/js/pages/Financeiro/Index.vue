<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { FileText, CreditCard, Banknote } from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/faturas-fornecedor" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><FileText class="w-4 h-4" /> Faturas Fornecedores</h2>
                    <p class="text-sm text-gray-500">Gestão de faturas de fornecedores.</p>
                </Link>

                <Link href="/conta-corrente-clientes" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><CreditCard class="w-4 h-4" /> Conta Corrente Clientes</h2>
                    <p class="text-sm text-gray-500">Gestão de contas correntes de clientes.</p>
                </Link>

                <Link href="/conta-corrente-fornecedores" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><CreditCard class="w-4 h-4" /> Conta Corrente Fornecedores</h2>
                    <p class="text-sm text-gray-500">Gestão de contas correntes de fornecedores.</p>
                </Link>

                <Link href="/contas-bancarias" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Banknote class="w-4 h-4" /> Contas Bancárias</h2>
                    <p class="text-sm text-gray-500">Gestão de contas bancárias.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
