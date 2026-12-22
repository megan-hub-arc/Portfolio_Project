<script setup lang="ts">
import { experience } from '@/data/profile';
</script>

<template>
    <section id="experience" class="scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20">
        <div class="mx-auto max-w-3xl">
            <h2 class="mb-10 text-center text-3xl font-bold tracking-tight">
                Education and Experience
            </h2>
            <div class="overflow-x-auto rounded-xl border bg-card shadow-xs">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/60">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">
                                Year
                            </th>
                            <th scope="col" class="px-4 py-3 font-semibold">
                                Education / Experience
                            </th>
                            <th scope="col" class="px-4 py-3 font-semibold">
                                Institution / Project
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="item in experience" :key="item.role">
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ item.year }}
                            </td>
                            <td class="px-4 py-3">{{ item.role }}</td>
                            <td class="px-4 py-3">{{ item.place }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>
