<script setup>
import { reactive, ref, watch, onMounted, onUnmounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useOrderStore } from '@/stores/orderStore'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';
import NoPermission from '@/pages/NoPermission.vue';
import { toast } from 'vue3-toastify';
import Swal from 'sweetalert2';

const STATUS_OPTIONS = ['Paid', 'Due', 'Partial', 'Pending', 'Cancelled'];
const ORDER_STATUS_OPTIONS = [
  { value: '0', label: 'Pending', icon: 'fa-clock' },
  { value: '1', label: 'Processing', icon: 'fa-cog' },
  { value: '2', label: 'Completed', icon: 'fa-check-circle' },
  { value: '3', label: 'Cancelled', icon: 'fa-times-circle' },
];
const updatingStatusId = ref(null);
const updatingDeliveryStatusId = ref(null);

const orderStore = useOrderStore();
const state = reactive({
  page: 1,
  limit: 20,
  keyword: '',
});
const openDropdownId = ref(null);

const handleClickOutside = (event) => {
  const dropdowns = document.querySelectorAll('.dropdown');
  let clickedInside = false;

  dropdowns.forEach(dropdown => {
    if (dropdown.contains(event.target)) {
      clickedInside = true;
    }
  });

  if (!clickedInside) {
    openDropdownId.value = null;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});

const toggleDropdown = (id, event) => {
  event.stopPropagation();
  openDropdownId.value = openDropdownId.value === id ? null : id;
};

const closeDropdown = () => {
  openDropdownId.value = null;
};

const updateStatus = async (order, newStatus) => {
  const prevStatus = order.payment_status;
  order.payment_status = newStatus; // optimistic update
  updatingStatusId.value = order.id;
  try {
    await orderStore.updateOrderStatus(order.id, newStatus);
    toast.success(`Status changed to "${newStatus}"`);
  } catch (e) {
    order.payment_status = prevStatus; // revert on failure
    toast.error('Failed to update status.');
  } finally {
    updatingStatusId.value = null;
  }
};

const updateDeliveryStatus = async (order, newStatus) => {
  const prev = order.status;
  order.status = newStatus;
  updatingDeliveryStatusId.value = order.id;
  try {
    await orderStore.updateOrderDeliveryStatus(order.id, newStatus);
    toast.success(`Order status → "${newStatus}"`);
  } catch (e) {
    order.status = prev;
    toast.error('Failed to update order status.');
  } finally {
    updatingDeliveryStatusId.value = null;
  }
};

const deleteOrder = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "Do you want to delete this order?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#64748b',
    confirmButtonText: '<i class="fas fa-trash me-2"></i>Yes, delete it!',
    cancelButtonText: '<i class="fas fa-times me-2"></i>Cancel',
  });

  if (result.isConfirmed) {
    try {
      Swal.fire({
        title: 'Deleting...',
        text: 'Please wait while we delete the order',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      await orderStore.deleteOrder(id);

      await Swal.fire({
        title: 'Deleted!',
        text: 'Order has been deleted successfully.',
        icon: 'success',
      });

      getResults();
      toast.success('Order deleted successfully!');
    } catch (error) {
      console.error('Delete error:', error);
      Swal.fire({
        title: 'Error!',
        text: 'Failed to delete order.',
        icon: 'error',
      });
      toast.error('Failed to delete order!');
    }
  }
};

const getResults = async () => {
  await orderStore.getOrder(state.page, state.limit, state.keyword);
};

const debounce = (func, delay) => {
  let timeout;
  return function (...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), delay);
  };
};

const search = debounce((e) => {
  state.keyword = e.target.value;
  state.page = 1;
  getResults();
}, 300);

watch(() => state.page, getResults);
watch(() => state.limit, () => {
  state.page = 1;
  getResults();
});

getResults();
</script>

