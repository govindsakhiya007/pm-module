import { createRouter, createWebHistory }
from 'vue-router'

// Pages
import Login from '../pages/Login.vue'
import Dashboard from '../pages/Dashboard.vue'

// Project Pages
import ProjectList from '../pages/Projects/ProjectList.vue'
import ProjectCreate from '../pages/Projects/ProjectCreate.vue'

// Task Pages
import TaskList from '../pages/Tasks/TaskList.vue'
import TaskCreate from '../pages/Tasks/TaskCreate.vue'

// Auth Check
function isAuthenticated() {
    return localStorage.getItem('token')
}

const routes = [

    // Login
    {
        path: '/login',
        name: 'Login',
        component: Login
    },

    // Redirect root
    {
        path: '/',
        redirect: '/dashboard'
    },

    // Dashboard
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: Dashboard,
        meta: { requiresAuth: true }
    },

    // Projects Parent
    {
        path: '/projects',
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'ProjectList',
                component: ProjectList
            },
            {
                path: 'create',
                name: 'ProjectCreate',
                component: ProjectCreate
            }
        ]
    },

    // Tasks Parent
    {
        path: '/tasks',
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'TaskList',
                component: TaskList
            },
            {
                path: 'create',
                name: 'TaskCreate',
                component: TaskCreate
            }
        ]
    }
]

// Router Create
const router = createRouter({
    history: createWebHistory(),
    routes
})

/*
Auth Guard
*/
router.beforeEach((to, from, next) => {
    if (
        to.meta.requiresAuth &&
        !isAuthenticated()
    ) {
        next('/login')
    }
    else if (
        to.path === '/login' &&
        isAuthenticated()
    ) {
        next('/dashboard')
    }
    else {
        next()
    }
})

export default router