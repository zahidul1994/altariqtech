<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { toast } from 'vue3-toastify';
import { useReviewStore } from '@/stores/reviewStore';

const route = useRoute();
const router = useRouter();
const reviewStore = useReviewStore();
const orderId = route.params.id;

const state = reactive({
    order_id: orderId,
    rating: 0,
    comment: '',
    isSubmitting: false,
});

const hoverRating = ref(0);

const setRating = (star) => {
    state.rating = star;
};

const submitReview = async () => {
    if (state.rating === 0) {
        toast.warning('Please select a star rating.');
        return;
    }
    state.isSubmitting = true;
    try {
        await reviewStore.storeReview(state);
        toast.success('Review submitted successfully!');
        router.push('/portal/order');
    } catch (error) {
        console.error(error);
        toast.error('Failed to submit review.');
    } finally {
        state.isSubmitting = false;
    }
};

const ratingLabels = ['', 'Terrible', 'Poor', 'Average', 'Good', 'Excellent'];
const displayRating = ref(0);
const displayLabel = ref('');

const updateDisplay = (val) => {
    displayRating.value = val;
    displayLabel.value = ratingLabels[val] || '';
};
</script>

<template>
    <div class="review-page">
        <div class="review-card">
            <!-- Header -->
            <div class="review-header">
                <div class="review-header-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <h2 class="review-title">Rate Your Experience</h2>
                    <p class="review-subtitle">Order <span class="invoice-badge">#{{ orderId }}</span></p>
                </div>
            </div>

            <div class="review-body">
                <form @submit.prevent="submitReview">

                    <!-- Star Rating Section -->
                    <div class="star-section">
                        <label class="section-label">How would you rate this order?</label>
                        <div class="star-widget">
                            <div class="stars-row">
                                <button
                                    v-for="star in 5"
                                    :key="star"
                                    type="button"
                                    class="star-btn"
                                    :class="{
                                        'active':  star <= (hoverRating || state.rating),
                                        'hovered': star <= hoverRating,
                                    }"
                                    @mouseenter="hoverRating = star; updateDisplay(star)"
                                    @mouseleave="hoverRating = 0; updateDisplay(state.rating)"
                                    @click="setRating(star)"
                                >
                                    <i class="fas fa-star"></i>
                                </button>
                            </div>

                            <transition name="fade-slide">
                                <div class="rating-feedback" v-if="displayRating || state.rating">
                                    <span class="rating-count">
                                        {{ displayRating || state.rating }}
                                    </span>
                                    <span class="rating-label">
                                        {{ ratingLabels[displayRating || state.rating] }}
                                    </span>
                                </div>
                                <div class="rating-feedback rating-placeholder" v-else>
                                    <span class="rating-label">Click a star to rate</span>
                                </div>
                            </transition>

                            <!-- Visual star bar -->
                            <div class="star-bar-row">
                                <div v-for="star in 5" :key="star" class="star-bar-item">
                                    <div class="star-bar-fill" :style="{
                                        height: star <= (hoverRating || state.rating) ? '100%' : '30%',
                                        opacity: star <= (hoverRating || state.rating) ? 1 : 0.2,
                                    }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comment -->
                    <div class="comment-section">
                        <label class="section-label">
                            <i class="fas fa-comment-alt me-2"></i>Share your thoughts
                            <span class="optional-tag">Optional</span>
                        </label>
                        <textarea
                            class="comment-textarea"
                            v-model="state.comment"
                            rows="5"
                            placeholder="Tell us what you liked or what could be improved..."
                            maxlength="2000"
                        ></textarea>
                        <div class="char-count">{{ state.comment.length }} / 2000</div>
                    </div>

                    <!-- Actions -->
                    <div class="action-row">
                        <button type="button" class="btn-cancel" @click="router.back()">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </button>
                        <button type="submit" class="btn-submit" :disabled="state.isSubmitting || state.rating === 0">
                            <span v-if="state.isSubmitting">
                                <i class="fas fa-spinner fa-spin me-2"></i>Submitting...
                            </span>
                            <span v-else>
                                <i class="fas fa-paper-plane me-2"></i>Submit Review
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.review-page {
  display: flex;
  justify-content: center;
  padding: 2rem 1rem;
}

.review-card {
  width: 100%;
  max-width: 640px;
  background: white;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(102, 126, 234, 0.15);
}

