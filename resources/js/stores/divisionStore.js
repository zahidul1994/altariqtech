import { defineStore } from 'pinia'

export const useDivisionStore = defineStore("division", {
    state: () => ({
     divisionsData: [],
     allDivisionData: [],
    }),
    getters: {
      divisions: state => state.divisionsData,
      allDivision: state => state.allDivisionData,
      
      },
    actions: {
        async getDivisionByCountry(countryId) {
        const response = await axios.get(`get-division-by-country/${countryId}`);
          this.divisionsData= await response.data;
        },

      async getAllDivision() {
        const response = await axios.get(`all-division`);
          this.allDivisionData= await response.data;
      }

    }
  });
  