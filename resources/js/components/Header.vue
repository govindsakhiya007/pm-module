<template>
	<header class="main-header">
		<div class="header-left">
			<h2>{{ currentPageTitle }}</h2>
		</div>
		<div class="header-right">
			<div class="user-profile">
				<span class="user-name">{{companyId}}</span>
				<div class="avatar">M</div>
			</div>
		</div>
	</header>
</template>

<script>
export default {
	computed: {
		currentPageTitle() {
			const path = this.$route.path;
			if (path.includes('projects')) return 'Projects Management';
			if (path.includes('tasks')) return 'Task List';
			return 'Dashboard';
		},
		companyId() {
			return localStorage.getItem('role') || 'N/A';
		}
	}
}
</script>

<style scoped>
	.main-header {
		height: 70px;
		background: white;
		border-bottom: 1px solid #e2e8f0;
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 0 30px;
	}
	.header-right {
		display: flex;
		align-items: center;
		gap: 20px;
	}
	.company-badge {
		background: #f1f5f9;
		padding: 5px 12px;
		border-radius: 20px;
		font-size: 12px;
		font-weight: 600;
		color: #64748b;
	}
	.user-profile {
		display: flex;
		align-items: center;
		gap: 10px;
	}
	.avatar {
		width: 35px;
		height: 35px;
		background: #3b82f6;
		color: white;
		border-radius: 50%;
		display: flex;
		justify-content: center;
		align-items: center;
		font-weight: bold;
	}
</style>