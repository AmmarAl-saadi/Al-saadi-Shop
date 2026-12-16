import { useState } from '#app';

export const useQuotationState = () => {
  // A global reactive list of selected items in the quotation
  const selectedItems = useState('quotationSelectedItems', () => []);
  
  // A global reactive boolean for whether the side panel is open
  const showQuotationWizard = useState('quotationWizardOpen', () => false);

  const addSelectedItem = (product, qty = 1) => {
    // Determine the active price
    const offered = product.offered ? parseFloat(product.offered) : null;
    const selling = product.selling ? parseFloat(product.selling) : 0;
    const price = offered !== null ? offered : selling;
    
    const existingIndex = selectedItems.value.findIndex(item => item.product_id === product.id);
    if (existingIndex > -1) {
      // If already exists, increase quantity
      selectedItems.value[existingIndex].quantity += qty;
      selectedItems.value[existingIndex].total_price = (selectedItems.value[existingIndex].quantity * selectedItems.value[existingIndex].product_price).toFixed(2);
    } else {
      // Add new
      selectedItems.value.push({
        product_id: product.id,
        product_title: product.title,
        product_price: price,
        quantity: qty,
        total_price: (qty * price).toFixed(2),
        image: product.image
      });
    }
  };

  const removeSelectedItem = (productId) => {
    selectedItems.value = selectedItems.value.filter(item => item.product_id !== productId);
  };

  const increaseQty = (productId) => {
    const found = selectedItems.value.find(item => item.product_id === productId);
    if (found) {
      found.quantity++;
      found.total_price = (found.quantity * found.product_price).toFixed(2);
    }
  };

  const decreaseQty = (productId) => {
    const found = selectedItems.value.find(item => item.product_id === productId);
    if (found) {
      if (found.quantity > 1) {
        found.quantity--;
        found.total_price = (found.quantity * found.product_price).toFixed(2);
      } else {
        removeSelectedItem(productId);
      }
    }
  };

  const clearQuotation = () => {
    selectedItems.value = [];
  };

  return {
    selectedItems,
    showQuotationWizard,
    addSelectedItem,
    removeSelectedItem,
    increaseQty,
    decreaseQty,
    clearQuotation
  };
};
