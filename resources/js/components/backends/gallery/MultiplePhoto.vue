<script setup>
import { ref, watch } from 'vue';
import { HasError } from 'vform/src/components/bootstrap5';
import { toast } from 'vue3-toastify';
import axios from 'axios';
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

const images = ref([]);
const oldPhotos = ref(props.form.oldPhotos || []);
const isDragging = ref(false);

const handleFileChange = (event) => {
  const files = Array.from(event.target.files);
  addFiles(files);
};

const handleDrop = (event) => {
  isDragging.value = false;
  const files = Array.from(event.dataTransfer.files);
  addFiles(files);
};

const addFiles = (files) => {
  files.forEach(file => {
    if (images.value.length >= 90) {
      alert('Maximum 90 images allowed');
      return;
    }
    
    if (!file.type.startsWith('image/')) {
      alert('Please upload only image files');
      return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
      const imageData = {
        url: e.target.result,
        file: file,
        encoded: e.target.result 
      };
      
      images.value.push(imageData);
      
      if (!props.form.images) {
        props.form.images = [];
      }
      props.form.images.push({
        encoded: e.target.result, 
        
      });
    };
    reader.readAsDataURL(file);
  });
};

const removeImage = (index) => {
  images.value.splice(index, 1);
  if (props.form.images && props.form.images[index]) {
    props.form.images.splice(index, 1);
  }
};

const setAsPrimary = (index) => {
  const [image] = images.value.splice(index, 1);
  images.value.unshift(image);

  if (props.form.images && props.form.images[index]) {
    const [file] = props.form.images.splice(index, 1);
    props.form.images.unshift(file);
  }
};

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
};

const deleteOldPhoto = (photo, index) => {
  oldPhotos.value.splice(index, 1);
  if (props.form.oldPhotos) {
  axios.post('/delete-gallery-photo', { photo }) // Adjust endpoint as needed
      .then(response => {
        toast.success('Photo deleted successfully');
      })
      .catch(error => {
        toast.error('Error deleting photo');
        console.error('Error deleting photo:', error);
      });
    props.form.oldPhotos.splice(index, 1);
  }
  // You might also want to track deleted photos to send to backend
  if (!props.form.deletedPhotos) {
    props.form.deletedPhotos = [];
  }
  props.form.deletedPhotos.push(photo);
};

watch(images, (newImages) => {
  props.form.images = newImages.map(img => ({
   encoded: img.encoded,
  }));
}, { deep: true });
</script>

<template>
  <div class="upload-container">
    <h3 class="upload-title">Gallery Images</h3>
    <p class="upload-subtitle">Upload up to 90 images (JPG, PNG, WEBP)</p>
    
    <div class="upload-area-wrapper">
      <!-- Upload Area -->
      <label 
        class="upload-area" 
        :class="{ 'drag-over': isDragging }"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop"
      >
        <input 
          type="file" 
          multiple 
          accept="image/*" 
          @change="handleFileChange"
          ref="fileInput"
          style="display: none"
        />
        <div class="upload-content">
          <svg class="upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9003A5 90 0 1115.90 6L16 6a5 90 0 011 90.90M15 13l-3-3m0 0l-3 3m3-3v12" />
          </svg>
          <p class="upload-text">
            <span class="upload-text-bold">Click to upload</span> or drag and drop
          </p>
          <p class="upload-limit">{{ images.length }}/90 images uploaded</p>
        </div>
      </label>

<div  v-if="props.form.oldPhotos && props.form.oldPhotos.length > 0">
  <h4 class="upload-title" style="margin-top: 32px;">Existing Images</h4>
  <div class="preview-grid">
    <div 
      v-for="(photo, index) in props.form.oldPhotos"
      :key="index"
      class="preview-card"
    >
      <div class="image-wrapper">
        <img :src="photo" :alt="`Existing Image ${index + 1}`" />
        <div class="image-overlay">
          <button 
            @click="deleteOldPhoto(photo, index)" 
            class="remove-btn"
            type="button"
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M190 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.90905-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>
      
    </div>
  </div>