<template>
  <div class="row" v-if="can('order-list')">
    <div class="service-container">
      <div class="header-section">
        <div class="row align-items-center">
          <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
            <div class="header-content">
              <div class="icon-wrapper">
                <i class="fas fa-shopping-cart"></i>
              </div>
              <div class="header-text">
                <h1 class="service-title">Order</h1>
                <p class="service-subtitle">Manage and control all order entries</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12 mb-3 mb-lg-0 d-flex justify-content-lg-center">
            <div class="d-flex gap-3">
              <div class="stats-card">
                <div class="stats-icon">
                  <i class="fas fa-chart-bar"></i>
                </div>
                <div class="stats-info">
                  <span class="stats-label">Total</span>
                  <strong class="stats-value">{{ orderStore.orders?.total || 0 }}</strong>
                </div>
              </div>
              <div class="stats-card stats-card-new" v-if="unseenCount > 0">
                <div class="stats-icon stats-icon-new">
                  <i class="fas fa-bell"></i>
                </div>
                <div class="stats-info">
                  <span class="stats-label">New</span>
                  <strong class="stats-value">{{ unseenCount }}</strong>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-12 d-flex justify-content-lg-end justify-content-start">
            <div v-if="can('order-create')">
              <RouterLink to="order/create" class="btn-create-primary">
                <i class="fas fa-plus-circle"></i>
                <span>New Order</span>
              </RouterLink>
            </div>
          </div>
        </div>
      </div>

      <div class="filter-section">
        <div class="row g-3">
          <div class="col-md-2 col-sm-4 col-6">
            <div class="filter-group">
              <label class="filter-label">Show Entries</label>
              <select class="form-select filter-select" v-model="state.limit">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option :value="orderStore.orders?.total">All</option>
              </select>
            </div>
          </div>
          <div class="col-md-10 col-sm-8 col-12">
            <div class="filter-group">
              <label class="filter-label">Search</label>
              <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="search" class="form-control search-input" placeholder="Search by invoice no or date..."
                  @input="search" />
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="table-wrapper">
        <div class="table-responsive">
          <table class="table holiday-table">
            <thead class="table-header">
              <tr>
                <th class="col-index">#</th>
                <th>Invoice No</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Grand Total</th>
                <th>Order Status</th>
                <th>Payment Status</th>
                <th class="col-actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(order, index) in orderStore.orders?.data" :key="order?.id" class="table-row" :class="{
                'dropdown-open':    openDropdownId === order?.id,
                'new-order-row':    order?.is_seen == 0,
                'completed-order-row': order?.status == '2'
              }">
                <td class="col-index">
                  <span class="badge-index">
                    {{ orderStore.orders?.from + index }}
                  </span>
                </td>

                <td>
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary text-white">{{ order?.invoice_no }}</span>
                    <span v-if="order?.is_seen == 0" class="badge-new">
                      <i class="fas fa-star me-1"></i>New
                    </span>
                  </div>
                </td>

                <td>
                  <strong>{{ order?.customer?.name }}</strong>
                </td>

                <td>
                  {{ order?.date }}
                </td>
                <td>{{ order?.grand_total }}</td>

                <td class="col-status">
                  <div class="status-select-wrapper" :class="{ 'is-updating': updatingDeliveryStatusId === order?.id }">
                    <span class="status-dot" :class="{
                      'dot-os-pending':    order?.status == null || order?.status == '0',
                      'dot-os-processing': order?.status == '1',
                      'dot-os-completed':  order?.status == '2',
                      'dot-os-cancelled':  order?.status == '3',
                    }"></span>
                    <select class="status-select" :class="{
                      'sel-os-pending':    order?.status == null || order?.status == '0',
                      'sel-os-processing': order?.status == '1',
                      'sel-os-completed':  order?.status == '2',
                      'sel-os-cancelled':  order?.status == '3',
                    }" :value="order?.status ?? '0'" :disabled="updatingDeliveryStatusId === order?.id"
                      @change="updateDeliveryStatus(order, $event.target.value)" v-if="can('order-edit')">
                      <option v-for="s in ORDER_STATUS_OPTIONS" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>
                    <span v-else class="status-badge">{{ ORDER_STATUS_OPTIONS.find(s => s.value == (order?.status ?? '0'))?.label ?? 'Pending' }}</span>
                    <i v-if="updatingDeliveryStatusId === order?.id" class="fas fa-spinner fa-spin status-spinner"></i>
                  </div>
                </td>
                <td class="col-status">
                  <div class="status-select-wrapper" :class="{ 'is-updating': updatingStatusId === order?.id }">
                    <span class="status-dot" :class="{
                      'dot-paid': order?.payment_status === 'Paid',
                      'dot-due': order?.payment_status === 'Due',
                      'dot-partial': order?.payment_status === 'Partial',
                      'dot-pending': order?.payment_status === 'Pending',
                      'dot-cancelled': order?.payment_status === 'Cancelled',
                    }"></span>
                    <select class="status-select" :class="{
                      'sel-paid': order?.payment_status === 'Paid',
                      'sel-due': order?.payment_status === 'Due',
                      'sel-partial': order?.payment_status === 'Partial',
                      'sel-pending': order?.payment_status === 'Pending',
                      'sel-cancelled': order?.payment_status === 'Cancelled',
                    }" :value="order?.payment_status" :disabled="updatingStatusId === order?.id"
                      @change="updateStatus(order, $event.target.value)" v-if="can('order-edit')">
                      <option v-for="s in STATUS_OPTIONS" :key="s" :value="s">{{ s }}</option>
                    </select>
                    <span v-else class="status-badge" :class="{
                      'status-inactive': order?.payment_status === 'Due',
                      'status-active': order?.payment_status === 'Paid',
                      'status-warning': order?.payment_status === 'Partial'
                    }">
                      {{ order?.payment_status }}
                    </span>
                    <i v-if="updatingStatusId === order?.id" class="fas fa-spinner fa-spin status-spinner"></i>
                  </div>
                </td>

                <td class="col-actions">
                  <div class="dropdown">
                    <button class="btn-actions" type="button"
                      :aria-expanded="openDropdownId === order?.id ? 'true' : 'false'"
                      @click="toggleDropdown(order?.id, $event)">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-actions" :class="{ 'show': openDropdownId === order?.id }"
                      style="position: absolute; right: 0;">
                      <li v-if="can('order-create')">
                        <RouterLink :to="`duplicate-order/${order?.id}`" class="dropdown-item" @click="closeDropdown">
                          <i class="fas fa-copy"></i> Duplicate
                        </RouterLink>
                      </li>
                      <li v-if="can('order-edit')">
                        <RouterLink class="dropdown-item" :to="`order/${order?.id}/edit`" @click="closeDropdown">
                          <i class="fas fa-edit"></i> Edit
                        </RouterLink>
                      </li>


                      <li v-if="can('order-list')">
                        <RouterLink class="dropdown-item text-success" :to="`order/${order?.id}`"
                          @click="closeDropdown">
                          <i class="fas fa-print"></i> Print Invoice
                        </RouterLink>
                      </li>
                      <li v-if="can('order-edit') && order?.status == '2'">
                        <RouterLink class="dropdown-item text-warning" :to="`order-review/${order?.id}`"
                          @click="closeDropdown">
                          <i class="fas fa-star"></i> Add Review
                        </RouterLink>
                      </li>

                      <li>
                        <hr class="dropdown-divider my-1">
                      </li>
                      <li v-if="can('order-delete')">
                        <a @click.prevent="deleteOrder(order?.id); closeDropdown()" class="dropdown-item text-danger"
                          role="button">
                          <i class="fas fa-trash"></i> Delete
                        </a>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
              <tr v-if="!orderStore.orders?.data || !orderStore.orders?.data?.length">
                <td colspan="8">
                  <div class="empty-state">
                    <div class="empty-icon">
                      <i class="fas fa-inbox"></i>
                    </div>
                    <h5>No Order Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="pagination-section">
          <Bootstrap5Pagination :limit="4" :data="orderStore.orders"
            @pagination-change-page="page => { state.page = page; }" />
        </div>
      </div>
    </div>
  </div>
  <div v-else>
    <NoPermission />
  </div>
