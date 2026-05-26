<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

// Menerima data tasks beserta relasi creator & attachments dari Controller
const props = defineProps({
    tasks: Array,
});

// Form untuk aksi Delete Task
const deleteForm = useForm({});

const deleteTask = (id) => {
    if (confirm('Are you sure you want to delete this task?')) {
        deleteForm.delete(route('tasks.destroy', id));
    }
};

// Form untuk aksi Upload Attachment
const uploadForm = useForm({
    file: null,
});

const submitUpload = (taskId) => {
    uploadForm.post(route('attachments.store', taskId), {
        onSuccess: () => {
            uploadForm.reset();
            alert('File uploaded successfully!');
        },
    });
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
                <div v-if="$page.props.flash && $page.props.flash.message" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
                    {{ $page.props.flash.message }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-700">All Tasks List</h3>
                        <Link :href="route('tasks.create')" class="px-4 py-2 bg-blue-500 text-white font-medium rounded shadow hover:bg-blue-600 transition duration-150">
                            + Create New Task
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left border-b">Task Details</th>
                                    <th class="py-3 px-6 text-center border-b">Status</th>
                                    <th class="py-3 px-6 text-center border-b">Priority</th>
                                    <th class="py-3 px-6 text-left border-b">Attachments & Upload</th>
                                    <th class="py-3 px-6 text-center border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                <tr v-for="task in tasks" :key="task.id" class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-4 px-6 text-left whitespace-normal max-w-xs">
                                        <div class="font-bold text-gray-800 text-base mb-1">{{ task.title }}</div>
                                        <p class="text-gray-500 text-xs line-clamp-2">{{ task.description || 'No description provided.' }}</p>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <span :class="{
                                            'bg-yellow-100 text-yellow-700': task.status === 'pending',
                                            'bg-blue-100 text-blue-700': task.status === 'in_progress',
                                            'bg-green-100 text-green-700': task.status === 'completed'
                                        }" class="py-1 px-3 rounded-full text-xs font-semibold uppercase">
                                            {{ task.status.replace('_', ' ') }}
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <span :class="{
                                            'text-green-600 font-bold': task.priority === 'low',
                                            'text-orange-500 font-bold': task.priority === 'medium',
                                            'text-red-600 font-bold': task.priority === 'high'
                                        }" class="text-xs uppercase">
                                            {{ task.priority }}
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-left max-w-sm">
                                        <div class="mb-2">
                                            <span class="text-xs font-semibold text-gray-500 block mb-1">Files Attached:</span>
                                            <ul v-if="task.attachments && task.attachments.length > 0" class="space-y-1">
                                                <li v-for="file in task.attachments" :key="file.id" class="text-xs">
                                                    <a :href="file.file_path" target="_blank" class="text-blue-600 hover:underline font-medium break-all">
                                                        📎 {{ file.file_name }} <span class="text-gray-400">({{ file.file_size }})</span>
                                                    </a>
                                                </li>
                                            </ul>
                                            <span v-else class="text-xs text-gray-400 italic block">No attachments yet.</span>
                                        </div>
                                        
                                        <form @submit.prevent="submitUpload(task.id)" class="mt-3 flex items-center space-x-1 bg-gray-50 p-1.5 rounded border border-gray-200">
                                            <input type="file" @input="uploadForm.file = $event.target.files[0]" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300" required />
                                            <button type="submit" :disabled="uploadForm.processing" class="text-xs bg-green-600 text-white px-2.5 py-1 rounded font-medium hover:bg-green-700 disabled:opacity-50 transition">
                                                {{ uploadForm.processing ? '...' : 'Upload' }}
                                            </button>
                                        </form>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <div class="flex item-center justify-center space-x-3">
                                            <Link :href="route('tasks.edit', task.id)" class="text-yellow-600 font-medium hover:text-yellow-700 transition">
                                                Edit
                                            </Link>
                                            <button @click="deleteTask(task.id)" class="text-red-600 font-medium hover:text-red-700 transition">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr v-if="tasks.length === 0">
                                    <td colspan="5" class="py-8 text-center text-gray-400 italic bg-gray-50">
                                        No tasks found. Click "Create New Task" to add one.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>