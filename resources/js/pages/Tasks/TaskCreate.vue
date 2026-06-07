<template>
	<div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
		<div class="mb-8">
			<h2 class="text-2xl font-black text-slate-800 tracking-tight">Create New Task</h2>
		</div>

		<Form :validation-schema="schema" @submit="onSubmit" v-slot="{ errors, isSubmitting }">
			<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
				
				<div class="md:col-span-2">
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Task Name</label>
					<Field name="task_name" type="text" placeholder="e.g. Design System Audit"
						class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all"
						:class="{'border-red-500 bg-red-50': errors.task_name}" />
					<ErrorMessage name="task_name" class="text-red-500 text-xs mt-2" />
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Related Project</label>
					<Field name="project_id" as="select" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-indigo-500">
						<option value="" disabled>Select a project</option>
						<option v-for="p in projects" :key="p.id" :value="p.id">{{ p.project_name }}</option>
					</Field>
					<ErrorMessage name="project_id" class="text-red-500 text-xs mt-2" />
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Assigned To</label>
					<Field name="assigned_to" type="text" placeholder="UserID"
						class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500" />
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Status</label>
					<Field name="status" as="select" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-indigo-500">
						<option value="todo">To Do</option>
						<option value="in_progress">In Progress</option>
						<option value="completed">Completed</option>
					</Field>
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Priority</label>
					<Field name="priority" as="select" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-indigo-500">
						<option value="low">Low</option>
						<option value="medium">Medium</option>
						<option value="high">High</option>
					</Field>
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Start Date</label>
					<Field name="start_date" type="date" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500" />
				</div>

				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">End Date</label>
					<Field name="end_date" type="date" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500" />
					<ErrorMessage name="end_date" class="text-red-500 text-xs mt-2" />
				</div>

				<div class="md:col-span-2">
					<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Task Description</label>
					<Field name="description" as="textarea" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500" />
				</div>
			</div>

			<div class="mt-10 flex gap-4">
				<button type="submit" :disabled="isSubmitting"
					class="flex-1 bg-indigo-600 text-white py-4 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all disabled:opacity-50">
					Create
				</button>
				<router-link to="/tasks" class="px-8 py-4 border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50 transition-all">
					Cancel
				</router-link>
			</div>
		</Form>
	</div>
</template>

<script setup>
	import { ref, onMounted } from 'vue';
	import { Form, Field, ErrorMessage } from 'vee-validate';
	import * as yup from 'yup';
	import axios from 'axios';
	import { useRouter } from 'vue-router';

	const router = useRouter();
	const projects = ref([]);

	// Schema with logic: End Date cannot be before Start Date
	const schema = yup.object({
		task_name: yup.string().required('Task name is required').min(3),
		project_id: yup.number().required('Select a project'),
		start_date: yup.date().required('Start date is required'),
		end_date: yup.date()
			.required('End date is required')
			.min(yup.ref('start_date'), 'End date cannot be earlier than start date'),
	});

	const fetchProjects = async () => {
		const res = await axios.get('/api/projects');
		projects.value = res.data.data;
	};

	const onSubmit = async (values) => {
		try {
			await axios.post('/api/tasks', values);
			router.push('/tasks');
		} catch (err) {
			alert(err.response?.data?.message || "Operation failed");
		}
	};

	onMounted(fetchProjects);
</script>