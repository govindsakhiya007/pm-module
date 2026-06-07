import { defineStore } from "pinia";
import api from "../services/api";

export const useAuthStore = defineStore("auth", {

state: () => ({

user: null,
token: localStorage.getItem("token") || null

}),

actions: {

async login(data) {

const response = await api.post(
"/login",
data
);

this.token = response.data.token;

localStorage.setItem(
"token",
this.token
);

},

logout() {

this.token = null;

localStorage.removeItem("token");

}

}

});