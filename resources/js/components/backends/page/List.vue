<script setup>
import { reactive, ref, watch, onMounted, onUnmounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { usePageStore } from '@/stores/pageStore'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';
import NoPermission from '@/pages/NoPermission.vue';
import { toast } from 'vue3-toastify';
import Swal from 'sweetalert2'; 

const pageStore = usePageStore();
const state = reactive({
  page: 1,
  limit: 20,
  keyword: '',
  type: '',
});
const openDropdownId = ref(null);

// Close dropdown when clicking outside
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

const deletePage = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "Do you want to delete this page?",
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
        text: 'Please wait while we delete the page',
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
      
      await pageStore.deletePage(id);
      
      await Swal.fire({
        title: 'Deleted!',
        text: 'Page has been deleted successfully.',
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
      toast.success('Page deleted successfully!');
    } catch (error) {
      console.error('Delete error:', error);
      Swal.fire({
        title: 'Error!',
        text: 'Failed to delete page. Please try again.',
        icon: 'error',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'OK',
        customClass: {
          popup: 'custom-swal-popup',
          title: 'custom-swal-title',
          confirmButton: 'custom-swal-confirm'
        }
      });
      
      toast.error('Failed to delete holiday!');
    }
  }
};

const getResults = async () => {
  await pageStore.getPage(state.page, state.limit, state.keyword, state.type);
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
watch(() => state.type, () => {
  state.page = 1;
  getResults();
});

getResults();


const updateType = async (page, newType) => {
    try {
        await pageStore.updatePageType(page.id, newType);
        page.type = newType;
        toast.success('Type updated!');
    } catch (error) {
        toast.error('Failed to update type!');
    }
};  
</script>

<template>
  <div class="row" v-if="can('page-create')">
    <div class="page-container">
      <div class="header-section">
        <div class="row align-items-center">
          <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
            <div class="header-content">
              <div class="icon-wrapper">
                <i class="fas fa-calendar-alt"></i>
              </div>
              <div class="header-text">
                <h1 class="page-title">Pages</h1>
                <p class="page-subtitle">Manage and control all page entries</p>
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
                <strong class="stats-value">{{ pageStore.pages.total || 0 }}</strong>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-12 d-flex justify-content-lg-end justify-content-start">
            <div v-if="can('page-create')">
              <RouterLink to="page/create" class="btn-create-primary">
                <i class="fas fa-plus-circle"></i>
                <span>New Page</span>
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
                <option :value="pageStore.pages.total">All</option>
              </select>
            </div>
          </div>

          <div class="col-md-2 col-sm-4 col-6">
            <div class="filter-group">
              <label class="filter-label">Page Type</label>
              <select class="form-select filter-select" v-model="state.type">
                <option value="">All Types</option>
                <option value="default">Default</option>
                <option value="tool">Tool</option>
                <option value="service">Service</option>
                <option value="external">External</option>
                <option value="order">Order</option>
              </select>
            </div>
          </div>

          <div class="col-md-8 col-sm-12 col-12">
            <div class="filter-group">
              <label class="filter-label">Search</label>
              <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="search" class="form-control search-input" placeholder="Search by name, phone, email..."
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
                <th class="col-type">Type</th>
                <th class="col-status">Status</th>
                <th class="col-actions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(page, index) in pageStore.pages.data"
                :key="page?.id" 
                class="table-row"
                :class="{ 'dropdown-open': openDropdownId === page?.id }">
                <td class="col-index">
                  <span class="badge-index">{{ pageStore.pages.from + index }}</span>
                </td>

                <td class="col-creator">
                  <div class="creator-info">
                    <div class="avatar-small">{{ page?.user?.name?.charAt(0)?.toUpperCase() }}</div>
                    <div class="creator-details">
                      <span class="creator-name">{{ page?.user?.name }}</span>
                      <small class="creator-type">{{ page?.user?.user_type }}</small>
                    </div>
                  </div>
                </td>

                <td class="col-org">
                  <div class="org-info">
                    <div class="org-avatar"><i class="fas fa-building"></i></div>
                    <span class="org-name">
                      <a target="_blank" :href="`${page?.page_link}`" class="link-text">
                        {{ page?.page_name }}
                      </a>
                    </span>
                  </div>
                </td>

                <td class="col-type">
                  <div class="type-select-wrapper">
                    
                    <select
                      :value="page.type"
                      @change="updateType(page, $event.target.value)"
                      class="form-select" style="max-width: 130px;"
                      :class="`type-sel-${page?.type}`">
                      <option value="default">Default</option>
                      <option value="tool">Tool</option>
                      <option value="service">Service</option>
                      <option value="external">External</option>
                      <option value="order">Order</option>
                    </select>
                  </div>
                </td>

                <td class="col-status">
                  <span class="status-badge" :class="{
                    'status-inactive': page?.status == 0,
                    'status-active':   page?.status == 1,
                    'status-deactive': page?.status == 2
                  }">
                    <i v-if="page?.status == 0" class="fas fa-clock"></i>
                    <i v-else-if="page?.status == 1" class="fas fa-check-circle"></i>
                    <i v-else class="fas fa-ban"></i>
                    {{ page?.status == 0 ? 'Inactive' : page?.status == 1 ? 'Active' : 'Deactive' }}
                  </span>
                </td>

                <td class="col-actions">
                  <div class="dropdown">
                    <button class="btn-actions" type="button"
                      :aria-expanded="openDropdownId === page?.id ? 'true' : 'false'"
                      @click="toggleDropdown(page?.id, $event)">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-actions" :class="{ 'show': openDropdownId === page?.id }">
                      <li v-if="can('page-link')">
                        <a target="_blank" :href="`${page?.page_link}`" class="dropdown-item" @click="closeDropdown">
                          <i class="fas fa-link"></i> Go Link
                        </a>
                      </li>
                      <li v-if="can('page-list')">
                        <a :href="`${page?.page_link}`" class="dropdown-item" @click="closeDropdown" target="_blank">
                          <i class="fas fa-eye"></i> View
                        </a>
                      </li>
                      <li v-if="can('page-create')">
                        <RouterLink :to="`duplicate-page/${page?.id}`" class="dropdown-item" @click="closeDropdown">
                          <i class="fas fa-copy"></i> Duplicate
                        </RouterLink>
                      </li>
                      <li v-if="can('page-edit')">
                        <RouterLink class="dropdown-item" :to="`page/${page?.id}/edit`" @click="closeDropdown">
                          <i class="fas fa-edit"></i> Edit
                        </RouterLink>
                      </li>
                      <li v-if="can('page-delete')">
                        <a @click.prevent="deletePage(page?.id); closeDropdown()" class="dropdown-item text-danger" role="button">
                          <i class="fas fa-trash"></i> Delete
                        </a>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>

              <tr v-if="!pageStore.pages.data || !pageStore.pages.data.length">
                <td colspan="6">
                  <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                    <h5>No Page Found</h5>
                    <p>Try adjusting your search filters</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="pagination-section">
          <Bootstrap5Pagination :limit="4" :data="pageStore.pages"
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
.header-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  padding: 2.5rem 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 20px 60px rgba(102, 126, 234, 0.15);
  color: white;
}

