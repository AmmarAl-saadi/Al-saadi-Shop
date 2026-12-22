<template>
  <teleport to="body">
    <div class="quotation-wizard-overlay" @click.self="closeWizard">
      <div class="quotation-wizard-sidebar">
        
        <!-- Step 1: Quotation List Review -->
        <div v-if="step === 1" class="wizard-step-container">
          <!-- Header -->
          <div class="wizard-header">
            <div class="header-title-box">
              <svg class="header-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
              <div>
                <h2>Your Quotation List</h2>
                <p>Review and customize items for your custom PDF quotation</p>
              </div>
            </div>
            <button class="close-btn" @click="closeWizard">✕</button>
          </div>

          <!-- Add new products search bar -->
          <div class="sidebar-search-container" v-outside-click="closeSearchDropdown">
            <div class="search-input-wrapper">
              <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              <input 
                type="text" 
                v-model="searchText" 
                placeholder="Add new products..." 
                @input="onSearchInput"
                @focus="showDropdown = true"
              />
              <button v-if="searchText" class="clear-search" @click="clearSearch">✕</button>
            </div>

            <!-- Search Results Dropdown Overlay inside Sidebar -->
            <transition name="fade">
              <div v-if="showDropdown && (loadingSearch || searchResults.length > 0 || searchText)" class="search-results-dropdown scrollbar-thin">
                <div v-if="loadingSearch" class="dropdown-loader">
                  <spinner :radius="20" />
                  <span>Searching...</span>
                </div>
                <div v-else-if="searchResults.length === 0 && searchText" class="dropdown-no-results">
                  No products found for "{{ searchText }}"
                </div>
                <div v-else class="dropdown-results-list">
                  <div 
                    v-for="product in searchResults" 
                    :key="product.id" 
                    class="dropdown-result-row"
                    @click="addProductFromSearch(product)"
                  >
                    <div class="result-img-box">
                      <img :src="getImageURL(product.image)" :alt="product.title" @error="handleImgError" />
                    </div>
                    <div class="result-info">
                      <h5>{{ product.title }}</h5>
                      <span class="result-price">{{ currencyIcon }}{{ formatPrice(currentPricing(product)) }}</span>
                    </div>
                    <button class="result-add-btn">
                      <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    </button>
                  </div>
                </div>
              </div>
            </transition>
          </div>

          <!-- Product Selection List -->
          <div class="products-list-wrapper scrollbar-thin">
            
            <div v-if="selectedItems.length === 0" class="no-products-found flex flex-col items-center justify-center h-full min-h-[300px]">
              <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <h3>Your quotation list is empty</h3>
              <p class="max-w-xs mx-auto text-slate-400">Add products from the shop or search above to generate a professional PDF price quotation.</p>
              <button class="add-item-btn mt-6" style="margin-top: 24px; padding: 10px 24px; border-radius: 12px; font-weight: 700;" @click="closeWizard">Start Shopping</button>
            </div>

            <div v-else class="product-rows-container">
              <div 
                v-for="item in selectedItems" 
                :key="item.product_id" 
                class="product-row-item item-selected"
              >
                <!-- Image -->
                <div class="product-img-box">
                  <img :src="getImageURL(item.image)" :alt="item.product_title" @error="handleImgError" />
                </div>

                <!-- Info -->
                <div class="product-info-box">
                  <h4>{{ item.product_title }}</h4>
                  <span class="product-row-price">{{ currencyIcon }}{{ formatPrice(item.product_price) }}</span>
                </div>

                <!-- Action / Quantity Controls -->
                <div class="product-actions-box">
                  <div class="qty-selector">
                    <button class="qty-btn" @click="decreaseQty(item.product_id)">−</button>
                    <span class="qty-num">{{ item.quantity }}</span>
                    <button class="qty-btn" @click="increaseQty(item.product_id)">+</button>
                  </div>
                  <button 
                    class="remove-item-btn"
                    @click="removeSelectedItem(item.product_id)"
                    title="Remove from quote"
                  >
                    ✕
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Summary Bar -->
          <div class="wizard-footer">
            <div class="subtotal-summary">
              <div class="summary-details">
                <span class="selected-count">{{ selectedItems.length }} item(s) selected</span>
                <span class="subtotal-label">Subtotal</span>
              </div>
              <div class="subtotal-price">
                {{ currencyIcon }}{{ formatPrice(subtotal) }}
              </div>
            </div>
            <button 
              class="generate-quote-btn" 
              :disabled="selectedItems.length === 0"
              @click="step = 2"
            >
              <span>Generate Quote</span>
              <svg class="btn-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
          </div>
        </div>

        <!-- Step 2: Customer Consolidated Data View -->
        <div v-else-if="step === 2" class="wizard-step-container">
          <!-- Header -->
          <div class="wizard-header">
            <div class="header-title-box">
              <button class="back-step-btn" @click="step = 1">
                <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
              </button>
              <div>
                <h2>Customer Information</h2>
                <p>Consolidating {{ selectedItems.length }} item(s) for quote generation</p>
              </div>
            </div>
            <button class="close-btn" @click="closeWizard">✕</button>
          </div>

          <!-- Quotation Preview Card -->
          <div class="wizard-preview-card">
            <h3 class="preview-title">Consolidated Quote Preview</h3>
            <div class="preview-items-list scrollbar-thin">
              <div v-for="item in selectedItems" :key="item.product_id" class="preview-item-row">
                <span class="p-title">{{ item.product_title }}</span>
                <span class="p-qty">x{{ item.quantity }}</span>
                <span class="p-total">{{ currencyIcon }}{{ formatPrice(item.total_price) }}</span>
              </div>
            </div>
            <div class="preview-grand-total">
              <span>Grand Total:</span>
              <strong>{{ currencyIcon }}{{ formatPrice(subtotal) }}</strong>
            </div>
          </div>

          <!-- Customer Form -->
          <form @submit.prevent="submitConsolidatedQuote" class="customer-info-form">
            <div class="wizard-field">
              <label for="c-name">Full Name *</label>
              <input id="c-name" type="text" v-model="form.name" placeholder="E.g., John Doe" required />
            </div>

            <div class="wizard-field">
              <label for="c-company">Company Name</label>
              <input id="c-company" type="text" v-model="form.company" placeholder="E.g., DC Tech Solutions" />
            </div>

            <div class="wizard-field">
              <label for="c-email">Email Address *</label>
              <input id="c-email" type="email" v-model="form.email" placeholder="E.g., john@domain.com" required />
            </div>

            <div class="wizard-field">
              <label for="c-phone">Phone Number *</label>
              <input id="c-phone" type="tel" v-model="form.phone" placeholder="E.g., +962 7x xxx xxxx" required />
            </div>

            <button type="submit" class="submit-wizard-quote" :disabled="submitting">
              <span v-if="submitting">⏳ Generating PDF Quote...</span>
              <span v-else>Generate and Send PDF</span>
            </button>
          </form>
        </div>

        <!-- Step 3: Success Screen -->
        <div v-else-if="step === 3" class="wizard-step-container success-container">
          <div class="success-card">
            <div class="success-checkmark">
              <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2>Quotation Sent Successfully!</h2>
            <p class="success-sub">Consolidated quote has been generated as a professional PDF and dispatched directly to your inbox.</p>

            <div class="success-details-card">
              <div class="detail-row">
                <span>Customer:</span>
                <strong>{{ form.name }}</strong>
              </div>
              <div class="detail-row" v-if="form.company">
                <span>Company:</span>
                <strong>{{ form.company }}</strong>
              </div>
              <div class="detail-row">
                <span>Email:</span>
                <strong>{{ form.email }}</strong>
              </div>
              <div class="detail-row">
                <span>Total Items:</span>
                <strong>{{ selectedItems.length }}</strong>
              </div>
              <div class="detail-row">
                <span>Grand Total:</span>
                <strong class="success-total">{{ currencyIcon }}{{ formatPrice(subtotal) }}</strong>
              </div>
            </div>

            <button class="done-btn" @click="closeWizard">Done</button>
          </div>
        </div>

      </div>
    </div>
  </teleport>
