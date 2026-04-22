<script setup>
import { reactive, watch, onMounted } from 'vue'
import Form from 'vform'
import moment from 'moment'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import NoPermission from '@/pages/NoPermission.vue';
import CommonSeo from '@/pages/CommonSeo.vue';
import { useBlogStore } from '@/stores/blogStore'
import { useCategoryStore } from '@/stores/categoryStore'
const blogStore = useBlogStore();
const router = useRouter();
const route = useRoute();
const categoryStore = useCategoryStore();
categoryStore.getAllCategory().then(() => {
    categoryStore.allCategories;
});
const form = reactive(new Form({
     title: '',
    slug: '',
    category_ids: [],
    introduction: '',
    publish_date: '',
    description: '',
    photo: '',
    photo_url: '',
    meta_title: '',
    meta_description: '',
    keyword: [],
    canonical_tag: '',
    json_schema: '',
    status: '',
    
}));
blogStore.editBlog(route.params.id).then(() => {
    form.fill(blogStore.blog);
    if(blogStore.blog.keyword){
        form.keyword = blogStore.blog.keyword.split(',');
    }
    if (blogStore.blog.category_ids) {
        try {
            const parsedCategories = JSON.parse(blogStore.blog.category_ids);
            if (Array.isArray(parsedCategories)) {
                form.category_ids = parsedCategories;
            } else {
                form.category_ids = [];
            }
        } catch (error) {
            console.error('Error parsing category IDs:', error);
            form.category_ids = [];
        }
    } else {
        form.category_ids = [];
    }
 
});

const updateImage = () => {
    return form.photo;
};
const changePhoto = (event) => {
    let file = event.target.files[0];
    let reader = new FileReader();
    reader.onload = event => {
        form.photo = event.target.result
    };
    reader.readAsDataURL(file);
};

const duplicateBlog = async () => {
    try {

        await form.post(`blog`).then((response) => {
            if (response.data.success == true) {
                toast.success('Blog Duplicated Successfully');
                router.push({ path: '/portal/blog' });
            } else {
                toast.error("Something Was Wrong");
            }
        });

    } catch (error) {
        toast.error('Submit failed');
    }
};

const makeSlug = (text) => {
    if (text) {
        form.slug = text
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\u0980-\u09FF\w\-]+/g, '') 
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }
};

</script>

<template>
     <div class="row" v-if="can('blog-edit')">
        <div class="col-lg-12 col-12 mx-auto">
            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Duplicate Blog</h5>
                    <RouterLink to="/portal/blog" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </RouterLink>
                </div>

                <AlertError :form="form" />
                <hr class="horizontal dark my-3">

                <form method="POST" @submit.prevent="duplicateBlog" @keydown="form.onKeydown($event)">
                    <div class="row">
                        <!-- Left Column - Main Details -->
                        <div class="col-lg-8">
                            <!-- Holiday Details -->
                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-primary">
                                    <h6 class="mb-0 text-white">Blog  </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="title" class="form-label">Blog Title <span
                                                    class="text-danger">*</span></label>
                                            <input v-model="form.title" @keyup="makeSlug(form.title)" type="text"
                                                class="form-control" id="title" placeholder="Enter blog title">
                                            <HasError :form="form" field="title" />
                                        </div>
                                        <div class="col-md-9 mb-3">
                                            <label for="slug" class="form-label">Slug</label>
                                            <input v-model="form.slug" type="text" class="form-control" id="slug"
                                                placeholder="holiday-slug">
                                            <HasError :form="form" field="slug" />
                                        </div>
                                         <div class="col-md-3 mb-3">
                                            <label for="publish_date" class="form-label">Publish Date <span
                                                    class="text-danger">*</span></label>
                                            <input v-model="form.publish_date" type="date" class="form-control"
                                                id="publish_date" placeholder="Select publish date">
                                            <HasError :form="form" field="publish_date" />
                                        </div>
                                       <div class="col-md-12 mb-3">
                                            <label for="category_ids" class="form-label">Select Category <span
                                                    class="text-danger">*</span></label>
                                            <v-select v-model="form.category_ids" multiple
                                                :options="categoryStore.allCategories" label="category_name"
                                                :reduce="category_name => category_name.id" required
                                                id="category_ids"
                                                :class="{ 'is-invalid': form.errors.has('category_ids') }" />
                                            <HasError :form="form" field="category_ids" />
                                        </div>
                                       
                                        <div class="col-md-12 mb-3">
                                            <label for="introduction" class="form-label">Introduction</label>
                                            <textarea v-model="form.introduction" class="form-control" id="introduction"
                                                rows="3"
                                                placeholder="Brief introduction about the holiday"></textarea>
                                            <HasError :form="form" field="introduction" />
                                        </div>



                                    </div>
                                </div>
                            </div>

                            <!-- SEO Configuration -->
                            <div class="card shadow-sm border">
                                <div class="card-header bg-gradient-info">
                                    <h6 class="mb-0 text-white">SEO Configuration</h6>
                                </div>
                                <div class="card-body">
                                    <CommonSeo :form="form" :HasError="HasError" />
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Owner & Media -->
                        <div class="col-lg-4">
                            <!-- Owner Information -->
                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-success">
                                    <h6 class="mb-0 text-white">Other Information</h6>
                                </div>
                                <div class="card-body">
                                   
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select v-model="form.status" class="form-select" id="status">
                                            <option :value="1">Active</option>
                                            <option :value="0">Inactive</option>
                                        </select>
                                        <HasError :form="form" field="status" />
                                    </div>
                                </div>
                            </div>

                            <!-- Photo Upload -->
                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-warning">
                                    <h6 class="mb-0 text-white">Blog Photo</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <label for="photo" class="form-label">Upload Photo</label>
                                        <input type="file" class="form-control" id="photo" @change="changePhoto($event)"
                                            accept="image/*">
                                        <HasError :form="form" field="photo" />
                                    </div>
                                    <div v-if="form.photo" class="mt-3">
                                        <img :src="updateImage()" alt="Preview" class="img-fluid rounded border"
                                            style="max-height: 200px; width: 100%; object-fit: cover;">
                                    </div>
                                    <div v-else class="text-center py-4">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No image selected</p>
                                    </div>
                                    <div class="mt-3">
                                        <label for="photo_url" class="form-label">Or Photo URL <a href="/filemanager" target="_blank"><i class="fas fa-external-link-alt"></i></a></label>
                                        <input v-model="form.photo_url" type="text" class="form-control" id="photo_url"
                                            placeholder="Enter photo URL">
                                    </div>
                                </div>
                            </div>
                           
                            <div class="card shadow-sm border">
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <Button type="submit" :form="form" class="btn bg-gradient-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Duplicate Blog
                                        </Button>
                                        <RouterLink to="/portal/blog" class="btn btn-outline-secondary">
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