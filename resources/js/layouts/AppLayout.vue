<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'

import {
    LayoutGrid,
    Users,
    Truck,
    Contact,
    FileText,
    Package,
    Receipt,
    CreditCard,
    FolderOpen,
    Calendar,
    Shield,
    Settings,
    BookOpen,
    Building2,
    Globe,
    Percent,
    History,
    Wrench,
    CheckCircle,
    Briefcase,
    Bot,
    Handshake,
} from 'lucide-vue-next'

const page = usePage()

function can(permission) {
    return page.props.auth?.permissions?.includes(permission)
}

function logout() {
    router.post('/logout')
}

function destino(url) {
    return page.props.auth?.user ? url : '/login'
}

function canTenant(permission) {
    return page.props.auth?.tenant_permissions?.includes(permission)
}

function switchTenant(id) {
    router.post(`/tenants/${id}/switch`, {}, {
        preserveScroll: true,
    })
}

function alterarPlano(id) {
    if (confirm('Alterar para este plano?')) {
        router.post('/billing/change-plan', {
            plan_id: id,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                router.reload({
                    only: ['tenant', 'usage', 'logs'],
                })
            },
        })
    }
}

</script>

<template>
    <div class="flex h-screen bg-base-100">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-base-200 p-4 flex flex-col">

            <h1 class="flex items-center gap-2 p-2 rounded hover:bg-base-300"><Settings class="w-4 h-4" /> Gestão</h1>

            <div class="mb-6 flex gap-2">
                <Link
                    v-if="!$page.props.auth?.user"
                    :href="destino('/login')"
                    class="text-sm px-3 py-2 rounded bg-blue-600 text-white"
                >
                    Login
                </Link>

                <Link
                    v-if="!$page.props.auth?.user"
                    :href="destino('/register')"
                    class="text-sm px-3 py-2 rounded border"
                >
                    Register
                </Link>

                <div
                    v-if="$page.props.auth?.user"
                    class="flex items-center gap-2"
                >
                    <span class="text-sm">
                        Olá, {{ $page.props.auth.user.name }}
                    </span>

                    <button
                        @click="logout"
                        class="text-sm px-3 py-2 text-blue-700 hover:text-blue-900"
                    >
                        Sair
                    </button>
                </div>
            </div>

            <nav class="space-y-2 text-sm">

                <Link href="/" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <LayoutGrid class="w-4 h-4" />
                    Dashboard
                </Link>

                <Link
                    :href="destino('/crm-dashboard')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <LayoutGrid class="w-4 h-4" />
                    CRM Dashboard
                </Link>

                <div class="mt-4 font-semibold text-xs opacity-60">WORKSPACE</div>

                <div
                    v-if="$page.props.auth?.user" class="mb-1 p-3 bg-base-300 rounded-xl text-sm">
                    <div class="text-xs opacity-60 mb-1">
                        Workspace ativo
                    </div>

                    <select
                        v-if="$page.props.tenants?.length"
                        :value="$page.props.tenant?.id"
                        @change="switchTenant($event.target.value)" class="w-full border rounded-lg px-2 py-2 bg-white">
                        <option
                            v-for="tenant in $page.props.tenants"
                            :key="tenant.id"
                            :value="tenant.id">
                            {{ tenant.name }}
                        </option>
                    </select>

                    <Link
                        href="/tenants/create"
                        class="block mt-2 text-xs text-blue-600 hover:underline">
                        + Criar workspace
                    </Link>
                </div>

                <Link
                    :href="destino('/tenants')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Building2 class="w-4 h-4" />
                    Tenants
                </Link>

                <Link
                    :href="destino('/tenant/settings')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Settings class="w-4 h-4" />
                    Definições Workspace
                </Link>

                <Link
                    :href="destino('/onboarding')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <CheckCircle class="w-4 h-4" />
                    Onboarding
                </Link>

                <Link
                    :href="destino('/billing')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <CreditCard class="w-4 h-4" />
                    Billing
                </Link>

                <div class="mt-4 font-semibold text-xs opacity-60">MENUS</div>

                <Link
                    :href="destino('/gestao')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Users class="w-4 h-4" />
                    Gestão
                </Link>

                <Link
                    :href="destino('/comercial')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Package class="w-4 h-4" />
                    Comercial
                </Link>

                <Link
                    :href="destino('/financeiro')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <CreditCard class="w-4 h-4" />
                    Financeiro
                </Link>

                <Link
                    :href="destino('/outros')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <FolderOpen class="w-4 h-4" />
                    Outros
                </Link>

                <Link
                    :href="destino('/crm')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Handshake class="w-4 h-4" />
                    CRM
                </Link>

                <Link
                    :href="destino('/help-bots')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Bot class="w-4 h-4" />
                    CRM Bots
                </Link>

                <div v-if="can('configuracoes.read')" class="mt-4 font-semibold text-xs opacity-60">CONFIGURAÇÕES</div>

                <Link
                    v-if="can('permissoes.read') || can('utilizadores.read')"
                    :href="destino('/acessos')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Shield class="w-4 h-4" />
                    Gestão de Acessos
                </Link>

                <Link
                    v-if="can('configuracoes.read')" :href="destino('/configuracoes')" class="flex items-center gap-2 p-2 rounded hover:bg-base-300">
                    <Settings class="w-4 h-4" />
                    Configurações
                </Link>

            </nav>

        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-8 overflow-y-auto relative bg-slate-50">
            <div
                v-if="$page.props.tenant?.settings?.trial_ending_soon"
                class="mb-4 bg-yellow-100 text-yellow-800 px-4 py-3 rounded-lg"
            >
                O trial deste workspace está quase a terminar.
            </div>

            <div
                v-if="$page.props.tenant?.settings?.trial_expired"
                class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded-lg"
            >
                O trial deste workspace terminou. Atualiza o plano para continuar.
            </div>
            <slot />
        </main>

    </div>
</template>
