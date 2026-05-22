<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Building2, Image, Palette } from 'lucide-vue-next'

const props = defineProps({
    tenant: Object,
})

const form = useForm({
    name: props.tenant?.name ?? '',
    primary_color: props.tenant?.settings?.primary_color ?? '#2563eb',
    logo: null,
})

function submit() {
    form.post('/tenant/settings', {
        forceFormData: true,
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Definições do Workspace</h1>
                <p class="text-gray-500">
                    Personaliza o tenant ativo e o branding da tua organização.
                </p>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow p-8 space-y-8">
                <div class="flex items-center gap-4 border-b pb-6">
                    <div
                        class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-2xl font-bold"
                        :style="{ backgroundColor: form.primary_color }"
                    >
                        {{ form.name ? form.name.charAt(0).toUpperCase() : 'W' }}
                    </div>

                    <div>
                        <h2 class="text-xl font-bold">
                            {{ form.name || 'Workspace' }}
                        </h2>
                        <p class="text-sm text-gray-500">
                            Pré-visualização do workspace.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="flex items-center gap-2 text-sm font-medium mb-1">
                            <Building2 class="w-4 h-4" />
                            Nome do workspace
                        </label>

                        <input
                            v-model="form.name"
                            class="w-full border rounded-lg px-3 py-2"
                            placeholder="Ex: Invocorp"
                        />

                        <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-sm font-medium mb-1">
                            <Palette class="w-4 h-4" />
                            Cor principal
                        </label>

                        <div class="flex items-center gap-3">
                            <input
                                v-model="form.primary_color"
                                type="color"
                                class="w-14 h-11 border rounded-lg cursor-pointer"
                            />

                            <input
                                v-model="form.primary_color"
                                class="flex-1 border rounded-lg px-3 py-2"
                            />
                        </div>
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 text-sm font-medium mb-1">
                        <Image class="w-4 h-4" />
                        Logo do workspace
                    </label>

                    <input
                        type="file"
                        @change="form.logo = $event.target.files[0]"
                        class="block w-full border rounded-lg px-3 py-2"
                    />

                    <p class="text-xs text-gray-500 mt-1">
                        Formatos permitidos: PNG, JPG ou JPEG.
                    </p>
                </div>

                <div class="flex justify-end border-t pt-6">
                    <button
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
