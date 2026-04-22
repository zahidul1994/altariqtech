import { defineStore } from 'pinia'

export const usePageStore = defineStore("page", {
    state: () => ({
      pagesData: [],
      pageData: [],
      allPageData: [],
    }),
    getters: {
      pages: state => state.pagesData,
      page: state => state.pageData,
      allPages: state => state.allPageData,
      
      },
    actions: {
       async getPage(page,limit,keyword) {
       const response = await axios.get(`page?page=${page}&limit=${limit}&q=${keyword}`);
          this.pagesData= await response.data;
      },
      async editPage(id) {
        const response =  await axios.get(`page/${id}/edit`);
          this.pageData= await response.data;
      },

      async getAllPage() {
        const response = await axios.get(`all-page`);
          this.allPageData= await response.data;
      },
      async deletePage(id) {
        await axios.delete(`page/${id}`);
      },

        async updatePageType(id, newType) {
          const response = await axios.get(`update-page-type/${id}/${newType}`);
          this.pageData = await response.data;
    }

    }
  });
  