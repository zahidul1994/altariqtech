import { defineStore } from 'pinia'

export const useCategoryStore = defineStore("category", {
    state: () => ({
      categoriesData: [],
      categoryData: [],
      allCategoryData: [],
    }),
    getters: {
      categories: state => state.categoriesData,
      category: state => state.categoryData,
      allCategories: state => state.allCategoryData,
      
      },
    actions: {
       async getCategory(page,limit,keyword) {
       const response = await axios.get(`category?page=${page}&limit=${limit}&q=${keyword}`);
          this.categoriesData= await response.data;
      },
      async editCategory(id) {
        const response =  await axios.get(`category/${id}/edit`);
          this.categoryData= await response.data;
      },

      async getAllCategory() {
        const response = await axios.get(`all-category`);
          this.allCategoryData= await response.data;
      },
      async deleteCategory(id) {
        await axios.delete(`category/${id}`);
      },

       

    }
  });
  