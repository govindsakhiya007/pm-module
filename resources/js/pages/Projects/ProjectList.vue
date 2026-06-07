<template>
	<div class="projects-container">
	<div class="flex justify-between items-center mb-6">
		<h1 class="text-2xl font-bold text-gray-800">Company Projects</h1>
		<router-link to="/projects/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
		+ New Project
		</router-link>
	</div>

	<div v-if="loading" class="text-center py-10">
		<p class="text-gray-500">Loading company projects...</p>
	</div>

	<div v-else-if="projects.length === 0" class="bg-white p-10 rounded-xl text-center shadow-sm">
		<p class="text-gray-500">No projects found for your organization.</p>
	</div>

	<div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
		<div v-for="project in projects" :key="project.id" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
		<div class="flex justify-between items-start mb-4">
			<h3 class="font-bold text-lg text-gray-900">{{ project.name }}</h3>
			<span :class="statusBadge(project.status)">{{ project.status }}</span>
		</div>
		<p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ project.description }}</p>
		
		<div class="flex items-center justify-between border-t pt-4 mt-4">
			<span class="text-xs text-gray-400">ID: {{ project.id }}</span>
			<button @click="confirmDelete(project.id)" class="text-red-500 hover:text-red-700 text-sm font-medium">
			Delete
			</button>
		</div>
		</div>
	</div>
	</div>
</template>

<script>
	import axios from 'axios';

	export default {
		data() {
			return {
				projects: [],
				loading: true
			}
		},
		async mounted() {
			this.fetchProjects();
		},
		methods: {
			async fetchProjects() {
				try {
				const res = await axios.get('/api/projects');
				this.projects = res.data.data; // Assumes Laravel API Resource structure
				} catch (err) {
				console.error("Failed to load projects", err);
				} finally {
				this.loading = false;
				}
			},
			async confirmDelete(id) {
				if (confirm('Are you sure you want to delete this project?')) {
				await axios.delete(`/api/projects/${id}`);
				this.projects = this.projects.filter(p => p.id !== id);
				}
			},
			statusBadge(status) {
				const base = "px-2 py-1 rounded-full text-xs font-bold ";
				return status === 'Active' ? base + "bg-green-100 text-green-700" : base + "bg-gray-100 text-gray-600";
			}
		}
	}
</script>