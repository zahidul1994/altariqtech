import { defineStore } from 'pinia'

export const useGalleryStore = defineStore("gallery", {
    state: () => ({
      galleriesData: [],
      galleryData: [],
      allGalleriesData: [],
      latestGalleryData: [],
     
     
    }),
    getters: {
      galleries: state => state.galleriesData,
      gallery: state => state.galleryData,
      allGalleries: state => state.allGalleriesData,
      latestGalleries: state => state.latestGalleryData,
     
      
      },
    actions: {
       async getGallery(page,limit,keyword) {
        const response = await axios.get(`gallery?page=${page}&limit=${limit}&q=${keyword}`);
          this.galleriesData= await response.data;
      },
      async editGallery(id) {
        const response = await axios.get(`gallery/${id}/edit`);
          this.galleryData= await response.data;
      },

      async deleteGallery(id) {
        await axios.delete(`gallery/${id}`);
      },

      async getAllGalleries() {
        const response = await axios.get(`all-galleries`);
          this.allGalleriesData= await response.data;
      },
      async getLatestGalleries() {
        const response = await axios.get(`api/latest-galleries`);
          this.latestGalleryData= await response.data;
      },
      

    }
  });
  