<script setup>
import { onMounted } from 'vue';
onMounted(() => {
    console.log('ExampleComponent mounted');
});

</script>
<template>
     <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-4">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">All Roles</h5>
                                <p class="text-sm mb-0">
                                     data.
                                </p>
                        

                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{route(Request::segment(1).'.role.create')}}"
                                    class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; New Role</a>

                            </div>
                        </div>
                      </div>
                        <div class="card-body px-0 pb-0">
                            <div class="table table-responsive">
                                <table class="table table-bordered align-items-center mb-0" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                    <th>Sl</th>
                                    <th>Role Name</th>
                                    <th>Permission</th>
                                    <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Role Name</th>
                                        <th>Permission</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                      </div>
                </div>
             </div>
         </div>
        </div>
   
</template>

