<script setup>
import { computed, onMounted, onUnmounted, ref, defineProps } from 'vue';

const props = defineProps({
    align: {
        type: String,
        default: 'right',
    },
    width: {
        type: String,
        default: '48',
    },
    contentClasses: {
        type: Array,
        default: () => ['shadow shadow-lg', 'bg-white'],
    },
    fullscreenOnMobile: {
        type: Boolean,
        default: false,
    },
});

let open = ref(false);

const closeOnEscape = (e) => {
    if (open.value && e.key === 'Escape') {
        open.value = false;
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

const widthClass = computed(() => {
    const widths = props.fullscreenOnMobile
        ? { '48': 'lg:w-48', '60': 'lg:w-60', '72': 'lg:w-72' }
        : { '48': 'w-48', '60': 'w-60', '72': 'w-72' };

    return widths[props.width.toString()];
});

const alignmentClasses = computed(() => {
    if (props.align === 'left') {
        return props.fullscreenOnMobile
            ? 'lg:ltr:origin-top-left lg:rtl:origin-top-right lg:start-0'
            : 'ltr:origin-top-left rtl:origin-top-right start-0';
    }

    if (props.align === 'right') {
        return props.fullscreenOnMobile
            ? 'lg:ltr:origin-top-right lg:rtl:origin-top-left lg:end-0'
            : 'ltr:origin-top-right rtl:origin-top-left end-0';
    }

    return 'origin-top';
});

const panelClasses = computed(() => props.fullscreenOnMobile
    ? 'fixed inset-0 z-50 w-screen overflow-y-auto rounded-none lg:absolute lg:inset-auto lg:mt-2 lg:overflow-visible lg:rounded-md lg:shadow-lg'
    : 'absolute z-50 mt-2 rounded-md shadow-lg');
</script>

<template>
    <div class="relative">
        <div @click="open = ! open">
            <slot name="trigger" />
        </div>

        <!-- Full Screen Dropdown Overlay -->
        <div v-show="open" class="fixed inset-0 z-40" @click="open = false" />

        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <div
                v-show="open"
                :class="[panelClasses, widthClass, alignmentClasses]"
                style="display: none;"
                @click="open = false"
            >
                <div
                    class="rounded-md ring-1 ring-black ring-opacity-5"
                    :class="[
                        contentClasses,
                        fullscreenOnMobile && 'min-h-full rounded-none ring-0 lg:min-h-0 lg:rounded-md lg:ring-1',
                    ]"
                >
                    <button
                        v-if="fullscreenOnMobile"
                        type="button"
                        aria-label="Fechar menu"
                        class="fixed right-4 top-4 z-[60] inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-gray-700 shadow-md ring-1 ring-gray-200 lg:hidden dark:bg-gray-800 dark:text-white dark:ring-gray-700"
                        @click.stop="open = false"
                    >
                        <svg
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <slot name="content" />
                </div>
            </div>
        </transition>
    </div>
</template>