</template>

<script setup>
import { ref, computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useCommonStore } from '~/store/common';
import { useUtils } from '~/composables/useUtils';
import { useLanguageStore } from '~/store/language';
import Spinner from '~/components/Spinner.vue';
import debounce from 'debounce';

const emit = defineEmits(['close']);

const commonStore = useCommonStore();
const { postRequest, unAuthGet } = commonStore;
const { currencyIcon } = storeToRefs(commonStore);

const languageStore = useLanguageStore();
const { langCode } = storeToRefs(languageStore);

const { getImageURL } = useUtils();

const step = ref(1);
const submitting = ref(false);

const { selectedItems, showQuotationWizard, addSelectedItem, removeSelectedItem, increaseQty, decreaseQty, clearQuotation } = useQuotationState();

const form = ref({
  name: '',
  company: '',
  email: '',
  phone: ''
});

// Search functionality
const searchText = ref('');
const searchResults = ref([]);
const loadingSearch = ref(false);
const showDropdown = ref(false);

const currentPricing = (value) => {
  return value?.offered ? value?.offered : value?.selling;
};

// Search handling with debounce
const onSearchInput = debounce(() => {
  fetchSearchResults(searchText.value);
}, 300);

const fetchSearchResults = async (q) => {
  if (!q || q.trim() === '') {
    searchResults.value = [];
    return;
  }
  loadingSearch.value = true;
  showDropdown.value = true;
  try {
    const data = await unAuthGet({
      api: 'search',
      params: `?q=${encodeURIComponent(q)}`,
      lang: langCode.value
    });
    searchResults.value = data?.data?.product || [];
  } catch (e) {
    console.error('Failed to fetch search results for wizard:', e);
  } finally {
    loadingSearch.value = false;
  }
};

