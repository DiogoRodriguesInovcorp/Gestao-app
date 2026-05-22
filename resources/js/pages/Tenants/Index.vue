<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
    tenants: Array,
    activeTenantId: Number,
})

function switchTenant(id) {
    router.post(`/tenants/${id}/switch`)
}
</script>

<template>
    <AppLayout>

        <div class="max-w-5xl mx-auto">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">
                        Tenants
                    </h1>

                    <p class="text-gray-500 text-sm">
                        Gere os teus workspaces.
                    </p>
                </div>

                <Link
                    href="/tenants/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg"
                >
                    + Novo Tenant
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div
                    v-for="tenant in tenants"
                    :key="tenant.id"
                    class="bg-white rounded-xl shadow p-5 border"
                    :class="tenant.id === activeTenantId
                        ? 'border-blue-600'
                        : 'border-transparent'"
                >
                    <div class="flex justify-between items-start">

                        <div>
                            <h2 class="text-lg font-bold">
                                {{ tenant.name }}
                            </h2>

                            <p class="text-sm text-gray-500">
                                {{ tenant.slug }}
                            </p>
                        </div>

                        <span
                            v-if="tenant.id === activeTenantId"
                            class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded"
                        >
                            Ativo
                        </span>

                    </div>

                    <div class="mt-4">
                        <button
                            v-if="tenant.id !== activeTenantId"
                            @click="switchTenant(tenant.id)"
                            class="bg-gray-900 text-white px-4 py-2 rounded-lg"
                        >
                            Entrar
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </AppLayout>
</template>
