<template>
    <div class="min-h-screen bg-gray-50 flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div>
            <slot name="logo" />
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">
            <slot />
        </div>
    </div>
</template>
