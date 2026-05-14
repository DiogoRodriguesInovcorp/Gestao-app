<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

function submit() {
    form.post('/register')
}
</script>

<template>
    <AppLayout>
        <div class="min-h-[70vh] flex items-center justify-center">
            <form @submit.prevent="submit" class="bg-white p-8 rounded-xl shadow w-full max-w-sm space-y-4">
                <h1 class="text-2xl font-bold text-center">Registar</h1>

                <input v-model="form.name" placeholder="Nome" class="w-full border p-2 rounded" />
                <p v-if="form.errors.name" class="text-red-500 text-sm">{{ form.errors.name }}</p>

                <input v-model="form.email" type="email" placeholder="Email" class="w-full border p-2 rounded" />
                <p v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</p>

                <input v-model="form.password" type="password" placeholder="Password" class="w-full border p-2 rounded" />
                <p v-if="form.errors.password" class="text-red-500 text-sm">{{ form.errors.password }}</p>

                <input v-model="form.password_confirmation" type="password" placeholder="Confirmar Password" class="w-full border p-2 rounded" />

                <button class="w-full bg-blue-600 text-white py-2 rounded">
                    Criar conta
                </button>

                <div class="text-center text-sm">
                    Já tens conta?
                    <Link href="/login" class="text-blue-600 hover:underline">
                        Entrar
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
