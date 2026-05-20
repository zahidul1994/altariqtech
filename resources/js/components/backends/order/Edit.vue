<script setup>
import { reactive, ref, onMounted } from 'vue'
import Form from 'vform'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import NoPermission from '@/pages/NoPermission.vue';
import { useOrderStore } from '@/stores/orderStore'
import { useServiceStore } from '@/stores/serviceStore'
const router = useRouter();
const route = useRoute();
const orderStore = useOrderStore();
const serviceStore = useServiceStore();
serviceStore.getAllService();
const customers = ref([]);

const getCustomers = async () => {
    try {
        const response = await axios.get('all-customer');
        customers.value = response.data;
    } catch (error) {
        console.error("Error fetching customers", error);
    }
};

onMounted(() => {
    getCustomers();
});

const form = reactive(new Form({
   service_id: '',
    customer_id: '',
    date: '',
    payment_status: '',
    note: '',
    discount: '',
    sub_total: '',
    payment_method: '',
    payment_details: {
        transaction_id: '',
        bank_name: ''
    },
    working_address: {
        address: '',
        city: ''
    },
    paid: '',
    due: '',
    total_days: '',
    grand_total: '',
    
}));

orderStore.editOrder(route.params.id).then(() => {
    form.fill(orderStore.order);

    if (orderStore.order.payment_details) {
        try {
            const pd = typeof orderStore.order.payment_details === 'string' 
                ? JSON.parse(orderStore.order.payment_details) 
                : orderStore.order.payment_details;
            if (pd) form.payment_details = pd;
        } catch(e) { console.error(e); }
    }
    
    if (orderStore.order.working_address) {
        try {
            const wa = typeof orderStore.order.working_address === 'string' 
                ? JSON.parse(orderStore.order.working_address) 
                : orderStore.order.working_address;
            if (wa) form.working_address = wa;
        } catch(e) { console.error(e); }
    }
});

const updateOrder = async () => {
    try {
        await form.put(`order/${route.params.id}`).then((response) => {
            if (response.data.success == true) {
                toast.success('Order Updated Successfully');
                router.push({ path: '/portal/order' });
            } else {
                toast.error("Something Went Wrong");
            }
        });
    } catch (error) {
        toast.error('Submit failed');
    }
};
</script>

<template>
     <div class="row" v-if="can('order-edit')">
        <div class="col-lg-12 col-12 mx-auto">
            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Update Order</h5>
                    <RouterLink to="/portal/order" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </RouterLink>
                </div>

                <AlertError :form="form" />
                <hr class="horizontal dark my-3">

                <form method="POST" @submit.prevent="updateOrder" @keydown="form.onKeydown($event)">
                     <div class="row">
                        <div class="col-lg-8">
                           <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-primary">
                                    <h6 class="mb-0 text-white">Order Details</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="service_id" class="form-label">Service <span class="text-danger">*</span></label>
                                             <v-select v-model="form.service_id" :options="serviceStore.allService" label="service_name" :reduce="service => service.id" id="service_id" :class="{ 'is-invalid': form.errors.has('service_id') }" />
                                            <HasError :form="form" field="service_id" />
                                          
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                                            <v-select v-model="form.customer_id" :options="customers" label="name" :reduce="customer => customer.id" id="customer_id" :class="{ 'is-invalid': form.errors.has('customer_id') }" />
                                            <HasError :form="form" field="customer_id" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                            <input v-model="form.date" type="date" class="form-control" id="date" required>
                                            <HasError :form="form" field="date" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="total_days" class="form-label">Total Days</label>
                                            <input v-model="form.total_days" type="number" class="form-control" id="total_days" min="0">
                                            <HasError :form="form" field="total_days" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="note" class="form-label">Note</label>
                                            <textarea v-model="form.note" class="form-control" id="note" rows="3" placeholder="Additional notes..."></textarea>
                                            <HasError :form="form" field="note" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-info">
                                    <h6 class="mb-0 text-white">Payment Details & Address</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Transaction ID</label>
                                            <input v-model="form.payment_details.transaction_id" type="text" class="form-control" placeholder="Transaction ID">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Bank/Method Name</label>
                                            <input v-model="form.payment_details.bank_name" type="text" class="form-control" placeholder="Bank Name">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Working Address</label>
                                            <input v-model="form.working_address.address" type="text" class="form-control" placeholder="Street Address">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">City</label>
                                            <input v-model="form.working_address.city" type="text" class="form-control" placeholder="City">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                           <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-success">
                                    <h6 class="mb-0 text-white">Payment Info</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="sub_total" class="form-label">Sub Total <span class="text-danger">*</span></label>
                                        <input v-model="form.sub_total" type="number" step="0.01" class="form-control" id="sub_total" required>
                                        <HasError :form="form" field="sub_total" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="discount" class="form-label">Discount</label>
                                        <input v-model="form.discount" type="number" step="0.01" class="form-control" id="discount">
                                        <HasError :form="form" field="discount" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="grand_total" class="form-label">Grand Total <span class="text-danger">*</span></label>
                                        <input v-model="form.grand_total" type="number" step="0.01" class="form-control" id="grand_total" required>
                                        <HasError :form="form" field="grand_total" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="paid" class="form-label">Paid Amount</label>
                                        <input v-model="form.paid" type="number" step="0.01" class="form-control" id="paid">
                                        <HasError :form="form" field="paid" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="due" class="form-label">Due Amount</label>
                                        <input v-model="form.due" type="number" step="0.01" class="form-control" id="due">
                                        <HasError :form="form" field="due" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_status" class="form-label">Payment Status</label>
                                        <select v-model="form.payment_status" class="form-select" id="payment_status">
                                            <option value="Paid">Paid</option>
                                            <option value="Due">Due</option>
                                            <option value="Partial">Partial</option>
                                        </select>
                                        <HasError :form="form" field="payment_status" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_method" class="form-label">Payment Method</label>
                                        <select v-model="form.payment_method" class="form-select" id="payment_method">
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Mobile Banking">Mobile Banking</option>
                                        </select>
                                        <HasError :form="form" field="payment_method" />
                                    </div>
                                </div>
                            </div>
                           
                            <div class="card shadow-sm border">
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <Button type="submit" :form="form" class="btn bg-gradient-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Update Order
                                        </Button>
                                        <RouterLink to="/portal/order" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i> Cancel
                                        </RouterLink>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div v-else>
        <NoPermission />
    </div>
</template>