/* Header */
.review-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 2rem 1.75rem;
  display: flex;
  align-items: center;
  gap: 1.25rem;
  color: white;
}

.review-header-icon {
  width: 60px;
  height: 60px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.75rem;
  backdrop-filter: blur(10px);
  flex-shrink: 0;
}

.review-title {
  font-size: 1.5rem;
  font-weight: 800;
  margin: 0 0 0.25rem;
  letter-spacing: -0.5px;
}

.review-subtitle {
  font-size: 0.9rem;
  opacity: 0.85;
  margin: 0;
}

.invoice-badge {
  background: rgba(255,255,255,0.25);
  border-radius: 6px;
  padding: 0.1rem 0.5rem;
  font-weight: 700;
}

/* Body */
.review-body {
  padding: 2rem;
}

.section-label {
  display: flex;
  align-items: center;
  font-weight: 700;
  color: #334155;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 1rem;
}

.optional-tag {
  margin-left: auto;
  font-size: 0.75rem;
  font-weight: 500;
  color: #94a3b8;
  text-transform: none;
  letter-spacing: 0;
}

/* Star Widget */
.star-section {
  margin-bottom: 2rem;
}

.star-widget {
  background: #f8fafc;
  border-radius: 16px;
  padding: 1.5rem;
  border: 2px solid #e2e8f0;
  transition: border-color 0.2s;
}

.star-widget:hover {
  border-color: #c4b5fd;
}

.stars-row {
  display: flex;
  justify-content: center;
  gap: 0.75rem;
  margin-bottom: 1rem;
}

.star-btn {
  background: none;
  border: none;
  padding: 0;
  cursor: pointer;
  font-size: 2.75rem;
  color: #e2e8f0;
  transition: color 0.15s ease, transform 0.15s ease;
  line-height: 1;
}

.star-btn.active {
  color: #fbbf24;
  text-shadow: 0 0 12px rgba(251, 191, 36, 0.5);
}

.star-btn.hovered {
  color: #f59e0b;
  transform: scale(1.2);
}

.star-btn:not(.active):not(.hovered):hover {
  color: #fcd34d;
  transform: scale(1.1);
}

/* Rating feedback label */
.rating-feedback {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  min-height: 38px;
}

.rating-count {
  font-size: 1.6rem;
  font-weight: 800;
  color: #667eea;
  line-height: 1;
}

.rating-label {
  font-size: 1rem;
  font-weight: 600;
  color: #475569;
}

.rating-placeholder .rating-label {
  color: #94a3b8;
  font-weight: 400;
  font-style: italic;
}

/* Star bar visualization */
.star-bar-row {
  display: flex;
  justify-content: center;
  align-items: flex-end;
  gap: 0.5rem;
  height: 36px;
  margin-top: 1rem;
}

.star-bar-item {
  width: 28px;
  height: 100%;
  display: flex;
  align-items: flex-end;
}

.star-bar-fill {
  width: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 4px 4px 0 0;
  transition: height 0.3s ease, opacity 0.3s ease;
}

/* Transitions */
.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all 0.2s ease;
}
.fade-slide-enter-from,
.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}

/* Comment */
.comment-section {
  margin-bottom: 1.75rem;
}

.comment-textarea {
  width: 100%;
  border: 2px solid #e2e8f0;
  border-radius: 12px;
  padding: 0.875rem 1rem;
  font-size: 0.9rem;
  color: #334155;
  resize: vertical;
  transition: border-color 0.2s, box-shadow 0.2s;
  font-family: inherit;
  line-height: 1.6;
}

.comment-textarea:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.comment-textarea::placeholder {
  color: #94a3b8;
}

.char-count {
  text-align: right;
  font-size: 0.78rem;
  color: #94a3b8;
  margin-top: 0.35rem;
}

/* Actions */
.action-row {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
}

.btn-cancel {
  padding: 0.8rem 1.5rem;
  border-radius: 12px;
  border: 2px solid #e2e8f0;
  background: white;
  color: #64748b;
  font-weight: 600;
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-cancel:hover {
  border-color: #cbd5e0;
  background: #f8fafc;
}

.btn-submit {
  padding: 0.8rem 2rem;
  border-radius: 12px;
  border: none;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.35);
}

.btn-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.45);
}

.btn-submit:disabled {
  opacity: 0.55;
  cursor: not-allowed;
  transform: none;
}
</style>