.header-content {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

.icon-wrapper {
  width: 64px;
  height: 64px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.5rem;
  color: white;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(10px);
  flex-shrink: 0;
}

.header-text .page-title {
  font-size: 1.75rem;
  font-weight: 800;
  margin-bottom: 0.25rem;
  letter-spacing: -0.5px;
}

.header-text .page-subtitle {
  font-size: 0.95rem;
  margin-bottom: 0;
  opacity: 0.92;
  font-weight: 500;
}

.stats-card {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(20px);
  border-radius: 14px;
  padding: 0.75rem 1.25rem;
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  min-width: 220px;
}

.stats-card:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
  border-color: rgba(255, 255, 255, 0.3);
}

.stats-icon {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.25);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.stats-card:hover .stats-icon {
  background: rgba(255, 255, 255, 0.35);
  transform: scale(1.1);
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
  letter-spacing: 0.6px;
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
  justify-content: center;
  gap: 0.75rem;
  background: white;
  color: #667eea;
  padding: 0.85rem 1.75rem;
  border-radius: 12px;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  font-size: 0.95rem;
  border: 2px solid white;
  cursor: pointer;
}

.btn-create-primary:hover {
  color: #764ba2;
  background: #f3f4f6;
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
  border-color: #764ba2;
}

.btn-create-primary:active {
  transform: translateY(-1px);
}

.btn-create-primary i {
  font-size: 1.1rem;
}

