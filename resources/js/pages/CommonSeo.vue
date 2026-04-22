<script setup>
import { watch, computed, ref } from 'vue';
import TextEditor from '@/includes/TextEditor.vue';
import { HasError } from 'vform/src/components/bootstrap5';

const props = defineProps({
    form: {
        type: Object,
        required: true,
      
    },
    HasError: {
        type: Object,
        required: true, 
    }
});

const showPreviewModal = ref(false);

const openPreviewModal = () => {
    showPreviewModal.value = true;
};

const closePreviewModal = () => {
    showPreviewModal.value = false;
};

// Watch meta description length
watch(() => props.form.meta_description, (newVal) => {
    if (newVal && newVal.length > 190) {
        props.form.meta_description = newVal.slice(0, 190);
    }
});

// Computed property for character count
const metaDescriptionCount = computed(() => {
    return props.form.meta_description ? props.form.meta_description.length : 0;
});

// Computed property for character limit warning
const isNearLimit = computed(() => {
    return metaDescriptionCount.value > 240;
});
</script>

<template>
    <div class="row">
        <!-- Meta Title -->
        <div class="col-md-12 mb-3">
            <label for="meta_title" class="form-label">
                Meta Title
                <span class="text-danger">*</span>
            </label>
            <input v-model="form.meta_title" type="text" class="form-control" id="meta_title"
                placeholder="Enter meta title for SEO" maxlength="190">
            <HasError :form="form" field="meta_title" />
            <small class="form-text text-muted">
                Recommended: 50-190 characters
            </small>
        </div>

        
        <!-- Meta Description -->
        <div class="col-md-12 mb-3">
            <label for="meta_description" class="form-label">
                Meta Description
                <span class="text-danger">*</span>
            </label>
            <textarea v-model="form.meta_description" class="form-control" id="meta_description" rows="3"
                maxlength="240" placeholder="Enter a compelling meta description for search engines"></textarea>
            <HasError :form="form" field="meta_description" />
            <div class="d-flex justify-content-between align-items-center mt-1">
                <small class="form-text text-muted">
                    Recommended: 150-240 characters
                </small>
                <small :class="[
                    'form-text',
                    isNearLimit ? 'text-warning' : 'text-muted',
                    metaDescriptionCount === 240 ? 'text-danger fw-bold' : ''
                ]">
                    {{ metaDescriptionCount }}/240 characters
                </small>
            </div>
        </div>

        <!-- Keywords -->
        <div class="col-md-12 mb-3">
            <label for="keyword" class="form-label">
                Keywords
            </label>
            <v-select v-model="form.keyword" multiple taggable placeholder="Add keywords" :options="[]" required
                id="keyword" :class="{ 'is-invalid': form.errors.has('keyword') }" />

            <HasError :form="form" field="keyword" />
            <small class="form-text text-muted">
                Separate keywords with commas
            </small>
        </div>

        <!-- Canonical Tag -->
        <div class="col-md-12 mb-3">
            <label for="canonical_tag" class="form-label">
                Canonical Tag
                <i class="fas fa-info-circle text-muted ms-1" title="The canonical URL for this page"
                    style="cursor: help;"></i>
            </label>
            <input v-model="form.canonical_tag" type="url" class="form-control" id="canonical_tag"
                placeholder="https://example.com/page-url">
            <HasError :form="form" field="canonical_tag" />
            <small class="form-text text-muted">
                Specify the preferred URL for this content
            </small>
        </div>

        <!-- JSON Schema -->
        <div class="col-md-12 mb-3">
            <label for="json_schema" class="form-label">
                JSON-LD Schema
                <i class="fas fa-info-circle text-muted ms-1" title="Structured data for search engines"
                    style="cursor: help;"></i>
            </label>
            <textarea v-model="form.json_schema" class="form-control font-monospace" id="json_schema" rows="4"
                placeholder='{"@context": "https://schema.org", "@type": "Organization", ...}'
                style="font-size: 0.85rem;"></textarea>
            <HasError :form="form" field="json_schema" />
            <small class="form-text text-muted">
                Add structured data in JSON-LD format for rich snippets
            </small>
        </div>

        <!-- Description/Content -->
        <div class="col-md-12 mb-3">
            <label for="description" class="form-label">
                Description/Content
                <span class="text-danger">*</span>
                <button type="button" class="btn btn-sm btn-info ms-2" @click="openPreviewModal">
                    <i class="fas fa-eye"></i> Preview Content
                </button>
            </label>
            <TextEditor id="description" v-model="form.description" placeholder="Enter detailed content here..." />
            <HasError :form="form" field="description" />
        </div>

        <!-- SEO Preview -->
        <div class="col-md-12 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">
                        <i class="fas fa-search me-2"></i>
                        Search Engine Preview
                    </h6>
                    <div class="seo-preview">
                        <div class="preview-title text-primary mb-1" style="font-size: 18px;">
                            {{ form.meta_title || 'Your page title will appear here' }}
                        </div>
                        <div class="preview-url text-success mb-1" style="font-size: 14px;">
                            {{ form.canonical_tag || 'https://yoursite.com/page-url' }}
                        </div>
                        <div class="preview-description text-muted" style="font-size: 13px;">
                            {{ form.meta_description || 'Your meta description will appear here. Make it compelling to increase click-through rates.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Preview Modal -->
    <div v-if="showPreviewModal" class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);" @click.self="closePreviewModal">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-eye me-2"></i>
                        Content Preview
                    </h5>
                    <button type="button" class="btn-close btn-close-white" @click="closePreviewModal"></button>
                </div>
                <div class="modal-body">
                    <div class="preview-container">
                        
                        <div class="content-preview" v-html="form.description || '<p class=\'text-muted\'>No content available for preview</p>'"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="closePreviewModal">
                        <i class="fas fa-times me-2"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.seo-preview {
    font-family: Arial, sans-serif;
    line-height: 1.4;
}

.preview-title {
    cursor: default;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}

.preview-url {
    font-size: 14px;
    cursor: default;
}

.preview-description {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.font-monospace {
    font-family: 'Courier New', Courier, monospace;
}

.modal.show {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.modal-content {
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.preview-container {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 8px;
}

.content-preview {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    min-height: 200px;
}

.content-preview :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 4px;
}

.content-preview :deep(h1),
.content-preview :deep(h2),
.content-preview :deep(h3),
.content-preview :deep(h4),
.content-preview :deep(h5),
.content-preview :deep(h6) {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    color: #333;
}

.content-preview :deep(p) {
    margin-bottom: 1rem;
    line-height: 1.6;
    color: #555;
}

.content-preview :deep(ul),
.content-preview :deep(ol) {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.content-preview :deep(a) {
    color: #0d6efd;
    text-decoration: underline;
}

.content-preview :deep(blockquote) {
    border-left: 4px solid #0d6efd;
    padding-left: 1rem;
    margin: 1rem 0;
    font-style: italic;
    color: #666;
}

.content-preview :deep(code) {
    background: #f4f4f4;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
}

.content-preview :deep(pre) {
    background: #f4f4f4;
    padding: 1rem;
    border-radius: 4px;
    overflow-x: auto;
}

.content-preview :deep(table) {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
}

.content-preview :deep(table th),
.content-preview :deep(table td) {
    border: 1px solid #dee2e6;
    padding: 0.75rem;
}

.content-preview :deep(table th) {
    background: #f8f9fa;
    font-weight: 600;
}
</style>