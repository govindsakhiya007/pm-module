<template>
	<aside class="sidebar">
		<div class="sidebar-logo">
			<div class="logo-icon">PM</div>
			<span>Project Management</span>
		</div>
		
		<nav class="sidebar-nav">
			<router-link to="/dashboard" class="nav-item">
				<i class="icon-dashboard"></i> Dashboard
			</router-link>
			<router-link to="/projects" class="nav-item">
				<i class="icon-project"></i> Projects
			</router-link>
			<router-link to="/tasks" class="nav-item">
				<i class="icon-task"></i> Tasks
			</router-link>
		</nav>

		<div class="sidebar-footer">
			<button @click="logout" class="logout-btn">
				<i class="icon-logout"></i> Logout
			</button>
		</div>
	</aside>
</template>

<script>
	export default {
		methods: {
			logout() {
				localStorage.removeItem('token');
				localStorage.removeItem('company_id');
				this.$router.push('/login');
			}
		}
	}
</script>

<style scoped>
	.sidebar {
		width: 260px;
		height: 100vh;
		background: #1e293b;
		color: white;
		display: flex;
		flex-direction: column;
	}
	.sidebar-logo {
		padding: 24px;
		font-size: 20px;
		font-weight: bold;
		display: flex;
		align-items: center;
		gap: 12px;
		background: #0f172a;
	}
	.logo-icon {
		background: #3b82f6;
		padding: 5px 8px;
		border-radius: 6px;
	}
	.sidebar-nav {
		flex: 1;
		padding: 20px 0;
	}
	.nav-item {
		display: block;
		padding: 12px 24px;
		color: #94a3b8;
		text-decoration: none;
		transition: 0.2s;
	}
	.nav-item:hover, .router-link-active {
		background: #334155;
		color: white;
		border-left: 4px solid #3b82f6;
	}
	.sidebar-footer {
		padding: 20px;
		border-top: 1px solid #334155;
	}
	.logout-btn {
		width: 100%;
		background: transparent;
		border: 1px solid #ef4444;
		color: #ef4444;
		padding: 10px;
		border-radius: 6px;
		cursor: pointer;
	}
	.logout-btn:hover {
		background: #ef4444;
		color: white;
	}
</style>