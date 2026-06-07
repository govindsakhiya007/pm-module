<template>
	<div v-if="isLoginPage" class="login-wrapper">
		<router-view />
	</div>

	<div v-else class="app-container">
		<Sidebar />
		
		<div class="main-content">
			<Header />
			<div class="page-content">
				<router-view />
			</div>
			<Footer />
		</div>
	</div>
</template>

<script>
	import Sidebar from './components/Sidebar.vue'
	import Header from './components/Header.vue'
	import Footer from './components/Footer.vue'

	export default {
		components: { Sidebar, Header, Footer },
		computed: {
			isLoginPage() {
				// Returns true only if we are on the login page
				return this.$route.path === '/login';
			}
		}
	}
	</script>

<style>
	/* Reset and Base Styles */
	body, html { margin: 0; padding: 0; font-family: 'Inter', sans-serif; }

	.app-container {
		display: flex;
		height: 100vh;
		overflow: hidden;
	}

	.main-content {
		flex: 1;
		display: flex;
		flex-direction: column;
		background-color: #f8fafc; /* Light gray background for dashboard */
		overflow-y: auto;
	}

	.page-content {
		padding: 2rem;
		flex: 1;
	}
</style>