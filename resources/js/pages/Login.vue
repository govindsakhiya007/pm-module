<template>
	<div class="login-container">
		<div class="login-card">
			<h2 class="title">Login</h2>

			<p v-if="errorMessage" class="error-text global-error">
				{{ errorMessage }}
			</p>

			<Form :validation-schema="validationSchema" @submit="onSubmit" v-slot="{ errors }">
				
				<div class="form-group">
					<label>Email Address</label>
					<!-- 2. Use Field component with dynamic class for error styling -->
					<Field
						name="email"
						type="email"
						class="input"
						:class="{ 'input-error': errors.email }"
						placeholder="name@company.com"
					/>
					<ErrorMessage name="email" class="error" />
				</div>

				<div class="form-group">
					<label>Password</label>
					<Field
						name="password"
						type="password"
						class="input"
						:class="{ 'input-error': errors.password }"
						placeholder="••••••••"
					/>
					<ErrorMessage name="password" class="error" />
				</div>

				<button
					type="submit"
					class="login-btn"
					:disabled="loading"
				>
					<span v-if="loading" class="loader"></span>
					{{ 'Login' }}
				</button>
			</Form>
		</div>
	</div>
</template>

<script>
import { Form, Field, ErrorMessage } from 'vee-validate';
import * as yup from 'yup';
import authService from '../services/authService';

export default {
	name: 'LoginPage',
	components: {
		Form,
		Field,
		ErrorMessage
	},

	data() {
		return {
			loading: false,
			errorMessage: ''
		}
	},

	methods: {
		async onSubmit(values) {
			this.loading = true;
			this.errorMessage = '';

			try {
				const res = await authService.login(values);

				// Store the token for Sanctum/JWT
				localStorage.setItem('token', res.data.token);
				
				// For Multi-tenancy: Store company info if provided by API
				if (res.data?.role) {
					localStorage.setItem('role', res.data.role);
				}

				// Redirect to protected dashboard
				this.$router.push('/dashboard');
			} catch (error) {
				// Handle 401 Unauthorized or 422 Validation errors from Laravel
				this.errorMessage = error.response?.data?.message || 'Invalid email or password';
			} finally {
				this.loading = false;
			}
		}
	},

	setup() {
		// Define the validation rules using Yup
		const validationSchema = yup.object({
			email: yup
				.string()
				.required('Email is required')
				.email('Please enter a valid email address'),
			password: yup
				.string()
				.required('Password is required')
				.min(6, 'Password must be at least 6 characters')
		});

		return {
			validationSchema
		};
	}
}
</script>

<style scoped>
	.login-container {
		height: 100vh;
		display: flex;
		justify-content: center;
		align-items: center;
		background: #f0f2f5;
		font-family: 'Inter', sans-serif;
	}

	.login-card {
		background: white;
		padding: 40px;
		width: 100%;
		max-width: 400px;
		border-radius: 12px;
		box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
	}

	.title {
		text-align: center;
		margin-bottom: 8px;
		color: #1a1a1a;
		font-size: 24px;
	}

	.subtitle {
		text-align: center;
		color: #666;
		font-size: 14px;
		margin-bottom: 24px;
	}

	.form-group {
		margin-bottom: 20px;
	}

	label {
		display: block;
		font-size: 13px;
		font-weight: 600;
		margin-bottom: 6px;
		color: #444;
	}

	.input {
		width: 100%;
		padding: 12px;
		border: 1px solid #ddd;
		border-radius: 8px;
		font-size: 14px;
		transition: border-color 0.2s;
		box-sizing: border-box; /* Ensures padding doesn't break width */
	}

	.input:focus {
		outline: none;
		border-color: #1e90ff;
		box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.1);
	}

	.input-error {
		border-color: #ff4d4f !important;
	}

	.login-btn {
		width: 100%;
		padding: 12px;
		background: #1e90ff;
		color: white;
		border: none;
		border-radius: 8px;
		font-weight: 600;
		cursor: pointer;
		transition: background 0.2s;
		display: flex;
		justify-content: center;
		align-items: center;
		gap: 10px;
	}

	.login-btn:hover:not(:disabled) {
		background: #0077ed;
	}

	.login-btn:disabled {
		background: #a0cfff;
		cursor: not-allowed;
	}

	.error {
		color: #ff4d4f;
		font-size: 12px;
		margin-top: 4px;
		display: block;
	}

	.global-error {
		background: #fff2f0;
		border: 1px solid #ffccc7;
		padding: 10px;
		border-radius: 6px;
		margin-bottom: 20px;
	}

	.footer {
		margin-top: 24px;
		text-align: center;
		border-top: 1px solid #eee;
		padding-top: 16px;
	}

	.footer p {
		font-size: 11px;
		color: #999;
		text-transform: uppercase;
		letter-spacing: 1px;
	}

	/* Simple CSS Loader */
	.loader {
		width: 16px;
		height: 16px;
		border: 2px solid #fff;
		border-bottom-color: transparent;
		border-radius: 50%;
		display: inline-block;
		animation: rotation 1s linear infinite;
	}

	@keyframes rotation {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}
</style>