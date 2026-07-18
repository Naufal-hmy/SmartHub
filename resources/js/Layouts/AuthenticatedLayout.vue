<template>
    <div class="min-h-screen bg-gray-50 flex">
        <!-- Mobile sidebar overlay -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75" @click="sidebarOpen = false" aria-hidden="true"></div>
            <div class="relative flex w-full max-w-xs flex-1 flex-col bg-white pt-5 pb-4">
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" @click="sidebarOpen = false">
                        <span class="sr-only">Close sidebar</span>
                        <XMarkIcon class="h-6 w-6 text-white" aria-hidden="true" />
                    </button>
                </div>
                <div class="flex flex-shrink-0 items-center px-4">
                    <span class="text-xl font-bold text-indigo-600">Smart-Hub</span>
                </div>
                <div class="mt-5 h-0 flex-1 overflow-y-auto">
                    <nav class="px-2 space-y-1">
                        <!-- Same links as desktop -->
                        <Link href="/equipments" :class="['flex items-center px-2 py-2 text-base font-medium rounded-md', $page.url.startsWith('/equipments') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']" @click="sidebarOpen = false">
                            <CubeIcon class="mr-4 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/equipments') ? 'text-indigo-500' : 'text-gray-400'" />
                            Master Data
                        </Link>
                        <Link href="/bookings" :class="['flex items-center px-2 py-2 text-base font-medium rounded-md', $page.url.startsWith('/bookings') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']" @click="sidebarOpen = false">
                            <ClipboardDocumentListIcon class="mr-4 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/bookings') ? 'text-indigo-500' : 'text-gray-400'" />
                            Data Peminjaman
                        </Link>
                        <Link v-if="$page.props.auth.user.role === 'superadmin'" href="/users" :class="['flex items-center px-2 py-2 text-base font-medium rounded-md', $page.url.startsWith('/users') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']" @click="sidebarOpen = false">
                            <UsersIcon class="mr-4 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/users') ? 'text-indigo-500' : 'text-gray-400'" />
                            Manage Users
                        </Link>
                        <Link v-if="$page.props.auth.user.role === 'member'" href="/dashboard" :class="['flex items-center px-2 py-2 text-base font-medium rounded-md', $page.url.startsWith('/dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']" @click="sidebarOpen = false">
                            <DeviceTabletIcon class="mr-4 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/dashboard') ? 'text-indigo-500' : 'text-gray-400'" />
                            Dashboard
                        </Link>
                    </nav>
                </div>
            </div>
            <div class="w-14 flex-shrink-0" aria-hidden="true"></div>
        </div>

        <!-- Static Desktop Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">
            <div class="h-16 flex items-center px-6 border-b border-gray-200">
                <span class="text-xl font-bold text-indigo-600">Smart-Hub</span>
            </div>
            
            <nav class="flex-1 px-4 py-4 space-y-1">
                <template v-if="true">
                    <Link href="/equipments" :class="['flex items-center px-2 py-2 text-sm font-medium rounded-md', $page.url.startsWith('/equipments') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']">
                        <CubeIcon class="mr-3 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/equipments') ? 'text-indigo-500' : 'text-gray-400'" aria-hidden="true" />
                        Master Data
                    </Link>
                    <Link href="/bookings" :class="['flex items-center px-2 py-2 text-sm font-medium rounded-md', $page.url.startsWith('/bookings') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']">
                        <ClipboardDocumentListIcon class="mr-3 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/bookings') ? 'text-indigo-500' : 'text-gray-400'" aria-hidden="true" />
                        Data Peminjaman
                    </Link>
                    <Link v-if="$page.props.auth.user.role === 'superadmin'" href="/users" :class="['flex items-center px-2 py-2 text-sm font-medium rounded-md', $page.url.startsWith('/users') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']">
                        <UsersIcon class="mr-3 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/users') ? 'text-indigo-500' : 'text-gray-400'" aria-hidden="true" />
                        Manage Users
                    </Link>
                </template>
                <template v-if="$page.props.auth.user.role === 'member'">
                    <Link href="/dashboard" :class="['flex items-center px-2 py-2 text-sm font-medium rounded-md', $page.url.startsWith('/dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900']">
                        <DeviceTabletIcon class="mr-3 flex-shrink-0 h-6 w-6" :class="$page.url.startsWith('/dashboard') ? 'text-indigo-500' : 'text-gray-400'" aria-hidden="true" />
                        Dashboard
                    </Link>
                </template>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top header -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 sm:px-6">
                <!-- Mobile menu button -->
                <button type="button" @click="sidebarOpen = true" class="md:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <Bars3Icon class="h-6 w-6" aria-hidden="true" />
                </button>

                <div class="flex-1 px-4 flex justify-between">
                    <div class="flex-1 flex">
                        <!-- Space for breadcrumbs or search -->
                    </div>
                    <div class="ml-4 flex items-center md:ml-6">
                        <div class="relative">
                            <span class="text-sm font-medium text-gray-700 mr-4">{{ $page.props.auth.user.name }}</span>
                            <Link href="/logout" method="post" as="button" class="text-sm text-red-600 hover:text-red-900 font-medium">Logout</Link>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-4 sm:p-6 lg:p-8">
                <!-- Flash Message -->
                <div v-if="$page.props.flash.message || $page.props.flash.success" class="mb-4 rounded-md bg-green-50 p-4 border border-green-200">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <CheckCircleIcon class="h-5 w-5 text-green-400" aria-hidden="true" />
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ $page.props.flash.message || $page.props.flash.success }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="$page.props.flash.error" class="mb-4 rounded-md bg-red-50 p-4 border border-red-200">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
                        </div>
                    </div>
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { 
    CubeIcon, 
    ClipboardDocumentListIcon, 
    UsersIcon, 
    DeviceTabletIcon,
    Bars3Icon,
    XMarkIcon,
    CheckCircleIcon
} from '@heroicons/vue/24/outline';

const sidebarOpen = ref(false);
</script>
