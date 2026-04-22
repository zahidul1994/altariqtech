import { defineStore } from 'pinia'

export const useDistrictStore = defineStore("district", {
    state: () => ({
     districtsData: [],
     allDistrictData: [],
    }),
    getters: {
      districts: state => state.districtsData,
      allDistrict: state => state.allDistrictData,
      
      },
    actions: {
        async getDistrictByDivision(divisionId) {
        const response = await axios.get(`get-district-by-division/${divisionId}`);
          this.districtsData= await response.data;
        },

      async getAllDistrict() {
        const response = await axios.get(`all-district`);
          this.allDistrictData= await response.data;
      }

    }
  });
  