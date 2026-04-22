<script setup lang="ts">
import { RouterLink } from 'vue-router';

const goBack = () => {
  window.history.back();
};
</script>

<style>
/* ... other CSS styles ... */


.card {
  border: none;
  box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

.text-muted {
  font-size: 16px;
  margin-bottom: 20px;
}

.btn-primary {
  background-color: #007bff;
  border-color: #007bff;
}

</style>
<template>
  <div class="container-fluid py-4">
    
    <div class="row mt-4 justify-content-center">
      <div class="col-lg-12 col-md-12 col-sm-1 mx-auto">
        <div class="card">
          <div class="card-body text-center">
            <h1 class="text-danger">Access Denied</h1>
            <p class="text-muted">You do not have the necessary permissions to view this page.</p>
            <a @click="goBack()" class="btn btn-primary">Return to Back</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
