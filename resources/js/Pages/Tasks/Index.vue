<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    tasks: Array,
});

const form = useForm({});

const deleteTask = (id) => {
    if (confirm('Are you sure you want to delete this task?')) {
        form.delete(route('tasks.destroy', id));
    }
};
</script>

<template>
    <Head title="Tasks" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Task Management</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between mb-4">
                        <Link :href="route('tasks.create')" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Create New Task</Link>
                    </div>

                    <table class="min-w-full bg-white border">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b">Title</th>
                                <th class="py-2 px-4 border-b">Status</th>
                                <th class="py-2 px-4 border-b">Priority</th>
                                <th class="py-2 px-4 border-b">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="task in tasks" :key="task.id" class="text-center">
                                <td class="py-2 px-4 border-b">{{ task.title }}</td>
                                <td class="py-2 px-4 border-b">{{ task.status }}</td>
                                <td class="py-2 px-4 border-b">{{ task.priority }}</td>
                                <td class="py-2 px-4 border-b">
                                    <Link :href="route('tasks.edit', task.id)" class="text-yellow-500 mr-2">Edit</Link>
                                    <button @click="deleteTask(task.id)" class="text-red-500">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="tasks.length === 0">
                                <td colspan="4" class="py-4 text-center text-gray-500">No tasks found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>