<template>
	<div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
		<div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
			<h2 class="text-xl font-bold text-slate-800">Tasks</h2>
			<router-link to="/tasks/create" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition-all">
				+ Add Task
			</router-link>
		</div>

		<div class="overflow-x-auto">
			<table class="w-full text-left border-collapse">
				<thead>
					<tr class="bg-slate-50 text-slate-600 uppercase text-[11px] tracking-widest font-bold">
						<th class="px-6 py-4">Task Name</th>
						<th class="px-6 py-4">Project Name</th>
						<th class="px-6 py-4">Assigned To</th>
						<th class="px-6 py-4">Priority</th>
						<th class="px-6 py-4">Status</th>
						<th class="px-6 py-4">Deadline</th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<tr v-for="task in tasks" :key="task.id" class="hover:bg-slate-50 transition-colors">
						<td class="px-6 py-4">
							<span class="block font-semibold text-slate-800">{{ task.task_name }}</span>
							<span class="text-xs text-slate-400 truncate max-w-[150px] block">{{ task.description }}</span>
						</td>
						<td class="px-6 py-4 text-sm text-slate-600">#{{ task.project.project_name }}</td>
						<td class="px-6 py-4 text-sm text-slate-600">{{ task.assigned_user?.name }}</td>
						<td class="px-6 py-4">
							<span :class="priorityClass(task.priority)" class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase">
								{{ task.priority }}
							</span>
						</td>
						<td class="px-6 py-4">
							<span :class="statusClass(task.status)" class="flex items-center gap-1.5 text-sm font-medium">
								<span class="w-2 h-2 rounded-full bg-current"></span>
								{{ task.status }}
							</span>
						</td>
						<td class="px-6 py-4 text-sm text-slate-500 font-mono">
							{{ task.end_date }}
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</template>

<script setup>
	import { ref, onMounted } from 'vue';
	import axios from 'axios';

	const tasks = ref([]);

	const fetchTasks = async () => {
		try {
			const res = await axios.get('/api/tasks');
			tasks.value = res.data.data;
		} catch (err) {
			console.error("Error fetching tasks", err);
		}
	};

	const priorityClass = (p) => {
		if (p === 'high') return 'bg-red-100 text-red-700';
		if (p === 'medium') return 'bg-amber-100 text-amber-700';
		return 'bg-blue-100 text-blue-700';
	};

	const statusClass = (s) => {
		if (s === 'completed') return 'text-emerald-600';
		if (s === 'in-progress') return 'text-blue-600';
		return 'text-slate-400';
	};

	onMounted(fetchTasks);
</script>