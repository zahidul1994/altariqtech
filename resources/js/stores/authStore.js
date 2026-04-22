// Example using Pinia/Vuex store (simplified)
import axios from 'axios';
import { defineStore } from 'pinia';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isAuthenticated: false,
  }),
  actions: {
    async login(credentials) {
      await axios.get('/sanctum/csrf-cookie'); 
      const response = await axios.post('/login', credentials);
      this.user = response.data.user;
      this.isAuthenticated = Boolean(response.data.user);
    },
    async checkAuth() {
      try {
        const response = await axios.get('/api/user'); // Endpoint that returns the current user
        this.user = response.data;
        this.isAuthenticated = Boolean(response.data);
      } catch (error) {
        this.user = null;
        this.isAuthenticated = false;
      }
    },
    logout() {
      // Handle logout
      this.user = null;
      this.isAuthenticated = false;
    }
  },
});
