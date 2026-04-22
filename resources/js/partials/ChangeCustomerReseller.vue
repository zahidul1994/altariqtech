<script setup>
import { reactive, onMounted, watch } from 'vue';
import { toast } from 'vue3-toastify';
import { useResellerStore } from '@/stores/resellerStore'
import { useSubResellerStore } from '@/stores/subResellerStore'
import { useServerStore } from '@/stores/serverStore'
import { useServerPackageStore } from '@/stores/serverPackageStore'
import { Button, HasError } from 'vform/src/components/bootstrap5';
import Form from 'vform';
const resellerStore = useResellerStore();
const serverPackageStore = useServerPackageStore();
const subResellerStore = useSubResellerStore();
const serverStore = useServerStore();
const props = defineProps({
  ids: {
    type: Array,
    default: () => []
  }
});
const emit = defineEmits(['change-customer-reseller']);

const state = reactive({
  modalChangeCustomerReseller: null,
});
onMounted(() => {
  state.modalChangeCustomerReseller = new bootstrap.Modal('#changeCustomerReseller', {});
  setTimeout(() => {
    openModal();
  }, 0);

});
const form = reactive(new Form({
  ids: props.ids || [],
  server_id: '',
  reseller_id: '',
  sub_reseller_id: '',
  server_package_id: '',
  remove_sub_reseller: 0,

}));

function closeModal() {
  if (state.modalChangeCustomerReseller) {
    state.modalChangeCustomerReseller.hide();
    const modalEl = document.getElementById('changeCustomerReseller');
    if (modalEl) {
      modalEl.removeAttribute('aria-hidden');
      modalEl.style.display = 'none';
      modalEl.classList.remove('show');
    }

  }
  formReset();
}

const updateRemoveSubReseller= async()=>{
   if(form.sub_reseller_id ==null){
       form.remove_sub_reseller=1
   }else{
    form.remove_sub_reseller=0
   }
}


watch([() => form.reseller_id, () => form.sub_reseller_id], updateRemoveSubReseller);

const updateSubReseller= async()=>{
   if(form.remove_sub_reseller ==1){
       form.sub_reseller_id=null
   }
}

watch([() => form.remove_sub_reseller], updateSubReseller);


function openModal() {
  state.modalChangeCustomerReseller.show();
}
const changeServer = async (value) => {
  if (form.sub_reseller_id) {
    serverPackageStore.getActiveSubResellerServerPackage(form.sub_reseller_id, value).then(() => {
      serverPackageStore?.activeServerPackage
    });
  } else {
    serverPackageStore.getActiveResellerServerPackage(form.reseller_id, value).then(() => {
      serverPackageStore?.activeServerPackage
    });
  }


};
resellerStore.getAllActiveResellers().then(() => {
  resellerStore?.activeResellers;
});

const changeReseller = async (value) => {
  form.server_id = '',
    form.server_package_id = '',
    form.sub_reseller_id = '',
    subResellerStore.getAllSubResellerByResellerId(value).then(() => {
      subResellerStore?.activeSubResellers;

    });
  serverStore.getAllActiveServerByResellerId(value).then(() => {
    serverStore?.activeServer;

  });

};

const changeSubReseller = async (value) => {
  form.server_id = '',
    form.server_package_id = '',
    serverStore.getAllActiveServerBySubResellerId(value).then(() => {
      serverStore?.activeServer;

    });

};



const changeCustomerReseller = () => {
  form.post(`change-bulk-customer-reseller`)
    .then((response) => {
      toast.success(response.data.message);
      closeModal();

    })
    .catch(error => {
      console.error("Error deleting post:", error);

    });

};

const formReset = async () => {
  form.reset();
  emit('change-customer-reseller', false);
};


</script>

<template>
  <div>
    <form method="POST" @submit.prevent="changeCustomerReseller" @keydown="form.onKeydown($event)">
      <div class="modal fade " id="changeCustomerReseller" tabindex="-1" aria-labelledby="modalchangeCustomerReseller"
        aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalchangeCustomerReseller">Change Customer Reseller</h5>
              <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-12">
                  <label for="reseller_id" class="form-label">Select Reseller <span class="text-danger">*</span>
                  </label>
                  <div class="mb-1">
                    <v-select v-model="form.reseller_id" @update:modelValue="changeReseller"
                      :options="resellerStore?.activeResellers" label=name
                      :reduce="activeResellers => activeResellers.id" id="reseller_id"
                      :class="{ 'is-invalid': form.errors.has('reseller_id') }"></v-select>
                    <HasError :form="form" field="reseller_id" />
                  </div>
                </div>
                <div class="col-md-12">
                  <label for="sub_reseller_id" class="form-label">Select Sub Reseller </label>
                  <div class="mb-1">
                    <v-select v-model="form.sub_reseller_id" @update:modelValue="changeSubReseller"
                      :options="subResellerStore?.activeSubResellers" label=name
                      :reduce="activeResellers => activeResellers.id" id="sub_reseller_id"
                      :class="{ 'is-invalid': form.errors.has('sub_reseller_id') }"></v-select>
                    <HasError :form="form" field="sub_reseller_id" />
                  </div>
                </div>
                <div class="col-md-12">
                  <label for="remove_sub_reseller_id" class="form-label">Remove Sub Reseller</label>
                  <div class="d-flex">
                     <div class="form-check">
                            <input class="form-check-input" type="radio" id="remove_sub_reseller_yes" v-model="form.remove_sub_reseller" value="1">
                            <label class="form-check-label" for="remove_sub_reseller_yes">
                               Yes &nbsp; &nbsp;
                            </label>
                            </div>
                       
                            <div class="form-check">
                            <input class="form-check-input" type="radio"  id="remove_sub_reseller_no" v-model="form.remove_sub_reseller" value="0">
                            <label class="form-check-label" for="remove_sub_reseller_no">
                                No
                            </label>
                        </div>
                  </div>
                  </div>

                <div class="col-md-12">
                  <label for="server_id" class="form-label">Select Server <span class="text-danger">*</span> </label>
                  <div class="mb-1">
                    <v-select @update:modelValue="changeServer" v-model="form.server_id"
                      :options="serverStore?.activeServer" label=server_name :reduce="server => server.id"
                      id="server_id" :class="{ 'is-invalid': form.errors.has('server_id') }"></v-select>
                    <HasError :form="form" field="server_id" />
                  </div>
                </div>
                <div class="col-md-12">
                  <label for="server_package_id" class="form-label">Select Package <span
                      class="text-danger">*</span></label>
                  <div class="mb-3">
                    <v-select v-model="form.server_package_id" :options="serverPackageStore?.activeServerPackage"
                      label=package_name :reduce="server_package_id => server_package_id.server_package_id"
                      :class="{ 'is-invalid': form.errors.has('server_package_id') }" required></v-select>
                    <HasError :form="form" field="server_package_id" />

                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Close</button>
              <Button type="submit" :form="form" class="btn bg-gradient-primary m-0 ms-2">Update Now</Button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>
