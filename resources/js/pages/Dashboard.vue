<template>
	<div class="dashboard-page">
		<div class="stats-grid">
			<div class="stat-card">
				<div class="stat-icon icon-blue">P</div>
				<div class="stat-info">
					<h3>Total Projects</h3>
					<p class="count">{{ stats.projects.total }}</p>
				</div>
			</div>

			<div class="stat-card">
				<div class="stat-icon icon-green">T</div>
				<div class="stat-info">
					<h3>Total Tasks</h3>
					<p class="count">{{ stats.tasks.total }}</p>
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
				stats: {
					projects: {},
					tasks: {}
				}
			}
		},
		async mounted() {
			try {
				// In a real app, you'd fetch these from your Laravel API Resources
				const res = await axios.get('/api/dashboard/stats');
				this.stats = res.data;
			} catch (e) {
				console.error("Failed to load stats");
			}
		}
	}
</script>

<style scoped>
	.stats-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 24px;
		margin-bottom: 30px;
	}
	.stat-card {
		background: white;
		padding: 24px;
		border-radius: 12px;
		box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
		display: flex;
		align-items: center;
		gap: 20px;
	}
	.stat-icon {
		width: 50px;
		height: 50px;
		border-radius: 10px;
		display: flex;
		justify-content: center;
		align-items: center;
		font-weight: bold;
		font-size: 20px;
	}
	.icon-blue { background: #dbeafe; color: #1e40af; }
	.icon-green { background: #dcfce7; color: #166534; }

	.stat-info h3 {
		font-size: 14px;
		color: #64748b;
		margin: 0;
	}
	.count {
		font-size: 28px;
		font-weight: 800;
		color: #1e293b;
		margin: 5px 0 0 0;
	}
</style>