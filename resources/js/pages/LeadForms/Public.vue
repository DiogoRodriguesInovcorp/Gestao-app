<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({
    form: Object,
})

const leadForm = useForm({
    name: '',
    email: '',
    phone: '',
    company: '',
    message: '',
    captcha_answer: '',
})

function submit(slug) {
    leadForm.post(`/lead/${slug}`)
}
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl shadow-xl w-full max-w-2xl p-8">
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold">
                    {{ form.name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Preencha o formulário e entraremos em contacto.
                </p>
            </div>

            <form
                @submit.prevent="submit(form.slug)"
                class="space-y-5"
            >
                <div>
                    <label class="text-sm font-medium">Nome</label>

                    <input
                        v-model="leadForm.name"
                        class="mt-1 w-full border rounded-xl px-4 py-3"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Email</label>

                        <input
                            v-model="leadForm.email"
                            type="email"
                            class="mt-1 w-full border rounded-xl px-4 py-3"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telefone</label>

                        <input
                            v-model="leadForm.phone"
                            class="mt-1 w-full border rounded-xl px-4 py-3"
                        />
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Empresa</label>

                    <input
                        v-model="leadForm.company"
                        class="mt-1 w-full border rounded-xl px-4 py-3"
                    />
                </div>

                <div>
                    <label class="text-sm font-medium">Mensagem</label>

                    <textarea
                        v-model="leadForm.message"
                        rows="5"
                        class="mt-1 w-full border rounded-xl px-4 py-3"
                    ></textarea>
                </div>

                <div v-if="form.captcha_enabled">
                    <label class="text-sm font-medium">Verificação</label>
                    <p class="text-sm text-gray-500 mb-1">Quanto é 3 + 4?</p>

                    <input
                        v-model="leadForm.captcha_answer"
                        class="mt-1 w-full border rounded-xl px-4 py-3"
                        placeholder="Resposta"
                    />

                    <p v-if="leadForm.errors.captcha_answer" class="text-red-500 text-sm mt-1">
                        {{ leadForm.errors.captcha_answer }}
                    </p>
                </div>

                <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-medium"
                    :disabled="leadForm.processing"
                >
                    Enviar pedido
                </button>
            </form>

            <div
                v-if="$page.props.flash.success"
                class="mt-6 bg-green-50 text-green-700 p-4 rounded-xl"
            >
                {{ $page.props.flash.success }}
            </div>
        </div>
    </div>
</template>
