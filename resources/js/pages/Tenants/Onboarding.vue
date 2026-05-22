<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { CheckCircle, Circle, Palette, Users, Shield } from 'lucide-vue-next'

defineProps({
    tenant: Object,
    checklist: Object,
})

function concluir() {
    router.post('/onboarding/complete')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Configuração inicial</h1>
                <p class="text-gray-500">
                    Completa os primeiros passos do workspace.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow p-8 space-y-5">
                <Link href="/tenant/settings" class="flex items-center justify-between border rounded-xl p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <Palette class="w-5 h-5" />
                        <div>
                            <h2 class="font-bold">Personalizar branding</h2>
                            <p class="text-sm text-gray-500">Define logo e cor principal.</p>
                        </div>
                    </div>

                    <CheckCircle v-if="checklist.branding" class="w-6 h-6 text-green-600" />
                    <Circle v-else class="w-6 h-6 text-gray-400" />
                </Link>

                <Link href="/utilizadores" class="flex items-center justify-between border rounded-xl p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <Users class="w-5 h-5" />
                        <div>
                            <h2 class="font-bold">Adicionar utilizadores</h2>
                            <p class="text-sm text-gray-500">Convida ou cria membros da equipa.</p>
                        </div>
                    </div>

                    <CheckCircle v-if="checklist.utilizadores" class="w-6 h-6 text-green-600" />
                    <Circle v-else class="w-6 h-6 text-gray-400" />
                </Link>

                <Link href="/permissoes" class="flex items-center justify-between border rounded-xl p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <Shield class="w-5 h-5" />
                        <div>
                            <h2 class="font-bold">Rever permissões</h2>
                            <p class="text-sm text-gray-500">Garante que os acessos estão corretos.</p>
                        </div>
                    </div>

                    <CheckCircle v-if="checklist.permissoes" class="w-6 h-6 text-green-600" />
                    <Circle v-else class="w-6 h-6 text-gray-400" />
                </Link>

                <div class="flex justify-end pt-4 border-t">
                    <button
                        @click="concluir"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg"
                    >
                        Concluir onboarding
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
