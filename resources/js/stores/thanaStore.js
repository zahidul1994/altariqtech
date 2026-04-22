import { defineStore } from 'pinia'

export const useThanaStore = defineStore("thana", {
    state: () => ({
     thanasData: [],
     allThanaData: [],
    }),
    getters: {
      thanas: state => state.thanasData,
      allThana: state => state.allThanaData,
      
      },
    actions: {
        async getThanaByDistrict(districtId) {
        const response = await axios.get(`get-thana-by-district/${districtId}`);
          this.thanasData= await response.data;
        },

      async getAllThana() {
        const response = await axios.get(`all-thana`);
          this.allThanaData= await response.data;
      }

    }
  });
  