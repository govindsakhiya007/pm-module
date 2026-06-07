<template>
	<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md border border-slate-200">
		<div class="mb-8 border-b border-slate-100 pb-4">
			<h2 class="text-2xl font-extrabold text-slate-800">
				Create New Project
			</h2>
			<p class="text-slate-500 text-sm">Fill in the details below to initialize a new company project.</p>
		</div>

		<Form :validation-schema="schema" @submit="handleCreate" v-slot="{ errors, isSubmitting }">
			
			<div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
				
				<div class="md:col-span-2">
					<label class="block text-sm font-bold text-slate-700 mb-1.5">Project Name</label>
					<Field 
						name="project_name" 
						v-model="form.project_name" 
						type="text" 
						class="w-full px-4 py-2.5 rounded-lg border outline-none transition-all duration-200 focus:ring-2 focus:ring-blue-500/20"
						:class="errors.project_name ? 'border-red-500 bg-red-50' : 'border-slate-300 focus:border-blue-500'"
						placeholder="e.g. CRM System"
					/>
					<ErrorMessage name="project_name" class="text-red-500 text-xs mt-1.5 font-medium" />
				</div>

				<div class="md:col-span-2">
					<label class="block text-sm font-bold text-slate-700 mb-1.5">Description</label>
					<Field 
						name="description" 
						v-model="form.description" 
						as="textarea" 
						rows="3" 
						class="w-full px-4 py-2.5 rounded-lg border border-slate-300 outline-none transition-all focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
						placeholder="Describe the project scope..."
					/>
					<ErrorMessage name="description" class="text-red-500 text-xs mt-1.5 font-medium" />
				</div>

				<div>
					<label class="block text-sm font-bold text-slate-700 mb-1.5">Status</label>
					<Field 
						name="status" 
						v-model="form.status" 
						as="select" 
						class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
					>
						<option value="active">Active</option>
						<option value="on_hold">On Hold</option>
						<option value="completed">Completed</option>
					</Field>
				</div>

				<div>
					<label class="block text-sm font-bold text-slate-700 mb-1.5">Start Date</label>
					<Field 
						name="start_date" 
						v-model="form.start_date" 
						type="date" 
						class="w-full px-4 py-2.5 rounded-lg border border-slate-300 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
					/>
					<ErrorMessage name="start_date" class="text-red-500 text-xs mt-1.5 font-medium" />
				</div>

				<div>
					<label class="block text-sm font-bold text-slate-700 mb-1.5">End Date</label>
					<Field 
						name="end_date" 
						v-model="form.end_date" 
						type="date" 
						class="w-full px-4 py-2.5 rounded-lg border border-slate-300 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
					/>
					<ErrorMessage name="end_date" class="text-red-500 text-xs mt-1.5 font-medium" />
				</div>

				<div class="md:col-span-2">
					<label class="block text-sm font-bold text-slate-700 mb-2">Team Members (IDs)</label>
					<div class="flex flex-wrap gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
						<label v-for="id in [1, 2, 3, 4, 5]" :key="id" class="flex items-center gap-2 cursor-pointer group">
							<input 
								type="checkbox" 
								:value="id" 
								v-model="form.user_ids" 
								class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500"
							>
							<span class="text-sm text-slate-600 group-hover:text-blue-600 transition-colors">User ID: {{ id }}</span>
						</label>
					</div>
					<div class="mt-2 flex items-center gap-2">
						<span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Payload Preview:</span>
						<code class="text-xs bg-slate-100 px-2 py-0.5 rounded text-blue-600 font-mono">{{ form.user_ids }}</code>
					</div>
				</div>
			</div>

			<div class="flex items-center gap-4 mt-10 pt-6 border-t border-slate-100">
				<button 
					type="submit" 
					:disabled="isSubmitting" 
					class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 active:scale-[0.98] disabled:bg-slate-300 disabled:shadow-none transition-all duration-200"
				>
					Create
				</button>
				
				<router-link 
					to="/projects" 
					class="px-8 py-3 bg-white border border-slate-300 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 active:scale-[0.98] transition-all duration-200"
				>
					Cancel
				</router-link>
			</div>
		</Form>
	</div>
</template>

<script>
	import { Form, Field, ErrorMessage } from 'vee-validate';
	import * as yup from 'yup';
	import axios from 'axios';

	export default {
		components: { Form, Field, ErrorMessage },
		data() {
			return {
				form: {
					project_name: '',
					description: '',
					start_date: '',
					end_date: '',
					user_ids: [] 
				}
			};
		},
		setup() {
			const schema = yup.object({
				project_name: yup.string().required('Project name is required').min(3, 'Minimum 3 characters'),
				description: yup.string().required('Description is required'),
				start_date: yup.date().required('Start date is required'),
				end_date: yup.date()
					.required('End date is required')
					.min(yup.ref('start_date'), 'End date cannot be earlier than start date')
			});

			return { schema };
		},
		methods: {
			async handleCreate() {
				try {
					await axios.post('/api/projects', this.form);
					this.$router.push('/projects');
				} catch (err) {
					const message = err.response?.data?.message || 'Failed to save project';
					alert(message);
				}
			}
		}
	};
</script>