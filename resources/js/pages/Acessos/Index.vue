

<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Users, Shield } from 'lucide-vue-next'
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Configurações</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <Link href="/utilizadores" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Users class="w-4 h-4" /> Utilizadores</h2>
                    <p class="text-sm text-gray-500">Gestão de utilizadores.</p>
                </Link>

                <Link href="/permissoes" class="bg-white p-6 rounded-xl shadow hover:shadow-md">
                    <h2 class="font-bold text-lg"><Shield class="w-4 h-4" />Permissões</h2>
                    <p class="text-sm text-gray-500">Gestão de permissões.</p>
                </Link>

            </div>
        </div>
    </AppLayout>
</template>
