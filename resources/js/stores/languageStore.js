import { defineStore } from 'pinia'

export const useLanguageStore = defineStore("language", {
  state: () => ({
    languageData: [],
  }),
  getters: {
    languages: state => state.languageData,

  },
  actions: {

    async getAllLanguage() {
      const response = await axios.get(`all-language`);
      this.languageData = await response.data;
    },




  }
});