const clearSearch = () => {
  searchText.value = '';
  searchResults.value = [];
  showDropdown.value = false;
};

const closeSearchDropdown = () => {
  showDropdown.value = false;
};

const addProductFromSearch = (product) => {
  addSelectedItem(product, 1);
  clearSearch();
};

// Format prices beautifully
const formatPrice = (value) => {
  return parseFloat(value || 0).toFixed(2);
};

// Subtotal computed
const subtotal = computed(() => {
  return selectedItems.value.reduce((sum, item) => sum + parseFloat(item.total_price), 0);
});

const handleImgError = (e) => {
  e.target.src = '/images/placeholder.png';
};

// Close modal
const closeWizard = () => {
  if (step.value === 3) {
    clearQuotation();
    step.value = 1;
  }
  showQuotationWizard.value = false;
  emit('close');
};

// Submit consolidated quotation request
const submitConsolidatedQuote = async () => {
  submitting.value = true;
  try {
    console.log('Submitting consolidated quote request with params:', {
      name: form.value.name,
      company: form.value.company,
      email: form.value.email,
      phone: form.value.phone,
      items: selectedItems.value
    });

    const res = await postRequest({
      api: 'quotation',
      params: {
        name: form.value.name,
        company: form.value.company,
        email: form.value.email,
        phone: form.value.phone,
        items: selectedItems.value
      }
    });

    console.log('Consolidated quote response received:', res);

    if (res && res.status === 200) {
      const downloadUrl = res.data?.download_url;
      if (downloadUrl) {
        const iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = downloadUrl;
        document.body.appendChild(iframe);
        setTimeout(() => {
          document.body.removeChild(iframe);
        }, 5000);
      }
      step.value = 3;
    } else {
      const errMsg = res?.message || 'Failed to generate consolidated quotation. Please try again.';
      alert(errMsg);
    }
  } catch (e) {
    console.error('Consolidated quotation error:', e);
    alert('Something went wrong. Please check your internet connection.');
  } finally {
    submitting.value = false;
  }
};
</script>

<style scoped>
/* Overlay with glassmorphism */
.quotation-wizard-overlay {
  position: fixed;
  inset: 0;
  z-index: 999999 !important;
  background: rgba(15, 23, 42, 0.45);
  backdrop-filter: blur(8px);
  display: flex;
  justify-content: flex-end;
  align-items: stretch;
  animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

/* Premium Slide-out Side Panel */
.quotation-wizard-sidebar {
  width: 100%;
  max-width: 520px;
  background: #ffffff;
  box-shadow: -15px 0 50px rgba(0, 0, 0, 0.12);
  display: flex;
  flex-direction: column;
  height: 100%;
  position: relative;
  animation: slideLeft 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.wizard-step-container {
  display: flex;
  flex-direction: column;
  height: 100%;
  width: 100%;
  background: #ffffff;
}

/* Header styling */
.wizard-header {
  padding: 24px 28px;
  border-bottom: 1px solid #F8F3E2;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: linear-gradient(135deg, #66001F 0%, #52001A 100%);
  color: #ffffff;
}

.header-title-box {
  display: flex;
  align-items: center;
  gap: 14px;
}

.header-icon {
  width: 32px;
  height: 32px;
  color: #93c5fd;
  flex-shrink: 0;
}

.wizard-header h2 {
  font-size: 18px;
  font-weight: 800;
  color: #ffffff;
  margin: 0;
  letter-spacing: -0.02em;
  line-height: 1.2;
}

.wizard-header p {
  font-size: 11px;
  color: #EAB4C2;
  margin: 4px 0 0 0;
  font-weight: 500;
}

.close-btn {
  background: rgba(255, 255, 255, 0.15);
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  color: #ffffff;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.25s ease;
}

.close-btn:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: rotate(90deg);
}

.back-step-btn {
  background: rgba(255, 255, 255, 0.15);
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  color: #ffffff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.back-step-btn:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateX(-2px);
}

.back-icon {
  width: 16px;
  height: 16px;
}

/* Search Bar */
.wizard-search-bar {
  padding: 16px 28px;
  background: #FEFCEF;
  border-bottom: 1px solid #E9E0CE;
}

.search-input-wrapper {
  position: relative;
  width: 100%;
}

.search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  width: 18px;
  height: 18px;
  color: #94a3b8;
}

