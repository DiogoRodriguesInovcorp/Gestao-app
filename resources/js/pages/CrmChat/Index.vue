<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { Bot, User } from 'lucide-vue-next'

defineProps({
    conversation: Object,
})

const form = useForm({
    message: '',
})

function submit() {
    form.post('/crm-chat/ask', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

const sugestoes = [
    'Qual o volume total do pipeline?',
    'Qual o volume em negociação?',
    'Quantos negócios existem?',
    'Mostra contactos',
    'Quantas entidades tenho?',
]

function usarSugestao(texto) {
    form.message = texto
}

</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto h-[calc(100vh-5rem)] flex flex-col">
            <div class="mb-6">
                <h1 class="text-3xl font-bold">Chat Inteligente CRM</h1>
                <p class="text-gray-500">
                    Faz perguntas sobre negócios, contactos e pipeline.
                </p>
            </div>



            <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 overflow-y-auto space-y-4">
                <div
                    v-if="!conversation?.messages?.length"
                    class="text-center text-gray-400 mt-20"
                >
                    Ainda não existem mensagens. Faz a primeira pergunta.
            </div>


            <div class="mb-4 flex flex-wrap gap-2">
                <button
                    v-for="sugestao in sugestoes"
                    :key="sugestao"
                    @click="usarSugestao(sugestao)"
                    class="bg-white border border-gray-100 shadow-sm px-3 py-2 rounded-xl text-sm hover:bg-blue-50 hover:text-blue-700 transition"
                >
                    {{ sugestao }}
                </button>
            </div>

                <div
                    v-for="message in conversation?.messages ?? []"
                    :key="message.id"
                    class="flex gap-3"
                    :class="message.role === 'user' ? 'justify-end' : 'justify-start'"
                >
                    <div
                        v-if="message.role === 'assistant'"
                        class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center"
                    >
                        <Bot class="w-5 h-5" />
                    </div>

                    <div
                        class="max-w-[70%] rounded-2xl px-4 py-3 text-sm"
                        :class="message.role === 'user'
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-100 text-gray-800'"
                    >
                        <div class="whitespace-pre-line">
                            {{ message.content }}
                        </div>

                        <div
                            v-if="message.metadata?.actions?.length"
                            class="mt-3 flex flex-wrap gap-2"
                        >
                            <Link
                                v-for="action in message.metadata.actions"
                                :key="action.url"
                                :href="action.url"
                                class="bg-white text-blue-600 border border-blue-100 px-3 py-1.5 rounded-lg text-xs hover:bg-blue-50"
                            >
                                {{ action.label }}
                            </Link>
                        </div>
                    </div>

                    <div
                        v-if="message.role === 'user'"
                        class="w-9 h-9 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center"
                    >
                        <User class="w-5 h-5" />
                    </div>
                </div>
            </div>

            <form
                @submit.prevent="submit"
                class="mt-4 bg-white rounded-2xl shadow-sm border border-gray-100 p-4 flex gap-3"
            >
                <input
                    v-model="form.message"
                    class="flex-1 border rounded-xl px-4 py-3"
                    placeholder="Ex: Qual o volume em negociação?"
                />

                <button
                    class="bg-blue-600 text-white px-6 rounded-xl"
                    :disabled="form.processing"
                >
                    Enviar
                </button>
            </form>
        </div>
    </AppLayout>
</template>
