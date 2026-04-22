import { defineStore } from 'pinia'

export const useCountryStore = defineStore("country", {
    state: () => ({
     countryData: [],
     allCountryData: [],
    }),
    getters: {
      country: state => state.countryData,
      allCountry: state => state.allCountryData,
      
      },
    actions: {
       async getCountry(page,limit,keyword) {
        const response = await axios.get(`country?page=${page}&limit=${limit}&q=${keyword}`);
          this.countryData= await response.data;
      },
      async editCountry(id) {
        const response = await axios.get(`country/${id}/edit`);
          this.countryItem= await response.data;
      },

      async deleteCountry(id) {
        await axios.delete(`country/${id}`);
      },

      async getAllCountry() {
        const response = await axios.get(`all-country`);
          this.allCountryData= await response.data;
      }

    }
  });
  