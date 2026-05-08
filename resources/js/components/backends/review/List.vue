<script setup>
import { reactive, ref, watch, onMounted, onUnmounted } from 'vue'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';
import { useReviewStore } from '@/stores/reviewStore';
import { toast } from 'vue3-toastify';
import Swal from 'sweetalert2';

const REVIEW_STATUS_OPTIONS = [
  { value: '0', label: 'Pending',  icon: 'fa-clock' },
  { value: '1', label: 'Approved', icon: 'fa-check-circle' },
  { value: '2', label: 'Rejected', icon: 'fa-times-circle' },
];

const updatingStatusId = ref(null);
const reviewStore = useReviewStore();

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
    if (dropdown.contains(event.target)) clickedInside = true;
  });
  if (!clickedInside) openDropdownId.value = null;
};

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => document.removeEventListener('click', handleClickOutside));

const toggleDropdown = (id, event) => {
  event.stopPropagation();
  openDropdownId.value = openDropdownId.value === id ? null : id;
};

const closeDropdown = () => { openDropdownId.value = null; };

const updateStatus = async (review, newStatus) => {
  const prev = review.status;
  review.status = newStatus;
  updatingStatusId.value = review.id;
  try {
    await reviewStore.updateReviewStatus(review.id, newStatus);
    toast.success(`Status changed to "${REVIEW_STATUS_OPTIONS.find(s => s.value == newStatus)?.label}"`);
  } catch (e) {
    review.status = prev;
    toast.error('Failed to update status.');
  } finally {
    updatingStatusId.value = null;
  }
};

const deleteReview = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: 'Do you want to delete this review?',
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
        text: 'Please wait while we delete the review',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
      });
      await reviewStore.deleteReview(id);
      await Swal.fire({ title: 'Deleted!', text: 'Review has been deleted successfully.', icon: 'success' });
      getResults();
      toast.success('Review deleted successfully!');
    } catch (error) {
      console.error('Delete error:', error);
      Swal.fire({ title: 'Error!', text: 'Failed to delete review.', icon: 'error' });
      toast.error('Failed to delete review!');
    }
  }
};

