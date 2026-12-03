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
        ? { '48': 'lg:w-48' }
        : { '48': 'w-48' };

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
    ? 'fixed inset-0 z-50 w-screen overflow-y-auto rounded-none lg:absolute lg:inset-auto lg:mt-2 lg:w-auto lg:overflow-visible lg:rounded-md lg:shadow-lg'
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
                    <slot name="content" />
                </div>
            </div>
        </transition>
    </div>
</template>
