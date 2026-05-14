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
        <main class="flex-1 p-6 overflow-y-auto relative">
            <slot />
        </main>

    </div>
</template>
