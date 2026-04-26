<script setup>
import { reactive, watch, onMounted } from 'vue'
import Form from 'vform'
import moment from 'moment'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import NoPermission from '@/pages/NoPermission.vue';
import CommonSeo from '@/pages/CommonSeo.vue';
import { useGalleryStore } from '@/stores/galleryStore'
import { useLanguageStore } from '@/stores/languageStore'
const router = useRouter();
const route = useRoute();
const galleryStore = useGalleryStore();
const languageStore = useLanguageStore();
languageStore.getAllLanguage().then(() => {
    languageStore.languages
   
});
const form = reactive(new Form({
    title: '',
    slug: '',
    images: [],
    introduction: '',
    description: '',
    publish_date: '',
    language: '',
    photo: '',
    photo_url: '',
    meta_title: '',
    meta_description: '',
    keyword: [],
    canonical_tag: '',
    json_schema: '',
    status: '',
   
}));
galleryStore.editGallery(route.params.id).then(() => {
    form.fill(galleryStore.gallery);

    if (galleryStore.gallery.keyword) {
        form.keyword = galleryStore.gallery.keyword.split(',');
    }

    form.images = normalizeImages(galleryStore.gallery.images);
});

const addImageUrls = () => {
    // same as form.photo: string
    form.images.push('');
};

const removeImage = (index) => {
    form.images.splice(index, 1);
};

const changeMultiplePhoto = (event, index) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        // same as form.photo => base64 string
        form.images[index] = e.target.result;
    };
    reader.readAsDataURL(file);
};

const changePhoto = (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        form.photo = e.target.result;
    };
    reader.readAsDataURL(file);
};

const updateImage = () => {
    const value = form.photo || form.photo_url || '';
    if (!value) return '';

    // already absolute URL or base64
    if (
        value.startsWith('http://') ||
        value.startsWith('https://') ||
        value.startsWith('data:image') ||
        value.startsWith('/')
    ) {
        return value;
    }

    // fallback for stored relative file path
    return `/uploads/${value}`;
};

const UpdateGallery = async () => {
    try {

        await form.patch(`gallery/${route.params.id}`).then((response) => {
            if (response.data.success == true) {
                toast.success('Gallery Updated Successfully');
                router.push({ path: '/portal/gallery' });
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

const normalizeImages = (raw) => {
    if (!raw) return [];

    // already array
    if (Array.isArray(raw)) {
        return raw
            .map((img) => {
                if (typeof img === 'string') return img;
                if (img && typeof img === 'object') return img.url || img.path || '';
                return '';
            })
            .filter(Boolean);
    }

    // string (json / single url / comma-separated)
    if (typeof raw === 'string') {
        const val = raw.trim();
        if (!val) return [];

        // try json first
        try {
            const parsed = JSON.parse(val);
            return normalizeImages(parsed);
        } catch (_) {
           
            if (val.startsWith('http://') || val.startsWith('https://') || val.startsWith('/')) {
                return [val];
            }

            // fallback comma-separated
            return val.split(',').map(v => v.trim()).filter(Boolean);
        }
    }

    // object fallback
    if (typeof raw === 'object') {
        const one = raw.url || raw.path || '';
        return one ? [one] : [];
    }

    return [];
};

</script>

<template>
    <div class="row" v-if="can('gallery-create')">
        <div class="col-lg-12 col-12 mx-auto">
            <div class="card card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Update Gallery</h5>
                    <RouterLink to="/portal/gallery" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </RouterLink>
                </div>

                <AlertError :form="form" />
                <hr class="horizontal dark my-3">

                <form method="POST" @submit.prevent="UpdateGallery" @keydown="form.onKeydown($event)">
                    <div class="row">
                        <!-- Left Column - Main Details -->
                        <div class="col-lg-8">
                            <!-- Holiday Details -->
                            <div class="card shadow-sm border mb-4">
                                <div class="card-header bg-gradient-primary">
                                    <h6 class="mb-0 text-white">Gallery </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="title" class="form-label">Gallery Title <span
                                                    class="text-danger">*</span></label>
                                            <input v-model="form.title" @keyup="makeSlug(form.title)" type="text"
                                                class="form-control" id="title" placeholder="Enter gallery name">
                                            <HasError :form="form" field="title" />
                                        </div>
                                   <div class="col-md-3 mb-3">
                                       
                                             <label for="language" class="form-label">Language * </label>
                                                    <v-select v-model="form.language"  
                                                :options="languageStore.languages" label="language"
                                                :reduce="language => language.shortname" required
                                                id="language"
                                                :class="{ 'is-invalid': form.errors.has('language') }" />
                                                    
                                                    <HasError :form="form" field="language" />
                                               
                                    </div>
                                        <div class="col-md-9 mb-3">
                                            <label for="slug" class="form-label">Slug</label>
                                            <input v-model="form.slug" type="text" class="form-control" id="slug"
                                                placeholder="gallery-slug">
                                            <HasError :form="form" field="slug" />
                                        </div>
                                        
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="introduction" class="form-label">Introduction</label>
                                            <textarea v-model="form.introduction" class="form-control" id="introduction"
                                                rows="3"
                                                placeholder="Brief introduction about the gallery"></textarea>
                                            <HasError :form="form" field="introduction" />
                                        </div>

                                        <!-- Multiple Image Upload -->
                                        <div class="col-md-12 mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label mb-0">Gallery Images</label>
                                                <button type="button" class="btn btn-sm btn-outline-primary" @click="addImageUrls">
                                                    <i class="fas fa-plus me-1"></i> Add Image
                                                </button>
                                            </div>
                                            <HasError :form="form" field="images" />

                                            <div v-for="(image, index) in form.images" :key="index" class="border rounded p-3 mb-2">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-semibold text-muted small">Image {{ index + 1 }}</span>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" @click="removeImage(index)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mb-2">
                                                        <label class="form-label small">Upload File</label>
                                                        <input type="file" class="form-control form-control-sm"
                                                            @change="changeMultiplePhoto($event, index)" accept="image/*">
                                                    </div>
                                                    
                                                </div>
                                                <div v-if="image" class="mt-2 text-center">
                                                    <img :src="image" alt="Preview"
                                                        class="img-fluid rounded border"
                                                        style="max-height: 150px; object-fit: cover;">
                                                </div>
                                            </div>

                                            <div v-if="form.images.length === 0" class="text-center py-3 border rounded text-muted">
                                                <i class="fas fa-images fa-2x mb-2"></i>
                                                <p class="mb-0 small">No images added. Click "Add Image" to start.</p>
                                            </div>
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
                                    <h6 class="mb-0 text-white">Gallery Photo</h6>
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
                                            <i class="fas fa-save me-2"></i> Update Gallery
                                        </Button>
                                        <RouterLink to="/portal/gallery" class="btn btn-outline-secondary">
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