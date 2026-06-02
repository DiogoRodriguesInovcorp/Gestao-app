<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router, useForm } from '@inertiajs/vue3'

defineProps({
    forms: Array,
})

const form = useForm({
    name: '',
    success_message: 'Obrigado pelo contacto. Vamos responder brevemente.',
    active: true,
    captcha_enabled: true,
})

function submit() {
    form.post('/lead-forms', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function apagar(id) {
    if (confirm('Apagar formulário?')) {
        router.delete(`/lead-forms/${id}`, {
            preserveScroll: true,
        })
    }
}

function copiar(slug) {
    const iframe = `<iframe src="${window.location.origin}/lead/${slug}" width="100%" height="700" style="border:0;border-radius:12px;"></iframe>`

    navigator.clipboard.writeText(iframe)

    alert('Código iframe copiado.')
}

</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Formulários de Leads</h1>
                <p class="text-gray-500">
                    Cria formulários públicos para gerar leads automaticamente.
                </p>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4"
            >
                <div>
                    <label class="text-sm font-medium">Nome</label>
                    <input
                        v-model="form.name"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Ex: Pedido de contacto"
                    />
                </div>

                <div>
                    <label class="text-sm font-medium">Mensagem de confirmação</label>
                    <textarea
                        v-model="form.success_message"
                        rows="3"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                    ></textarea>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.active" type="checkbox" />
                    Ativo
                </label>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.captcha_enabled" type="checkbox" />
                    Captcha ativo
                </label>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Criar formulário
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Link público</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Submissões</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="leadForm in forms"
                            :key="leadForm.id"
                            class="border-t"
                        >
                            <td class="p-3 font-medium">
                                {{ leadForm.name }}
                            </td>

                            <td class="p-3 space-x-3">
                                <button
                                    @click="copiar(leadForm.slug)"
                                    class="text-blue-600 hover:underline"
                                >
                                    Copiar iframe
                                </button>

                                <a
                                    :href="`/lead/${leadForm.slug}`"
                                    target="_blank"
                                    class="text-gray-600 hover:underline"
                                >
                                    Abrir
                                </a>
                            </td>

                            <td class="p-3">
                                <span
                                    class="px-2 py-1 rounded text-xs"
                                    :class="leadForm.active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                >
                                    {{ leadForm.active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>

                            <td class="p-3">
                                {{ leadForm.submissions_count ?? 0 }}
                                <Link
                                    :href="`/lead-forms/${leadForm.id}/submissions`"
                                    class="text-blue-600 hover:underline mr-3"
                                >
                                    Submissões
                                </Link>
                            </td>

                            <td class="p-3">
                                <button
                                    @click="apagar(leadForm.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="forms.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem formulários.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
