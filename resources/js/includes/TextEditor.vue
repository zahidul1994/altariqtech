<template>
  <div>
    <textarea :name="name" :id="id" rows="10" cols="80">{{ modelValue }}</textarea>
  </div>
</template>

<script>
export default {
  props: {
    modelValue: {
      type: String,
      default: ''
    },
    id: {
      type: String,
      default: 'editor'
    },
    name: {
      type: String,
      default: 'description'
    }
  },
  emits: ['update:modelValue'],
  mounted() {
    // Wait for DOM to be fully ready
    this.$nextTick(() => {
      this.loadCKEditor();
    });
  },
  methods: {
    loadCKEditor() {
      // Load CKEditor from CDN if not already loaded
      if (typeof CKEDITOR === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/ckeditor.js';
        script.async = false;
        document.head.appendChild(script);

        script.onload = () => {
          setTimeout(() => {
            this.initCKEditor();
          }, 100);
        };

        script.onerror = () => {
          console.error('Failed to load CKEditor from CDN');
        };
      } else {
        this.initCKEditor();
      }
    },

    initCKEditor() {
      // Verify CKEDITOR is available
      if (typeof CKEDITOR === 'undefined') {
        console.error('CKEditor is not available');
        return;
      }

      
     
      var route_prefix = "/filemanager";
      
      // Get CSRF token from meta tag if available
      var tokenMeta = document.head.querySelector('meta[name="csrf-token"]');
      var csrf_token = tokenMeta ? tokenMeta.content : '';

      // Define config
      const editorConfig = {
        height: 300,
         filebrowserImageBrowseUrl: route_prefix + '?type=Images',
          filebrowserImageUploadUrl: route_prefix + '/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: route_prefix + '?type=Files',
          filebrowserUploadUrl: route_prefix + '/upload?type=Files&_token={{csrf_token()}}',
            extraAllowedContent: 'a[rel]',
             extraPlugins: 'embed,autoembed,uicolor,colorbutton,colordialog,font,format,justify,image2,uploadimage',
            autoEmbed_widget:'customEmbed',
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
            ImageResize:true,
            allowedContent:true,
        toolbar: [
          { name: 'document', items: [ 'Source', '-', 'Save', 'NewPage', 'Preview', 'Print' ] },
          { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
          { name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll' ] },
          '/',
          { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
          { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
          { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
          { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'SpecialChar' ] },
          '/',
          { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
          { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
          { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
        ]
      };

      // Get the textarea element
      const element = document.getElementById(this.id);
      
      if (element) {
        try {
          // Destroy existing instance if exists
          if (CKEDITOR.instances[this.id]) {
            CKEDITOR.instances[this.id].destroy(true);
          }
          
          // Set the initial value
          element.value = this.modelValue || '';
          
          // Create new instance
          const editor = CKEDITOR.replace(element, editorConfig);
          
          // Listen for changes and emit to parent
          editor.on('change', () => {
            const data = editor.getData();
            this.$emit('update:modelValue', data);
          });

          // Also listen for blur event
          editor.on('blur', () => {
            const data = editor.getData();
            this.$emit('update:modelValue', data);
          });

        } catch (error) {
          console.error('Error initializing CKEditor:', error);
        }
      } else {
        console.warn('Element not found with id:', this.id);
      }

      
    }
  },
  
  watch: {
    modelValue(newValue) {
      // Update editor content when prop changes
      if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[this.id]) {
        const currentData = CKEDITOR.instances[this.id].getData();
        if (currentData !== newValue) {
          CKEDITOR.instances[this.id].setData(newValue || '');
        }
      }
    }
  },
  
  beforeUnmount() {
    // Clean up CKEditor instance when component is destroyed
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[this.id]) {
      try {
        CKEDITOR.instances[this.id].destroy(true);
      } catch (error) {
        console.error('Error destroying CKEditor instance:', error);
      }
    }
  }
}
</script>