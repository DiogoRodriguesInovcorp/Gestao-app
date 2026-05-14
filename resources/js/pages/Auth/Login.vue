<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

function submit() {
    form.post('/login')
}
</script>

<template>
    <AppLayout>
        <div class="min-h-[70vh] flex items-center justify-center">
            <form @submit.prevent="submit" class="bg-white p-8 rounded-xl shadow w-full max-w-sm space-y-4">
                <h1 class="text-2xl font-bold text-center">Login</h1>

                <input v-model="form.email" type="email" placeholder="Email" class="w-full border p-2 rounded" />
                <p v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</p>

                <input v-model="form.password" type="password" placeholder="Password" class="w-full border p-2 rounded" />
                <p v-if="form.errors.password" class="text-red-500 text-sm">{{ form.errors.password }}</p>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.remember" type="checkbox" />
                    Lembrar-me
                </label>

                <button class="w-full bg-blue-600 text-white py-2 rounded">
                    Entrar
                </button>

                <div class="text-center text-sm">
                    Ainda não tens conta?
                    <Link href="/register" class="text-blue-600 hover:underline">
                        Registar
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
