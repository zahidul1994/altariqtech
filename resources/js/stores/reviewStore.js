import { defineStore } from 'pinia'
import axios from 'axios'

export const useReviewStore = defineStore("review", {
    state: () => ({
      reviewsData: [],
      reviewData: [],
    }),
    getters: {
      reviews: state => state.reviewsData,
      review: state => state.reviewData,
    },
    actions: {
       async getReview(page = 1, limit = 20, keyword = '') {
        const response = await axios.get(`review?page=${page}&limit=${limit}&keyword=${keyword}`);
          this.reviewsData = await response.data;
      },
      async editReview(id) {
        const response = await axios.get(`review/${id}/edit`);
          this.reviewData = await response.data;
      },
      async showReview(id) {
        const response = await axios.get(`review/${id}`);
          this.reviewData = await response.data;
      },

      async deleteReview(id) {
        await axios.delete(`review/${id}`);
      },

      async updateReviewStatus(id, status) {
        const response = await axios.patch(`review/${id}/status`, { status: status });
        return response.data;
      },

      async storeReview(data) {
        const response = await axios.post(`review`, data);
        return response.data;
      }
    }
  });
