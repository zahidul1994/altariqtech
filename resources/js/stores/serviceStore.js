import { defineStore } from 'pinia'

export const useServiceStore = defineStore("service", {
    state: () => ({
      servicesData: [],
      serviceData: [],
      allServiceData: [],
      latestServiceData: [],
    }),
    getters: {
      services: state => state.servicesData,
      singleService: state => state.serviceData,
      allService: state => state.allServiceData,
      latestService: state => state.latestServiceData,
      },
    actions: {
       async getService(page,limit,keyword) {
        const response = await axios.get(`service?page=${page}&limit=${limit}&q=${keyword}`);
          this.servicesData= await response.data;
      },
      async editService(id) {
        const response = await axios.get(`service/${id}/edit`);
          this.serviceData= await response.data;
      },

      async deleteService(id) {
        await axios.delete(`service/${id}`);
      },

      async getAllService() {
        const response = await axios.get(`all-service`);
          this.allServiceData= await response.data;
      },
      
      async latestServiceBySlug(slug) {
        const response = await axios.get(`api/latest-service/${slug}`);
          this.latestServiceData= await response.data;
      }

    }
  });
  