.search-input-wrapper input {
  width: 100%;
  height: 44px;
  padding: 0 40px 0 44px;
  border: 1.5px solid #cbd5e1;
  border-radius: 12px;
  outline: none;
  font-size: 14px;
  color: #1e293b;
  font-weight: 500;
  transition: all 0.25s ease;
  background: #ffffff;
}

.search-input-wrapper input:focus {
  border-color: #66001F;
  box-shadow: 0 0 0 4px rgba(10, 61, 145, 0.1);
}

.clear-search {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  border: none;
  background: transparent;
  color: #94a3b8;
  font-size: 12px;
  cursor: pointer;
  font-weight: bold;
}

/* Products List Area */
.products-list-wrapper {
  flex-grow: 1;
  overflow-y: auto;
  padding: 20px 28px;
  background: #ffffff;
}

.wizard-loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 250px;
  color: #64748b;
  gap: 12px;
  font-size: 14px;
  font-weight: 500;
}

.no-products-found {
  text-align: center;
  padding: 60px 20px;
  color: #64748b;
}

.empty-icon {
  width: 54px;
  height: 54px;
  color: #cbd5e1;
  margin-bottom: 16px;
}

.no-products-found h3 {
  font-size: 16px;
  font-weight: 700;
  margin: 0 0 6px 0;
  color: #334155;
}

.no-products-found p {
  font-size: 13px;
  margin: 0;
}

/* Product Rows */
.product-rows-container {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.product-row-item {
  display: flex;
  align-items: center;
  padding: 14px;
  border: 1.5px solid #E9E0CE;
  border-radius: 16px;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  background: #ffffff;
}

.product-row-item:hover {
  border-color: #cbd5e1;
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.03);
}

.item-selected {
  border-color: #66001F !important;
  background: #FEFCEF;
  box-shadow: 0 4px 12px rgba(10, 61, 145, 0.05);
}

.product-img-box {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  overflow: hidden;
  background: #FEFCEF;
  border: 1px solid #F8F3E2;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.product-img-box img {
  max-width: 90%;
  max-height: 90%;
  object-fit: contain;
  transition: transform 0.3s ease;
}

.product-row-item:hover .product-img-box img {
  transform: scale(1.08);
}

.product-info-box {
  flex-grow: 1;
  padding: 0 16px;
  min-width: 0;
}