.filter-section {
  background: white;
  border-radius: 14px;
  padding: 1.75rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.filter-label {
  font-size: 0.85rem;
  font-weight: 700;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.filter-select {
  padding: 0.75rem 1rem;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  background-color: white;
  color: #475569;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.3s ease;
  cursor: pointer;
}

.filter-select:hover {
  border-color: #cbd5e0;
  background-color: #f8f9fb;
}

.filter-select:focus {
  outline: none;
  border-color: #667eea;
  background-color: white;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.search-icon {
  position: absolute;
  left: 1rem;
  color: #94a3b8;
  font-size: 0.95rem;
  pointer-events: none;
}

.search-input {
  padding: 0.75rem 1rem 0.75rem 2.75rem;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  width: 100%;
  font-size: 0.875rem;
  transition: all 0.3s ease;
}

.search-input:hover {
  border-color: #cbd5e0;
  background-color: #f8f9fb;
}

.search-input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  background-color: white;
}

.table-wrapper {
  background: white;
  border-radius: 14px;
  overflow: visible;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  position: relative;
  z-index: 1;
  min-height: 500px; /* Add minimum height */
}

.table-responsive {
  overflow-x: auto;
  overflow-y: visible;
  -webkit-overflow-scrolling: touch;
  min-height: 400px; /* Add minimum height */
}

.holiday-table {
  margin-bottom: 0;
  border-collapse: separate;
  border-spacing: 0;
  position: relative;
  min-height: 400px; /* Add minimum height */
}

/* Ensure tbody has enough space */
.holiday-table tbody {
  min-height: 350px;
  display: table-row-group;
}

/* Ensure last rows have proper spacing for dropdown */
.table-row:nth-last-child(-n+3) {
  padding-bottom: 200px; /* Add padding for dropdown space */
}

/* Adjust dropdown for last rows to show upward */
.table-row:nth-last-child(-n+3) .dropdown-actions.show {
  top: auto !important;
  bottom: calc(100% + 8px) !important;
  transform-origin: bottom right;
  animation: dropdownSlideUp 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

@keyframes dropdownSlideUp {
  from {
    opacity: 0;
    transform: translateY(10px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.table-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.table-header th {
  padding: 1.25rem 1rem;
  font-weight: 700;
  font-size: 0.8rem;
  border: none;
  white-space: nowrap;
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

.col-phone {
  width: 18%;
}

.col-status {
  width: 15%;
}

.col-actions {
  width: 12%;
  position: relative;
}

.table-row {
  border-bottom: 1px solid #f1f5f9;
  transition: all 0.2s ease;
  position: relative;
  z-index: 1;
}

.table-row:hover {
  background: linear-gradient(to right, #f8f9ff 0%, #fafbff 100%);
  transform: translateX(2px);
  box-shadow: inset -4px 0 0 #667eea;
  z-index: 5;
}

.table-row.dropdown-open {
  z-index: 999 !important;
  position: relative;
}

.table-row:last-child {
  border-bottom: none;
}

.table-row td {
  padding: 1rem;
  vertical-align: middle;
  font-size: 0.875rem;
}

.badge-index {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  background: linear-gradient(135deg, #667eea15, #764ba215);
  color: #667eea;
  border-radius: 10px;
  font-weight: 700;
  font-size: 0.8rem;
  transition: all 0.2s ease;
}

.table-row:hover .badge-index {
  background: linear-gradient(135deg, #667eea25, #764ba215);
  transform: scale(1.05);
}

.creator-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.avatar-small {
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
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
  flex-shrink: 0;
  transition: all 0.2s ease;
}

.table-row:hover .avatar-small {
  transform: scale(1.1);
  box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
}

.creator-details {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.creator-name {
  font-weight: 700;
  color: #1e293b;
  font-size: 0.9rem;
}

.creator-type {
  color: #94a3b8;
  font-size: 0.8rem;
  text-transform: capitalize;
}

.org-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.org-avatar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #667eea20, #764ba220);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #667eea;
  font-size: 1rem;
  flex-shrink: 0;
  transition: all 0.2s ease;
}

.table-row:hover .org-avatar {
  background: linear-gradient(135deg, #667eea30, #764ba230);
  transform: scale(1.1);
}

.org-name {
  font-weight: 700;
  color: #1e293b;
  font-size: 0.9rem;
}

.phone-info {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #475569;
  transition: all 0.2s ease;
}

.phone-info i {
  color: #667eea;
  font-size: 0.85rem;
}

.table-row:hover .phone-info {
  color: #667eea;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.5rem 0.875rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 700;
  white-space: nowrap;
  transition: all 0.3s ease;
}

.status-badge i {
  font-size: 0.75rem;
}

.status-inactive {
  background: #fef3c7;
  color: #92400e;
}

.status-inactive:hover {
  background: #fde68a;
  transform: scale(1.05);
}

.status-active {
  background: #d1fae5;
  color: #065f46;
}

.status-active:hover {
  background: #a7f3d0;
  transform: scale(1.05);
}

.status-deactive {
  background: #fee2e2;
  color: #991b1b;
}

.status-deactive:hover {
  background: #fecaca;
  transform: scale(1.05);
}

.btn-actions {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f1f5f9;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  color: #475569;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 1rem;
  padding: 0;
  position: relative;
  z-index: 2;
  outline: none !important;
}

.btn-actions:hover,
.btn-actions:focus,
.btn-actions[aria-expanded="true"] {
  background: #667eea;
  border-color: #667eea;
  color: white;
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.btn-actions:active {
  transform: scale(0.98);
}

.btn-actions i {
  transition: transform 0.2s ease;
}

.btn-actions:hover i,
.btn-actions[aria-expanded="true"] i {
  transform: rotate(90deg);
}

.date-info {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #475569;
  font-weight: 600;
  transition: all 0.2s ease;
}

.date-info i {
  color: #667eea;
  font-size: 0.95rem;
}

.table-row:hover .date-info {
  color: #667eea;
}

/* Dropdown Position Fix */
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
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05) !important;
  padding: 0.5rem 0;
  min-width: 200px;
  max-width: 250px;
  max-height: 300px;
  overflow-y: auto;
  background: white !important;
  z-index: 9999 !important;
  transform-origin: top right;
  will-change: transform, opacity;
  display: none;
}

.dropdown-actions.show {
  display: block !important;
  animation: dropdownSlide 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

/* For last 3 rows, show dropdown upwards */
.table-row:nth-last-child(-n+3) .dropdown-actions {
  top: auto !important;
  bottom: calc(100% + 8px) !important;
  transform-origin: bottom right;
}

@keyframes dropdownSlide {
  from {
    opacity: 0;
    transform: translateY(-10px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.dropdown-item {
  padding: 0.75rem 1.25rem;
  transition: all 0.2s ease;
  font-size: 0.875rem;
  font-weight: 500;
  color: #334155;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  border-left: 3px solid transparent;
  white-space: nowrap;
  text-decoration: none;
  cursor: pointer;
  background: transparent;
  border-radius: 0;
}

.dropdown-item:first-child {
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
}

.dropdown-item:last-child {
  border-bottom-left-radius: 12px;
  border-bottom-right-radius: 12px;
}

.dropdown-item:hover,
.dropdown-item:focus {
  background: linear-gradient(90deg, #f8f9ff 0%, #f0f2ff 100%);
  border-left-color: #667eea;
  color: #667eea;
  padding-left: 1.5rem;
  outline: none;
}

.dropdown-item i {
  width: 18px;
  text-align: center;
  font-size: 0.9rem;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.dropdown-item:hover i {
  transform: scale(1.15);
}

.dropdown-item.text-danger {
  color: #dc2626;
}

.dropdown-item.text-danger:hover {
  background: linear-gradient(90deg, #fef2f2 0%, #fee2e2 100%);
  border-left-color: #ef4444;
  color: #dc2626;
}

/* Focus visible for accessibility */
.btn-actions:focus-visible {
  outline: 2px solid #667eea;
  outline-offset: 2px;
}

.dropdown-item:focus-visible {
  outline: 2px solid #667eea;
  outline-offset: -2px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .dropdown-actions {
    min-width: 180px;
  }

  .btn-actions {
    width: 36px;
    height: 36px;
    font-size: 0.9rem;
  }

  .dropdown-item {
    padding: 0.65rem 1rem;
    font-size: 0.8rem;
  }

  .dropdown-item:hover {
    padding-left: 1.25rem;
  }
}

@media (max-width: 576px) {
  .dropdown-actions {
    min-width: 160px;
  }

  .dropdown-item {
    padding: 0.6rem 0.85rem;
    font-size: 0.75rem;
    gap: 0.5rem;
  }

  .dropdown-item:hover {
    padding-left: 1.1rem;
  }

  .dropdown-item i {
    width: 16px;
    font-size: 0.8rem;
  }

  .btn-actions {
    width: 32px;
    height: 32px;
    font-size: 0.85rem;
  }
}

/* Scrollbar Styling for Dropdown */
.dropdown-actions::-webkit-scrollbar {
  width: 6px;
}

.dropdown-actions::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

.dropdown-actions::-webkit-scrollbar-thumb {
  background: #cbd5e0;
  border-radius: 10px;
}

.dropdown-actions::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>
