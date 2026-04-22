<script setup>
import { reactive, ref, watch, onMounted, onUnmounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useServiceStore } from '@/stores/serviceStore'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';
import NoPermission from '@/pages/NoPermission.vue';
import { toast } from 'vue3-toastify';
import Swal from 'sweetalert2'; 
const serviceStore = useServiceStore();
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

const deleteService = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "Do you want to delete this service?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#64748b',
    confirmButtonText: '<i class="fas fa-trash me-2"></i>Yes, delete it!',
    cancelButtonText: '<i class="fas fa-times me-2"></i>Cancel',
    customClass: {
      popup: 'custom-swal-popup',
      title: 'custom-swal-title',
      confirmButton: 'custom-swal-confirm',
      cancelButton: 'custom-swal-cancel'
    },
    backdrop: true,
    allowOutsideClick: false
  });

  if (result.isConfirmed) {
    try {
      Swal.fire({
        title: 'Deleting...',
        text: 'Please wait while we delete the service',
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
      
      await serviceStore.deleteService(id);
      
      await Swal.fire({
        title: 'Deleted!',
        text: 'Service has been deleted successfully.',
        icon: 'success',
        confirmButtonColor: '#10b981',
        confirmButtonText: 'OK',
        customClass: {
          popup: 'custom-swal-popup',
          title: 'custom-swal-title',
          confirmButton: 'custom-swal-confirm'
        }
      });
      
      getResults();
      toast.success('Service deleted successfully!');
    } catch (error) {
      console.error('Delete error:', error);
      Swal.fire({
        title: 'Error!',
        text: 'Failed to delete service. Please try again.',
        icon: 'error',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'OK',
        customClass: {
          popup: 'custom-swal-popup',
          title: 'custom-swal-title',
          confirmButton: 'custom-swal-confirm'
        }
      });
      
      toast.error('Failed to delete service!');
    }
  }
};

const getResults = async () => {
  await serviceStore.getService(state.page, state.limit, state.keyword); 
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
  <div class="row" v-if="can('service-create')">
    <div class="service-container">
      <div class="header-section">
        <div class="row align-items-center">
          <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
            <div class="header-content">
              <div class="icon-wrapper">
                <i class="fas fa-service"></i>
              </div>
              <div class="header-text">
                <h1 class="service-title">Service</h1>
               <p class="service-subtitle">Manage and control all service entries</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12 mb-3 mb-lg-0 d-flex justify-content-lg-center">
            <div class="stats-card">
              <div class="stats-icon">
                <i class="fas fa-chart-bar"></i>
              </div>
              <div class="stats-info">
                <span class="stats-label">Total</span>
                <strong class="stats-value">{{ serviceStore.services?.total || 0 }}</strong>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-12 d-flex justify-content-lg-end justify-content-start">
            <div v-if="can('service-create')">
              <RouterLink to="service/create" class="btn-create-primary">
                <i class="fas fa-plus-circle"></i>
                <span>New Service</span>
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
                <option value="500">500</option>
                <option value="1000">1000</option>
                <option :value="serviceStore.services?.total">All</option>
              </select>
            </div>
          </div>
          <div class="col-md-10 col-sm-8 col-12">
            <div class="filter-group">
              <label class="filter-label">Search</label>
              <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="search" class="form-control search-input" placeholder="Search by service name..."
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
                <th class="col-creator">Creator</th>
                  <th class="col-org">Name</th>
                <th class="col-type">Language</th>
                <th class="col-type">Price Start</th>
                <th class="col-status">Status</th>
                <th class="col-actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(service, index) in serviceStore.services?.data"
                :key="service?.id" 
                class="table-row"
                :class="{ 'dropdown-open': openDropdownId === service?.id }">
                <td class="col-index">
                  <span class="badge-index">
                    {{ serviceStore.services?.from + index }}
                  </span>
                </td>

                <td class="col-creator">
                  <div class="creator-info">
                    <div class="avatar-small">
                      {{ service?.user?.name?.charAt(0)?.toUpperCase() }}
                    </div>
                    <div class="creator-details">
                      <span class="creator-name">{{ service?.user?.name }}</span>
                      <small class="creator-type">{{ service?.user?.user_type }}</small>
                    </div>
                  </div>
                </td>
                
                <td class="col-org">
                  <div class="service-info">
                    <div class="service-icon-wrapper">
                      <i :class="service?.icon_name"></i>
                    </div>
                    <div class="service-details">
                      <a 
                        target="_blank" 
                        :href="`/service/${service?.slug}`" 
                        class="service-name">
                        {{ service?.service_name }}
                      </a>
                      <small class="service-slug">{{ service?.slug }}</small>
                    </div>
                  </div>
                </td>
                
                <td class="col-type">
                  <span class="badge bg-info text-white">{{ service?.language === 'bn' ? 'Bengali' : 'English' }}</span>
                </td>
                <td>{{ service?.minimum_price }}</td>
                <td class="col-status">
                  <span class="status-badge" :class="{
                    'status-inactive': service?.status == 0,
                    'status-active': service?.status == 1,
                    'status-deactive': service?.status == 2
                  }">
                    <i v-if="service?.status == 0" class="fas fa-clock"></i>
                    <i v-else-if="service?.status == 1" class="fas fa-check-circle"></i>
                    <i v-else class="fas fa-ban"></i>
                    {{ service?.status == 0 ? 'Inactive' : service?.status == 1 ? 'Active' : 'Deactive' }}
                  </span>
                </td>

                <td class="col-actions">
                  <div class="dropdown">
                    <button 
                      class="btn-actions" 
                      type="button" 
                      :aria-expanded="openDropdownId === service?.id ? 'true' : 'false'"
                      @click="toggleDropdown(service?.id, $event)">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul 
                      class="dropdown-menu dropdown-actions" 
                      :class="{ 'show': openDropdownId === service?.id }">
                      <li v-if="can('service-link')">
                        <a 
                          target="_blank" 
                          :href="`${service?.page_link}`" 
                          class="dropdown-item"
                          @click="closeDropdown">
                          <i class="fas fa-link"></i> Go Link
                        </a>
                      </li>
                      <li v-if="can('service-list')">
                        <a 
                          :href="`/service/${service?.slug}`" 
                          class="dropdown-item"
                          @click="closeDropdown" target="_blank">
                          <i class="fas fa-eye"></i> View
                        </a>
                      </li>
                      <li v-if="can('service-create')">
                        <RouterLink 
                          :to="`duplicate-service/${service?.id}`" 
                          class="dropdown-item"
                          @click="closeDropdown">
                          <i class="fas fa-copy"></i> Duplicate
                        </RouterLink>
                      </li>
                      <li v-if="can('service-edit')">
                        <RouterLink 
                          class="dropdown-item" 
                          :to="`service/${service?.id}/edit`"
                          @click="closeDropdown">
                          <i class="fas fa-edit"></i> Edit
                        </RouterLink>
                      </li>
                      <li v-if="can('service-delete')">
                        <a 
                          @click.prevent="deleteService(service?.id); closeDropdown()" 
                          class="dropdown-item text-danger" 
                          role="button">
                          <i class="fas fa-trash"></i> Delete
                        </a>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>

              <tr v-if="!serviceStore.services?.data || !serviceStore.services?.data?.length">
                <td colspan="7">
                  <div class="empty-state">
                    <div class="empty-icon">
                      <i class="fas fa-inbox"></i>
                    </div>
                    <h5>No Service Found</h5>
                    <p>Try adjusting your search filters</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="pagination-section">
          <Bootstrap5Pagination 
            :limit="4" 
            :data="serviceStore.services"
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

.col-index { width: 5%; }
.col-creator { width: 15%; }
.col-org { width: 25%; }
.col-type { width: 12%; }
.col-status { width: 12%; }
.col-actions { width: 10%; }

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

.creator-info,
.service-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.avatar-small,
.service-icon-wrapper {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  flex-shrink: 0;
}

.service-icon-wrapper {
  background: linear-gradient(135deg, #667eea20, #764ba220);
  color: #667eea;
  font-size: 1.1rem;
}

.creator-details,
.service-details {
  display: flex;
  flex-direction: column;
  gap: 0.2rem;
  min-width: 0;
}

.creator-name,
.service-name {
  font-weight: 700;
  color: #1e293b;
  font-size: 0.875rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.service-name {
  text-decoration: none;
  transition: color 0.2s ease;
}

.service-name:hover {
  color: #667eea;
}

.creator-type,
.service-slug {
  color: #94a3b8;
  font-size: 0.75rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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

.status-deactive {
  background: #fee2e2;
  color: #991b1b;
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

.dropdown-actions {
  position: absolute !important;
  top: calc(100% + 8px) !important;
  right: 0 !important;
  left: auto !important;
  margin: 0 !important;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15) !important;
  padding: 0.5rem 0;
  min-width: 180px;
  background: white !important;
  z-index: 9999 !important;
  display: none;
}

.dropdown-actions.show {
  display: block !important;
  animation: dropdownFade 0.2s ease;
}

@keyframes dropdownFade {
  from {
    opacity: 0;
    transform: translateY(-8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.dropdown-item {
  padding: 0.65rem 1rem;
  font-size: 0.8rem;
  font-weight: 500;
  color: #334155;
  display: flex;
  align-items: center;
  gap: 0.65rem;
  border-left: 3px solid transparent;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.2s ease;
}

.dropdown-item:hover {
  background: linear-gradient(90deg, #f8f9ff 0%, #f0f2ff 100%);
  border-left-color: #667eea;
  color: #667eea;
  padding-left: 1.25rem;
}

.dropdown-item i {
  width: 16px;
  text-align: center;
  font-size: 0.85rem;
  flex-shrink: 0;
}

.dropdown-item.text-danger {
  color: #dc2626;
}

.dropdown-item.text-danger:hover {
  background: linear-gradient(90deg, #fef2f2 0%, #fee2e2 100%);
  border-left-color: #ef4444;
  color: #dc2626;
}

.empty-state {
  text-align: center;
  padding: 3rem 1rem;
}

.empty-icon {
  font-size: 3.5rem;
  color: #cbd5e0;
  margin-bottom: 1rem;
}

.empty-state h5 {
  font-size: 1.1rem;
  font-weight: 700;
  color: #475569;
  margin-bottom: 0.5rem;
}

.empty-state p {
  font-size: 0.875rem;
  color: #94a3b8;
  margin-bottom: 0;
}

.pagination-section {
  padding: 1rem 0;
}

/* Responsive */
@media (max-width: 768px) {
  .header-section {
    padding: 1.5rem 1rem;
  }
  
  .icon-wrapper {
    width: 48px;
    height: 48px;
    font-size: 1.5rem;
  }
  
  .service-title {
    font-size: 1.4rem !important;
  }
  
  .stats-card {
    min-width: 180px;
  }
  
  .filter-section {
    padding: 1rem;
  }
  
  .table-wrapper {
    padding: 0.75rem;
  }
  
  .table-header th,
  .table-row td {
    padding: 0.75rem 0.5rem;
    font-size: 0.8rem;
  }
}

@media (max-width: 576px) {
  .header-text .service-title {
    font-size: 1.2rem !important;
  }
  
  .stats-card {
    min-width: 100%;
  }
  
  .btn-create-primary {
    width: 100%;
    justify-content: center;
  }
}
</style>