const getResults = async () => {
  await reviewStore.getReview(state.page, state.limit, state.keyword);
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
watch(() => state.limit, () => { state.page = 1; getResults(); });

getResults();
</script>

<template>
  <div class="row">
    <div class="service-container">
      <!-- Header -->
      <div class="header-section">
        <div class="row align-items-center">
          <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
            <div class="header-content">
              <div class="icon-wrapper">
                <i class="fas fa-star"></i>
              </div>
              <div class="header-text">
                <h1 class="service-title">Reviews</h1>
                <p class="service-subtitle">Manage and moderate customer reviews</p>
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
                  <strong class="stats-value">{{ reviewStore.reviews?.total || 0 }}</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filter -->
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
                <option :value="reviewStore.reviews?.total">All</option>
              </select>
            </div>
          </div>
          <div class="col-md-10 col-sm-8 col-12">
            <div class="filter-group">
              <label class="filter-label">Search</label>
              <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="search" class="form-control search-input"
                  placeholder="Search by invoice no or customer name..." @input="search" />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="table-wrapper">
        <div class="table-responsive">
          <table class="table holiday-table">
            <thead class="table-header">
              <tr>
                <th class="col-index">#</th>
                <th>Invoice No</th>
                <th>Customer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Approval Status</th>
                <th class="col-actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(review, index) in reviewStore.reviews?.data" :key="review.id" class="table-row" :class="{
                'dropdown-open': openDropdownId === review.id,
              }">
                <td class="col-index">
                  <span class="badge-index">{{ reviewStore.reviews?.from + index }}</span>
                </td>

                <td>
                  <span class="badge bg-primary text-white">{{ review.order?.invoice_no }}</span>
                </td>

                <td>
                  <strong>{{ review.customer?.name }}</strong>
                </td>

                <td>
                  <div class="rating-stars">
                    <i v-for="star in 5" :key="star"
                      class="fas fa-star"
                      :class="star <= review.rating ? 'text-warning' : 'text-muted star-dim'"></i>
                    <span class="ms-1 fw-bold">{{ review.rating }}/5</span>
                  </div>
                </td>

                <td>
                  <span class="comment-text">{{ review.comment || '—' }}</span>
                </td>

                <td class="col-status">
                  <div class="status-select-wrapper" :class="{ 'is-updating': updatingStatusId === review.id }">
                    <span class="status-dot" :class="{
                      'dot-pending':  review.status == '0' || review.status == null,
                      'dot-approved': review.status == '1',
                      'dot-rejected': review.status == '2',
                    }"></span>
                    <select class="status-select" :class="{
                      'sel-pending':  review.status == '0' || review.status == null,
                      'sel-approved': review.status == '1',
                      'sel-rejected': review.status == '2',
                    }" :value="review.status ?? '0'"
                      :disabled="updatingStatusId === review.id"
                      @change="updateStatus(review, $event.target.value)">
                      <option v-for="s in REVIEW_STATUS_OPTIONS" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>
                    <i v-if="updatingStatusId === review.id" class="fas fa-spinner fa-spin status-spinner"></i>
                  </div>
                </td>

                <td class="col-actions">
                  <div class="dropdown">
                    <button class="btn-actions" type="button"
                      :aria-expanded="openDropdownId === review.id ? 'true' : 'false'"
                      @click="toggleDropdown(review.id, $event)">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-actions" :class="{ 'show': openDropdownId === review.id }"
                      style="position: absolute; right: 0;">
                      <li>
                        <hr class="dropdown-divider my-1">
                      </li>
                      <li>
                        <a @click.prevent="deleteReview(review.id); closeDropdown()" class="dropdown-item text-danger"
                          role="button">
                          <i class="fas fa-trash"></i> Delete
                        </a>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>

              <tr v-if="!reviewStore.reviews?.data || !reviewStore.reviews?.data?.length">
                <td colspan="7">
                  <div class="empty-state">
                    <div class="empty-icon">
                      <i class="fas fa-star"></i>
                    </div>
                    <h5>No Reviews Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="pagination-section">
          <Bootstrap5Pagination :limit="4" :data="reviewStore.reviews"
            @pagination-change-page="page => { state.page = page; }" />
        </div>
      </div>
    </div>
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
  min-width: 150px;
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

.table-header th:first-child { border-top-left-radius: 12px; }
.table-header th:last-child  { border-top-right-radius: 12px; }

.col-index   { width: 5%; }
.col-status  { width: 14%; }
.col-actions { width: 8%; }

.table-row {
  border-bottom: 1px solid #f1f5f9;
  transition: all 0.2s ease;
}

.table-row:hover {
  background: linear-gradient(90deg, #f8f9ff 0%, #fafbff 100%);
  box-shadow: inset 4px 0 0 #667eea;
}

.table-row:last-child { border-bottom: none; }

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

.rating-stars {
  display: flex;
  align-items: center;
  gap: 2px;
  font-size: 0.85rem;
}

.star-dim { opacity: 0.25; }

.comment-text {
  max-width: 220px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  color: #475569;
}

/* Status select */
.status-select-wrapper {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  position: relative;
  transition: opacity 0.2s;
}

.status-select-wrapper.is-updating { opacity: 0.6; }

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}

.dot-pending  { background: #f59e0b; }
.dot-approved { background: #10b981; }
.dot-rejected { background: #ef4444; }

.status-select {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 0.35rem 0.6rem;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  background-color: white;
  appearance: auto;
}

.status-select:focus { outline: none; }
.status-select:disabled { opacity: 0.6; cursor: not-allowed; }

.sel-pending  { border-color: #f59e0b; color: #92400e; background: #fffbeb; }
.sel-approved { border-color: #10b981; color: #065f46; background: #ecfdf5; }
.sel-rejected { border-color: #ef4444; color: #991b1b; background: #fef2f2; }

.status-spinner { color: #667eea; font-size: 0.85rem; }

/* Dropdown actions */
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

.dropdown { position: relative; }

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
  transition: all 0.15s ease;
}

.dropdown-item:hover { background: #f8fafc; }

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

.pagination-section {
  display: flex;
  justify-content: flex-end;
  padding: 1rem 0.5rem 0.5rem;
}
</style>
