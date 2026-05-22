<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    name: '',
})

function submit() {
    form.post('/tenants')
}
</script>

<template>
    <AppLayout>

        <div class="max-w-2xl mx-auto">

            <div class="mb-6">
                <h1 class="text-2xl font-bold">
                    Criar Tenant
                </h1>

                <p class="text-gray-500 text-sm">
                    Cria um novo workspace.
                </p>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-xl shadow p-6 space-y-4"
            >

                <div>
                    <label class="text-sm font-medium">
                        Nome
                    </label>

                    <input
                        v-model="form.name"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Ex: Memo Studio"
                    />

                    <p
                        v-if="form.errors.name"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="flex justify-end">
                    <button
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                    >
                        Criar Tenant
                    </button>
                </div>

            </form>

        </div>

    </AppLayout>
</template>
