<script setup>
import { reactive } from 'vue'
import Form from 'vform'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import { useServiceStore } from '@/stores/serviceStore'
import NoPermission from '@/pages/NoPermission.vue';
import CommonSeo from '@/pages/CommonSeo.vue';
import { useLanguageStore } from '@/stores/languageStore'

const languageStore = useLanguageStore();

const router = useRouter();
const route = useRoute();

languageStore.getAllLanguage().then(() => {
    languageStore.languages
});

const serviceStore = useServiceStore();
const form = reactive(new Form({
     service_name: '',
     minimum_price: '',
     icon_name: '',
    slug: '',
    language: 'en',
    introduction: '',
    description: '',
    photo: '',
    photo_url: '',
    meta_title: '',
    meta_description: '',
    keyword: [],
    canonical_tag: '',
    json_schema: '',
    status: 1,
    card_information: [
        {
            title: '',
            description: ''
        }
    ],
    faqs: [
        {
            question: '',
            answer: ''
        }
    ],
}));

serviceStore.editService(route.params.id).then(() => {
    form.fill(serviceStore.singleService);
    if(serviceStore.singleService.keyword){
        form.keyword = serviceStore.singleService.keyword.split(',');
    }

      if (serviceStore.singleService.faqs) {
           try {
               const parsedFaqs = JSON.parse(serviceStore.singleService.faqs);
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

      if (serviceStore.singleService.card_information) {
           try {
               const parsedCardInfo = typeof serviceStore.singleService.card_information === 'string' ? JSON.parse(serviceStore.singleService.card_information) : serviceStore.singleService.card_information;
               if (Array.isArray(parsedCardInfo) && parsedCardInfo.length > 0) {
                   form.card_information = parsedCardInfo.map(element => ({
                       title: element.title || '',
                       description: element.description || ''
                   }));
               } else {
                   form.card_information = [{ title: '', description: '' }];
               }
           } catch (error) {
               console.error('Error parsing card_information:', error);
               form.card_information = [{ title: '', description: '' }];
           }
       } else {
           form.card_information = [{ title: '', description: '' }];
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

const updateService = async () => {
    try {

        await form.put(`service/${route.params.id}`).then((response) => {
            if (response.data.success == true) {
                toast.success('Service Update Successfully');
                router.push({ path: '/portal/service' });
            } else {
                toast.error("Something Was Wrong");
            }
        });

    } catch (error) {
        toast.error('Submit failed');
    }
};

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

const addCardInformation = () => {
    if (!form.card_information) {
        form.card_information = [];
    }

    if (!Array.isArray(form.card_information)) {
        form.card_information = [];
    }

    form.card_information.push({ title: '', description: '' });
};

const removeCardInformation = (index) => {
    if (!form.card_information || !Array.isArray(form.card_information)) {
        return;
    }

    if (form.card_information.length <= 1) {
        toast.warning('At least one card information is required');
        return;
    }

    form.card_information.splice(index, 1);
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
     <div class="row" v-if="can('service-edit')">
        <div class="col-lg-12 col-12 mx-auto">
            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Update Service</h5>
                    <RouterLink to="/portal/service" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </RouterLink>
                </div>

                <AlertError :form="form" />
                <hr class="horizontal dark my-3">

                <form method="POST" @submit.prevent="updateService" @keydown="form.onKeydown($event)">
                     <div class="row">
                        <div class="col-lg-8">
                           <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-primary">
                                    <h6 class="mb-0 text-white">Service  </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="language" class="form-label">Language * </label>
                                            <v-select v-model="form.language"  
                                                :options="languageStore.languages" label="language"
                                                :reduce="language => language.shortname" required
                                                id="language"
                                                :class="{ 'is-invalid': form.errors.has('language') }" />
                                            <HasError :form="form" field="language" />
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label for="service_name" class="form-label">Service Name <span
                                                    class="text-danger">*</span></label>
                                            <input v-model="form.service_name" type="text" @keyup="makeSlug(form.service_name)"
                                                class="form-control" id="service_name" placeholder="Enter Service Name" required>
                                            <HasError :form="form" field="service_name" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="slug" class="form-label">Slug</label>
                                            <input v-model="form.slug" type="text" class="form-control" id="slug"
                                                placeholder="holiday-slug">
                                            <HasError :form="form" field="slug" />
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
                        <div class="col-lg-4">
                           <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-success">
                                    <h6 class="mb-0 text-white">Other Information</h6>
                                </div>
                                <div class="card-body">
                                   <div class="mb-3">
                                        <label for="minimum_price" class="form-label">Minimum Price <span
                                                    class="text-danger">*</span></label>
                                        <input v-model="form.minimum_price" type="number" class="form-control" id="minimum_price"
                                            placeholder="Enter Minimum Price">
                                        <HasError :form="form" field="minimum_price" />
                                    </div>
                                   <div class="mb-3">
                                         <label for="icon_name" class="form-control-label"> Icon Name <a href="https://fontawesome.com/v6/icons/" target="_blank"><i class="fas fa-link" aria-hidden="true"></i></a> <span
                                                    class="text-danger">*</span></label>
                                        <input v-model="form.icon_name" type="text" class="form-control" id="icon_name"
                                            placeholder="Enter Icon Name (e.g., fas fa-star)">      
                                        <HasError :form="form" field="icon_name" />
                                    </div>
                                   <div class="mb-3">
                                        <label for="status" class="form-label">Status <span
                                                    class="text-danger">*</span></label>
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
                                    <h6 class="mb-0 text-white">Service Photo</h6>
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

                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label for="card_information" class="form-label">Card Information</label>
                                    <div class="faq-container">
                                        <div class="faq-list">
                                            <div v-for="(card, index) in form.card_information" :key="index"
                                                class="faq-item mb-3 p-3 border rounded bg-light">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <strong class="text-primary">Card #{{ index + 1 }}</strong>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        @click="removeCardInformation(index)" v-if="form.card_information.length > 1">
                                                        <i class="fas fa-trash-alt me-1"></i>Remove
                                                    </button>
                                                </div>
                                                <div class="mb-2">
                                                    <label :for="'card-title-' + index" class="form-label small">Title *</label>
                                                    <input type="text" required class="form-control"
                                                        :id="'card-title-' + index" v-model="card.title"
                                                        placeholder="Enter card title">
                                                </div>
                                                <div>
                                                    <label :for="'card-description-' + index" class="form-label small">Description *</label>
                                                    <textarea required class="form-control" :id="'card-description-' + index"
                                                        v-model="card.description" rows="3"
                                                        placeholder="Enter card description"></textarea>
                                                </div>

                                                <button type="button" class="btn btn-success btn-sm mt-2"
                                                    @click="addCardInformation">
                                                    <i class="fas fa-plus-circle me-1"></i>Add New Card
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="card shadow-sm border">
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <Button type="submit" :form="form" class="btn bg-gradient-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Update Service
                                        </Button>
                                        <RouterLink to="/portal/service" class="btn btn-outline-secondary">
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