<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import { ref } from 'vue';
var showCube = ref(false);
var size = ref(null);
var first_name = ref(null);
const boxes = ref([]);
const timer = ref(0);
let interval = ref(null);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

const renderCubeMatrix = () => {
    showCube.value = true;
    console.log(first_name.value);
    const total = size.value * 4;
    boxes.value = Array(total).fill('red');
    const random = Math.floor(Math.random() * total);
    boxes.value[random] = 'yellow';
    console.log(boxes.value);

    interval = setInterval(() => {
        timer.value++;
    });
};

const clickCube = (index) => {
    console.log('123', index);
    if (boxes.value[index] !== 'yellow') return;
    boxes.value[index] = 'green';

    const remaining = boxes.value
        .map((b, i) => (b === 'red' ? i : null))
        .filter((i) => i !== null);

    if (remaining.length === 0) {
        clearInterval(interval);
    }

    //save to db logic goes here
    //

    const nextOnes = remaining[Math.floor(Math.random() * remaining.length)];
    boxes.value[nextOnes] = 'yellow';
};
</script>
<style>
@keyframes rotate {
    0% {
        transform: rotateX(0deg) rotateY(0deg);
    }
    100% {
        transform: rotateX(360deg) rotateY(360deg);
    }
}
.face {
    backface-visibility: inherit;
}
</style>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <form>
                <div class="mb-6 grid gap-6 md:grid-cols-2">
                    <div>
                        <label
                            for="first_name"
                            class="text-heading mb-2.5 block text-sm font-medium"
                            >Name</label
                        >
                        <input
                            type="text"
                            id="first_name"
                            class="bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand placeholder:text-body block w-full border px-3 py-2.5 text-sm shadow-xs"
                            placeholder="John"
                            v-model="first_name"
                            required
                        />
                    </div>
                    <div>
                        <label
                            for="size"
                            class="text-heading mb-2.5 block text-sm font-medium"
                            >Size</label
                        >
                        <input
                            type="number"
                            id="size"
                            class="bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-brand focus:border-brand placeholder:text-body block w-full border px-3 py-2.5 text-sm shadow-xs"
                            v-model="size"
                            required
                        />
                    </div>
                </div>
                <button
                    type="button"
                    v-on:click="renderCubeMatrix"
                    class="bg-brand hover:bg-brand-strong focus:ring-brand-medium rounded-base box-border border border-transparent bg-black px-4 py-2.5 text-sm leading-5 font-medium text-white shadow-xs focus:ring-4 focus:outline-none"
                >
                    Start
                </button>
            </form>
            <div v-show="showCube">
                <div class="relative h-40 w-40" v-for="(box, index) in boxes">
                    <!-- Cube -->
                    <div class="animate-cube relative">
                        <!-- Cube Faces -->
                        <div
                            class="face rotateX(-90deg) translateZ(80px) absolute h-40 w-40 transform border-2 border-red-300"
                            :class="{
                                'bg-red-500/80': box === 'red',
                                'bg-yellow-500/80': box === 'yellow',
                                'bg-green-500/80': box === 'green',
                            }"
                            v-on:click="clickCube(index)"
                        ></div>
                    </div>
                </div>
                <h2>Time: {{ timer }}</h2>
            </div>
        </div>
    </AppLayout>
</template>
