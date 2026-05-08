import { defineStore } from 'pinia'

export const useOrderStore = defineStore("order", {
    state: () => ({
      ordersData: [],
      orderData: [],
      allOrderData: [],
    }),
    getters: {
      orders: state => state.ordersData,
      order: state => state.orderData,
      allOrder: state => state.allOrderData,
      },
    actions: {
       async getOrder(page,limit,keyword) {
        const response = await axios.get(`order?page=${page}&limit=${limit}&q=${keyword}`);
          this.ordersData= await response.data;
      },
      async editOrder(id) {
        const response = await axios.get(`order/${id}/edit`);
          this.orderData= await response.data;
      },
      async showOrder(id) {
        const response = await axios.get(`order/${id}`);
          this.orderData= await response.data;
      },

      async deleteOrder(id) {
        await axios.delete(`order/${id}`);
      },

      async updateOrderStatus(id, status) {
        const response = await axios.patch(`order/${id}/status`, { payment_status: status });
        return response.data;
      },

      async updateOrderDeliveryStatus(id, status) {
        const response = await axios.patch(`order/${id}/status`, { status: status });
        return response.data;
      },

      async getAllOrder() {
        const response = await axios.get(`all-order`);
          this.allOrderData= await response.data;
      }


    }
  });