.product-info-box h4 {
  font-size: 13px;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 4px 0;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.product-row-price {
  font-size: 14px;
  font-weight: 800;
  color: #66001F;
}

/* Actions / Quantity controls */
.product-actions-box {
  display: flex;
  align-items: center;
  gap: 8px;
}

.add-item-btn {
  background: #66001F;
  color: #ffffff;
  border: none;
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  padding: 8px 14px;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.add-item-btn:hover {
  background: #52001A;
  box-shadow: 0 4px 10px rgba(10, 61, 145, 0.2);
}

.remove-item-btn {
  border: none;
  background: #F8F3E2;
  color: #ef4444;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  font-size: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

.remove-item-btn:hover {
  background: #fee2e2;
  color: #dc2626;
}

.qty-selector {
  display: flex;
  align-items: center;
  background: #ffffff;
  border: 1.5px solid #cbd5e1;
  border-radius: 10px;
  overflow: hidden;
}

.qty-btn {
  background: transparent;
  border: none;
  width: 28px;
  height: 28px;
  font-size: 14px;
  font-weight: bold;
  cursor: pointer;
  color: #64748b;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s ease;
}

.qty-btn:hover {
  background: #F8F3E2;
  color: #1e293b;
}

.qty-num {
  font-size: 13px;
  font-weight: 800;
  color: #1e293b;
  min-width: 24px;
  text-align: center;
}

/* Footer summary bar */
.wizard-footer {
  padding: 20px 28px 28px 28px;
  background: #ffffff;
  border-top: 1px solid #F8F3E2;
  box-shadow: 0 -8px 25px rgba(0, 0, 0, 0.02);
}

.subtotal-summary {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
}

.summary-details {
  display: flex;
  flex-direction: column;
}

.selected-count {
  font-size: 11px;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.subtotal-label {
  font-size: 16px;
  font-weight: 800;
  color: #1e293b;
}

.subtotal-price {
  font-size: 22px;
  font-weight: 900;
  color: #66001F;
  letter-spacing: -0.02em;
}

.generate-quote-btn {
  width: 100%;
  height: 52px;
  background: #66001F;
  color: #ffffff;
  border: none;
  border-radius: 14px;
  font-size: 15px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 10px 20px rgba(10, 61, 145, 0.15);
}

.generate-quote-btn:hover:not(:disabled) {
  background: #52001A;
  box-shadow: 0 10px 25px rgba(10, 61, 145, 0.25);
  transform: translateY(-1px);
}

.generate-quote-btn:disabled {
  background: #cbd5e1;
  color: #94a3b8;
  box-shadow: none;
  cursor: not-allowed;
}

.btn-arrow {
  width: 18px;
  height: 18px;
  transition: transform 0.25s ease;
}

.generate-quote-btn:hover:not(:disabled) .btn-arrow {
  transform: translateX(3px);
}

/* Step 2 Customer Consolidated Form */
.wizard-preview-card {
  margin: 20px 28px;
  background: #FEFCEF;
  border: 1.5px dashed #cbd5e1;
  border-radius: 16px;
  padding: 16px;
}

.preview-title {
  font-size: 12px;
  font-weight: 800;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin: 0 0 12px 0;
}

.preview-items-list {
  max-height: 120px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding-right: 4px;
}

.preview-item-row {
  display: flex;
  align-items: center;
  font-size: 13px;
  color: #334155;
}

.preview-item-row .p-title {
  flex-grow: 1;
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.preview-item-row .p-qty {
  font-weight: 700;
  color: #64748b;
  margin: 0 12px;
  flex-shrink: 0;
}

.preview-item-row .p-total {
  font-weight: 700;
  color: #1e293b;
  flex-shrink: 0;
}

.preview-grand-total {
  border-top: 1px solid #E9E0CE;
  margin-top: 12px;
  padding-top: 10px;
  display: flex;
  justify-content: space-between;
  font-size: 14px;
}

.preview-grand-total span {
  font-weight: 700;
  color: #475569;
}

.preview-grand-total strong {
  font-weight: 800;
  color: #66001F;
  font-size: 15px;
}

.customer-info-form {
  padding: 0 28px 28px 28px;
  flex-grow: 1;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.wizard-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.wizard-field label {
  font-size: 12px;
  font-weight: 800;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.wizard-field input {
  height: 44px;
  padding: 0 16px;
  border: 1.5px solid #cbd5e1;
  border-radius: 12px;
  outline: none;
  font-size: 14px;
  color: #1e293b;
  font-weight: 500;
  transition: all 0.25s ease;
}

.wizard-field input:focus {
  border-color: #66001F;
  box-shadow: 0 0 0 4px rgba(10, 61, 145, 0.1);
}

.submit-wizard-quote {
  width: 100%;
  height: 52px;
  background: #22c55e;
  color: #ffffff;
  border: none;
  border-radius: 14px;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 10px;
  box-shadow: 0 10px 20px rgba(34, 197, 94, 0.15);
}

.submit-wizard-quote:hover:not(:disabled) {
  background: #16a34a;
  box-shadow: 0 10px 25px rgba(22, 163, 74, 0.25);
  transform: translateY(-1px);
}

.submit-wizard-quote:disabled {
  background: #cbd5e1;
  color: #94a3b8;
  box-shadow: none;
  cursor: not-allowed;
}

/* Success step */
.success-container {
  justify-content: center;
  align-items: center;
  padding: 40px;
  background: #ffffff;
}

.success-card {
  text-align: center;
  max-width: 420px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.success-checkmark {
  width: 72px;
  height: 72px;
  background: #dcfce7;
  color: #16a34a;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 24px;
  animation: popScale 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.check-icon {
  width: 36px;
  height: 36px;
}

.success-card h2 {
  font-size: 22px;
  font-weight: 800;
  color: #1e293b;
  margin: 0 0 10px 0;
  letter-spacing: -0.02em;
}

.success-sub {
  font-size: 14px;
  color: #64748b;
  line-height: 1.5;
  margin: 0 0 24px 0;
}

.success-details-card {
  width: 100%;
  background: #FEFCEF;
  border: 1px solid #F8F3E2;
  border-radius: 16px;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  text-align: left;
  margin-bottom: 28px;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  font-size: 13px;
  color: #475569;
}

.detail-row span {
  font-weight: 500;
}

.detail-row strong {
  color: #1e293b;
  font-weight: 700;
}

.success-total {
  color: #66001F !important;
  font-weight: 800 !important;
}

.done-btn {
  width: 180px;
  height: 46px;
  background: #66001F;
  color: #ffffff;
  border: none;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
}

.done-btn:hover {
  background: #52001A;
  box-shadow: 0 6px 15px rgba(10, 61, 145, 0.2);
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideLeft {
  from { transform: translateX(100%); }
  to { transform: translateX(0); }
}

@keyframes popScale {
  from { transform: scale(0.6); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

/* Custom Scrollbar */
.scrollbar-thin::-webkit-scrollbar {
  width: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
  background: transparent;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Sidebar Search Container */
.sidebar-search-container {
  padding: 16px 28px;
  background: #FEFCEF;
  border-bottom: 1px solid #E9E0CE;
  position: relative;
  z-index: 99;
}

.search-input-wrapper {
  position: relative;
  width: 100%;
}

.search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  width: 18px;
  height: 18px;
  color: #94a3b8;
}

.search-input-wrapper input {
  width: 100%;
  height: 44px;
  padding: 0 40px 0 44px;
  border: 1.5px solid #cbd5e1;
  border-radius: 12px;
  outline: none;
  font-size: 14px;
  color: #1e293b;
  font-weight: 500;
  transition: all 0.25s ease;
  background: #ffffff;
}

.search-input-wrapper input:focus {
  border-color: #66001F;
  box-shadow: 0 0 0 4px rgba(10, 61, 145, 0.1);
}

.clear-search {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  border: none;
  background: transparent;
  color: #94a3b8;
  font-size: 12px;
  cursor: pointer;
  font-weight: bold;
}

/* Search Dropdown Overlay */
.search-results-dropdown {
  position: absolute;
  top: calc(100% + 4px);
  left: 28px;
  right: 28px;
  background: #ffffff;
  border: 1px solid #E9E0CE;
  border-radius: 16px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  max-height: 280px;
  overflow-y: auto;
  z-index: 9999;
  animation: dropdownSlideDown 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes dropdownSlideDown {
  from { opacity: 0; transform: translateY(-8px); }
  to { opacity: 1; transform: translateY(0); }
}

.dropdown-loader {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 24px;
  color: #64748b;
  font-size: 13px;
  font-weight: 500;
}

.dropdown-no-results {
  padding: 24px;
  text-align: center;
  color: #64748b;
  font-size: 13px;
}

.dropdown-results-list {
  display: flex;
  flex-direction: column;
}

.dropdown-result-row {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  cursor: pointer;
  transition: all 0.2s ease;
  border-bottom: 1px solid #F8F3E2;
}

.dropdown-result-row:last-child {
  border-bottom: none;
}

.dropdown-result-row:hover {
  background: #FEFCEF;
}

.result-img-box {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  overflow: hidden;
  background: #FEFCEF;
  border: 1px solid #E9E0CE;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.result-img-box img {
  max-width: 90%;
  max-height: 90%;
  object-fit: contain;
}

.result-info {
  flex-grow: 1;
  padding: 0 12px;
  min-width: 0;
}

.result-info h5 {
  font-size: 12px;
  font-weight: 700;
  color: #1e293b;
  margin: 0 0 2px 0;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.result-price {
  font-size: 11px;
  font-weight: 800;
  color: #66001F;
}

.result-add-btn {
  background: #e0f2fe;
  color: #66001F;
  border: none;
  width: 26px;
  height: 26px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.dropdown-result-row:hover .result-add-btn {
  background: #66001F;
  color: #ffffff;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
