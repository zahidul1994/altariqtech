<script setup>
import { reactive, watch, onMounted } from 'vue'
import Form from 'vform'
import moment from 'moment'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import NoPermission from '@/pages/NoPermission.vue';
import CommonSeo from '@/pages/CommonSeo.vue';
import { usePageStore } from '@/stores/pageStore'
import { useLanguageStore } from '@/stores/languageStore'
const pageStore = usePageStore();
const router = useRouter();
const route = useRoute();
const languageStore = useLanguageStore();
languageStore.getAllLanguage().then(() => {
    languageStore.languages
   
});
const form = reactive(new Form({
    page_name: '',
    slug: '',
    language: '',
    page_link: '',
    introduction: '',
    description: '',
    photo: '',
    photo_url: '',
    meta_title: '',
    meta_description: '',
    keyword: [],
    canonical_tag: '',
    json_schema: '',
    status: '',
    type: '',
    faqs: [
        {
            question: '',
            answer: ''
        }
    ],
}));
pageStore.editPage(route.params.id).then(() => {
    form.fill(pageStore.page);
    if(pageStore.page.keyword){
        form.keyword = pageStore.page.keyword.split(',');
    }
    if (pageStore.page.faqs) {
        try {
            const parsedFaqs = JSON.parse(pageStore.page.faqs);
            if (Array.isArray(parsedFaqs) && parsedFaqs.length > 0) {
                form.faqs = parsedFaqs.map(element => ({
                    question: element.question || '',
                    answer: element.answer || ''
                }));
            } else {
                form.faqs = [{ question: '', answer: '' }];
            }
        } catch (error) {
            console.error('Error parsing FAQs:', error);
            form.faqs = [{ question: '', answer: '' }];
        }
    } else {

        form.faqs = [{ question: '', answer: '' }];
    }
});
const addFaqs = () => {
    if (!form.faqs) {
        form.faqs = [];
    }


    if (!Array.isArray(form.faqs)) {
        form.faqs = [];
    }

    form.faqs.push({ question: '', answer: '' });
};

const removeFaqs = (index) => {
    if (!form.faqs || !Array.isArray(form.faqs)) {
        return;
    }


    if (form.faqs.length <= 1) {
        toast.warning('At least one FAQ is required');
        return;
    }

    form.faqs.splice(index, 1);
};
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

const duplicatePage = async () => {
    try {

        await form.post(`page`).then((response) => {
            if (response.data.success == true) {
                toast.success('Page Duplicated Successfully');
                router.push({ path: '/portal/page' });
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
     <div class="row" v-if="can('page-edit')">
        <div class="col-lg-12 col-12 mx-auto">
            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Duplicate Page</h5>
                    <RouterLink to="/portal/page" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </RouterLink>
                </div>

                <AlertError :form="form" />
                <hr class="horizontal dark my-3">

                <form method="POST" @submit.prevent="duplicatePage" @keydown="form.onKeydown($event)">
                    <div class="row">
                        <!-- Left Column - Main Details -->
                        <div class="col-lg-8">
                            <!-- Holiday Details -->
                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-primary">
                                    <h6 class="mb-0 text-white">Page  </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="page_name" class="form-label">Page Name <span
                                                    class="text-danger">*</span></label>
                                            <input v-model="form.page_name" @keyup="makeSlug(form.page_name)" type="text"
                                                class="form-control" id="page_name" placeholder="Enter page name">
                                            <HasError :form="form" field="page_name" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="slug" class="form-label">Slug</label>
                                            <input v-model="form.slug" type="text" class="form-control" id="slug"
                                                placeholder="holiday-slug">
                                            <HasError :form="form" field="slug" />
                                        </div>
                                       
                                        <div class="col-md-12 mb-3">
                                            <label for="page_link" class="form-label">Page Link</label>
                                            <input v-model="form.page_link" type="text" class="form-control" id="page_link"
                                                placeholder="Enter page link">
                                            <HasError :form="form" field="page_link" />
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
                                       
                                             <label for="language" class="form-label">Language * </label>
                                                    <v-select v-model="form.language"  
                                                :options="languageStore.languages" label="language"
                                                :reduce="language => language.shortname" required
                                                id="language"
                                                :class="{ 'is-invalid': form.errors.has('language') }" />
                                                    
                                                    <HasError :form="form" field="language" />
                                               
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select v-model="form.status" class="form-select" id="status" required>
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
                                    <h6 class="mb-0 text-white">Page Photo</h6>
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
                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label for="faqs" class="form-label">FAQs</label>
                                    <div class="faq-container">
                                        <div class="faq-list">
                                            <div v-for="(faq, index) in form.faqs" :key="index"
                                                class="faq-item mb-3 p-3 border rounded bg-light">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <strong class="text-primary">FAQ #{{ index + 1 }}</strong>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        @click="removeFaqs(index)" v-if="form.faqs.length > 1">
                                                        <i class="fas fa-trash-alt me-1"></i>Remove
                                                    </button>
                                                </div>
                                                <div class="mb-2">
                                                    <label :for="'question-' + index" class="form-label small">Question
                                                        *</label>
                                                    <input type="text" required class="form-control"
                                                        :id="'question-' + index" v-model="faq.question"
                                                        placeholder="Enter FAQ question">
                                                </div>
                                                <div>
                                                    <label :for="'answer-' + index" class="form-label small">Answer
                                                        *</label>
                                                    <textarea required class="form-control" :id="'answer-' + index"
                                                        v-model="faq.answer" rows="3"
                                                        placeholder="Enter FAQ answer"></textarea>
                                                </div>


                                                <button type="button" class="btn btn-success btn-sm mt-2"
                                                    @click="addFaqs">
                                                    <i class="fas fa-plus-circle me-1"></i>Add New FAQ
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Action Buttons -->
                            <div class="card shadow-sm border">
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <Button type="submit" :form="form" class="btn bg-gradient-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Duplicate Page
                                        </Button>
                                        <RouterLink to="/portal/page" class="btn btn-outline-secondary">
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