</template>

<style scoped>
.service-container {
  padding: 0;
}

.header-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  padding: 2rem 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 10px 40px rgba(102, 126, 234, 0.2);
  color: white;
}

.header-content {
  display: flex;
  align-items: center;
  gap: 1.25rem;
}

.icon-wrapper {
  width: 56px;
  height: 56px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  color: white;
  backdrop-filter: blur(10px);
  flex-shrink: 0;
}

.header-text .service-title {
  font-size: 1.75rem;
  font-weight: 800;
  margin-bottom: 0.25rem;
  letter-spacing: -0.5px;
}

.header-text .service-subtitle {
  font-size: 0.9rem;
  margin-bottom: 0;
  opacity: 0.9;
  font-weight: 500;
}

.stats-card {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(20px);
  border-radius: 12px;
  padding: 0.75rem 1.25rem;
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: all 0.3s ease;
  min-width: 200px;
}

.stats-card:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}

.stats-icon {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.25);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  flex-shrink: 0;
}

.stats-info {
  display: flex;
  flex-direction: column;
  gap: 0.15rem;
}

.stats-label {
  font-size: 0.75rem;
  opacity: 0.85;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.stats-value {
  font-size: 1.3rem;
  font-weight: 800;
  line-height: 1;
}

.btn-create-primary {
  display: inline-flex;
  align-items: center;
  gap: 0.65rem;
  background: white;
  color: #667eea;
  padding: 0.8rem 1.5rem;
  border-radius: 12px;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  font-size: 0.9rem;
  border: 2px solid white;
}

.btn-create-primary:hover {
  color: #764ba2;
  background: #f8f9fa;
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}

.btn-create-primary i {
  font-size: 1rem;
}

.filter-section {
  background: white;
  border-radius: 14px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.filter-label {
  font-size: 0.8rem;
  font-weight: 700;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 0;
}

.filter-select {
  padding: 0.7rem 1rem;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  background-color: white;
  color: #475569;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.2s ease;
}

.filter-select:hover {
  border-color: #cbd5e0;
  background-color: #f8fafc;
}

.filter-select:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-wrapper {
  position: relative;
}

.search-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: 0.9rem;
  pointer-events: none;
}

.search-input {
  padding: 0.7rem 1rem 0.7rem 2.75rem;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  width: 100%;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.search-input:hover {
  border-color: #cbd5e0;
  background-color: #f8fafc;
}

.search-input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.table-wrapper {
  background: white;
  border-radius: 14px;
  padding: 1rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  min-height: 500px;
}

.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.holiday-table {
  margin-bottom: 0;
  border-collapse: separate;
  border-spacing: 0;
  width: 100%;
}

.table-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.table-header th {
  padding: 1rem;
  font-weight: 700;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border: none;
  white-space: nowrap;
  vertical-align: middle;
}

.table-header th:first-child {
  border-top-left-radius: 12px;
}

.table-header th:last-child {
  border-top-right-radius: 12px;
}

.col-index {
  width: 5%;
}

.col-creator {
  width: 15%;
}

.col-org {
  width: 25%;
}

.col-type {
  width: 12%;
}

.col-status {
  width: 12%;
}

.col-actions {
  width: 10%;
}

.table-row {
  border-bottom: 1px solid #f1f5f9;
  transition: all 0.2s ease;
}

.table-row:hover {
  background: linear-gradient(90deg, #f8f9ff 0%, #fafbff 100%);
  box-shadow: inset 4px 0 0 #667eea;
}

.table-row:last-child {
  border-bottom: none;
}

.table-row td {
  padding: 0.875rem;
  vertical-align: middle;
  font-size: 0.875rem;
}

.badge-index {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 36px;
  height: 36px;
  background: linear-gradient(135deg, #667eea15, #764ba215);
  color: #667eea;
  border-radius: 10px;
  font-weight: 700;
  font-size: 0.8rem;
  padding: 0 0.5rem;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.45rem 0.85rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
  white-space: nowrap;
}

.status-badge i {
  font-size: 0.7rem;
}

.status-inactive {
  background: #fef3c7;
  color: #92400e;
}

.status-active {
  background: #d1fae5;
  color: #065f46;
}

.status-warning {
  background: #fff3cd;
  color: #856404;
}

.btn-actions {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f1f5f9;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  color: #475569;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 0.9rem;
}

.btn-actions:hover,
.btn-actions[aria-expanded="true"] {
  background: #667eea;
  border-color: #667eea;
  color: white;
  transform: scale(1.05);
}

.dropdown {
  position: relative;
}

.empty-state {
  text-align: center;
  padding: 3rem 1rem;
  color: #64748b;
}

.empty-icon {
  font-size: 3rem;
  color: #cbd5e0;
  margin-bottom: 1rem;
}

.dropdown-menu {
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  border: none;
  padding: 0.5rem 0;
}

.dropdown-item {
  padding: 0.5rem 1.5rem;
  font-weight: 500;
  font-size: 0.9rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.2s;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
  color: #667eea;
}

.dropdown-item.text-danger:hover {
  background-color: #fee2e2;
  color: #ef4444;
}

.dropdown-item.text-success:hover {
  background-color: #d1fae5;
  color: #065f46 !important;
}

.new-order-row {
  background: linear-gradient(90deg, #fffbeb 0%, #fefce8 100%) !important;
  border-left: 4px solid #f59e0b !important;
}

.new-order-row:hover {
  background: linear-gradient(90deg, #fef3c7 0%, #fefce8 100%) !important;
  box-shadow: inset 4px 0 0 #f59e0b !important;
}

.completed-order-row {
  background: linear-gradient(90deg, #ecfdf5 0%, #f0fdf9 100%) !important;
  border-left: 4px solid #10b981 !important;
}

.completed-order-row:hover {
  background: linear-gradient(90deg, #d1fae5 0%, #ecfdf5 100%) !important;
  box-shadow: inset 4px 0 0 #10b981 !important;
}

.badge-new {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.6rem;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  border-radius: 20px;
  font-size: 0.7rem;
  font-weight: 700;
  animation: pulse-new 2s infinite;
}

.badge-new i {
  font-size: 0.6rem;
}

@keyframes pulse-new {

  0%,
  100% {
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4);
  }

  50% {
    box-shadow: 0 0 0 6px rgba(245, 158, 11, 0);
  }
}

/* ── Inline status select ─────────────────────────────────────────── */
.status-select-wrapper {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  position: relative;
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}

.dot-paid {
  background: #10b981;
}

.dot-due {
  background: #f59e0b;
}

.dot-partial {
  background: #3b82f6;
}

.dot-pending {
  background: #8b5cf6;
}

.dot-cancelled {
  background: #ef4444;
}

.status-select {
  appearance: none;
  -webkit-appearance: none;
  border: 1.5px solid transparent;
  border-radius: 20px;
  padding: 0.3rem 1.6rem 0.3rem 0.7rem;
  font-size: 0.74rem;
  font-weight: 700;
  cursor: pointer;
  outline: none;
  transition: all 0.2s ease;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23666'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.55rem center;
  background-size: 8px;
  min-width: 96px;
}

.status-select:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.status-select:focus {
  box-shadow: 0 0 0 3px rgba(102, 126, 234, .15);
}

/* per-status colour palette */
.sel-paid {
  background: #d1fae5;
  color: #065f46;
  border-color: #6ee7b7;
}

.sel-due {
  background: #fef3c7;
  color: #92400e;
  border-color: #fcd34d;
}

.sel-partial {
  background: #dbeafe;
  color: #1e40af;
  border-color: #93c5fd;
}

.sel-pending {
  background: #ede9fe;
  color: #5b21b6;
  border-color: #c4b5fd;
}

.sel-cancelled {
  background: #fee2e2;
  color: #991b1b;
  border-color: #fca5a5;
}

.sel-paid:hover {
  background: #a7f3d0;
}

.sel-due:hover {
  background: #fde68a;
}

.sel-partial:hover {
  background: #bfdbfe;
}

.sel-pending:hover {
  background: #ddd6fe;
}

.sel-cancelled:hover {
  background: #fecaca;
}

.status-spinner {
  font-size: 0.8rem;
  color: #667eea;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.is-updating {
  opacity: 0.75;
  pointer-events: none;
}

/* Order / fulfilment status colours */
.dot-os-pending {
  background: #8b5cf6;
}

.dot-os-processing {
  background: #3b82f6;
}

.dot-os-completed {
  background: #10b981;
}

.dot-os-cancelled {
  background: #ef4444;
}

.sel-os-pending {
  background: #ede9fe;
  color: #5b21b6;
  border-color: #c4b5fd;
}

.sel-os-processing {
  background: #dbeafe;
  color: #1e40af;
  border-color: #93c5fd;
}

.sel-os-completed {
  background: #d1fae5;
  color: #065f46;
  border-color: #6ee7b7;
}

.sel-os-cancelled {
  background: #fee2e2;
  color: #991b1b;
  border-color: #fca5a5;
}

.sel-os-pending:hover {
  background: #ddd6fe;
}

.sel-os-processing:hover {
  background: #bfdbfe;
}

.sel-os-completed:hover {
  background: #a7f3d0;
}

.sel-os-cancelled:hover {
  background: #fecaca;
}

.stats-card-new {
  background: rgba(245, 158, 11, 0.2) !important;
  border-color: rgba(245, 158, 11, 0.4) !important;
}

.stats-icon-new {
  background: rgba(245, 158, 11, 0.3) !important;
  color: #fbbf24 !important;
}
</style>
