<script setup>
import { reactive, onMounted } from 'vue';
import { toast } from 'vue3-toastify';
import { Button, HasError } from 'vform/src/components/bootstrap5';
import Form from 'vform';
const props = defineProps({
  ids: {
    type: Array,
    default: () => []
  }
});
const emit = defineEmits(['renew-collection']);
 //
const state = reactive({
  modalChangeExpireDate: null,
});
onMounted(() => {
  state.modalChangeExpireDate = new bootstrap.Modal('#changeRenewCollection', {});
  setTimeout(() => {
    openModal();
  }, 0);
  formReset();
});
const form = reactive(new Form({
  ids: props.ids || [],
  renew_days: null,
 }));

function closeModal() {
  if (state.modalChangeExpireDate) {
    state.modalChangeExpireDate.hide();
    const modalEl = document.getElementById('changeRenewCollection');
    if (modalEl) {
      modalEl.removeAttribute('aria-hidden');
      modalEl.style.display = 'none';
      modalEl.classList.remove('show');
    }
    
  }
  formReset();
}


function openModal() {
  state.modalChangeExpireDate.show();
}

const bulkRenewCollection = () => {
 form.post(`bulk-renew-collection`)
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
   emit('renew-collection', false);
};


</script>

<template>
  <div>
    <form method="POST"  @submit.prevent="bulkRenewCollection" @keydown="form.onKeydown($event)">
      <div class="modal fade " id="changeRenewCollection" tabindex="-1" aria-labelledby="modalChanceRenew"
        aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalChanceRenew">BulK Renew  Collection</h5>
              <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-12">
                  <label for="renew_days" class="form-label">Select Days Or Month * </label>
                  <div class="">
                    <v-select required v-model="form.renew_days" id="renew_days" :reduce="type => type.id" :options="[
                      { label: 'Full Month', id: 30 },
                      { label: '15 Days', id: 15 },
                      { label: '7 Days', id: 7 },
                      { label: '3 Days', id: 3 },
                     
                    ]"></v-select>
                    <HasError :form="form" field="renew_days" />
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button  type="button" class="btn btn-secondary" @click="closeModal">Close</button>
              <Button type="submit" :form="form" class="btn bg-gradient-primary m-0 ms-2">Renew Now</Button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>
