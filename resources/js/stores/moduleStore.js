import { defineStore } from 'pinia';

export const useModuleStore = defineStore('module', {
  state: () => ({
    modules: [],
    currentModule: null,
    loading: false,
    error: null
  }),

  getters: {
    getModules: (state) => state.modules,
    getCurrentModule: (state) => state.currentModule,
    isLoading: (state) => state.loading
  },

  actions: {
    setModules(modules) {
      this.modules = modules;
    },

    setCurrentModule(module) {
      this.currentModule = module;
    },

    setLoading(status) {
      this.loading = status;
    },

    setError(error) {
      this.error = error;
    },

    clearError() {
      this.error = null;
    }
  }
});

