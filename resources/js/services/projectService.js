import api from './api'

export default {

    getProjects(params) {
        return api.get('/projects', {
            params
        })
    },

    createProject(data) {
        return api.post('/projects', data)
    },

    updateProject(id, data) {
        return api.put(
            `/projects/${id}`,
            data
        )
    },

    deleteProject(id) {
        return api.delete(
            `/projects/${id}`
        )
    }

}