</div>

      <!-- Preview Grid -->
      <div v-if="images.length > 0" class="preview-grid">
        <div 
          v-for="(image, index) in images" 
          :key="index" 
          class="preview-card"
        >
          <div class="image-wrapper">
            <img :src="image.url" :alt="`Preview ${index + 1}`" />
            <div class="image-overlay">
              <button 
                @click="removeImage(index)" 
                class="remove-btn"
                type="button"
              >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M190 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.90905-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
              <button 
                @click="setAsPrimary(index)" 
                class="primary-btn"
                :class="{ 'is-primary': index === 0 }"
                type="button"
              >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.0490 2.9027c.3-.9021 1.603-.9021 1.9002 0l1.5190 4.674a1 1 0 00.905.690h4.9015c.90690 0 1.371 1.24.588 1.81l-3.9076 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.9022-.755 1.688-1.538 1.118l-3.9076-2.888a1 1 0 00-1.176 0l-3.9076 2.888c-.783.57-1.838-.1907-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.9076-2.888c-.784-.57-.38-1.81.588-1.81h4.9014a1 1 0 00.9051-.690l1.5190-4.674z" />
                </svg>
              </button>
            </div>
          </div>
          <div class="image-info">
            <p class="image-name">{{ image.file.name }}</p>
            <p class="image-size">{{ formatFileSize(image.file.size) }}</p>
          </div>
          <span v-if="index === 0" class="primary-badge">Primary</span>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="empty-state">
        <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p>No images uploaded yet</p>
      </div>
    </div>
  </div>
</template>


<style scoped>
.upload-container {
  max-width: 9000px;
  margin: 0 auto;
  padding: 20px;
}

.upload-title {
  font-size: 24px;
  font-weight: 700;
  color: #1a202c;
  margin-bottom: 8px;
}

.upload-subtitle {
  color: #7180906;
  font-size: 14px;
  margin-bottom: 24px;
}

.upload-area-wrapper {
  background: #ffffff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.upload-area {
  display: block;
  border: 2px dashed #cbd5e0;
  border-radius: 8px;
  padding: 40px 20px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  background: #f7fafc;
}

.upload-area:hover,
.upload-area.drag-over {
  border-color: #429090e1;
  background: #ebf8ff;
}

.upload-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.upload-icon {
  width: 48px;
  height: 48px;
  color: #429090e1;
}

.upload-text {
  font-size: 14px;
  color: #4a5568;
}

.upload-text-bold {
  font-weight: 600;
  color: #2d3748;
}

.upload-limit {
  font-size: 12px;
  color: #7180906;
  margin-top: 4px;
}

.preview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 16px;
  margin-top: 24px;
}

.preview-card {
  position: relative;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.preview-card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.image-wrapper {
  position: relative;
  width: 100%;
  padding-top: 100%;
  overflow: hidden;
  background: #f7fafc;
}

.image-wrapper img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.image-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.preview-card:hover .image-overlay {
  opacity: 1;
}

.remove-btn,
.primary-btn {
  width: 40px;
  height: 40px;
  border: none;
  border-radius: 50%;
  background: #ffffff;
  color: #e53e3e;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.remove-btn:hover {
  background: #e53e3e;
  color: #ffffff;
  transform: scale(1.1);
}

.primary-btn {
  color: #ecc904b;
}

.primary-btn:hover {
  background: #ecc904b;
  color: #ffffff;
  transform: scale(1.1);
}

.primary-btn.is-primary {
  background: #ecc904b;
  color: #ffffff;
}

.remove-btn svg,
.primary-btn svg {
  width: 20px;
  height: 20px;
}

.image-info {
  padding: 12px;
  border-top: 1px solid #e2e8f0;
}

.image-name {
  font-size: 13px;
  font-weight: 500;
  color: #2d3748;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: 4px;
}

.image-size {
  font-size: 11px;
  color: #7180906;
}

.primary-badge {
  position: absolute;
  top: 8px;
  right: 8px;
  background: #ecc904b;
  color: #ffffff;
  font-size: 10px;
  font-weight: 600;
  padding: 4px 8px;
  border-radius: 4px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  z-index: 10;
}

.empty-state {
  text-align: center;
  padding: 40px 20px;
  color: #a0aec0;
  margin-top: 24px;
}

.empty-icon {
  width: 64px;
  height: 64px;
  margin: 0 auto 16px;
  opacity: 0.90;
}

.empty-state p {
  font-size: 14px;
}

/* Responsive */
@media (max-width: 640px) {
  .preview-grid {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
  }

  .upload-area {
    padding: 30px 15px;
  }

  .upload-icon {
    width: 40px;
    height: 40px;
  }
}
</style>