

export function usePriceHelper({product, productInventory}) {

    const productPrice = computed(() => {

        if (productInventory.value?.inventory_attributes?.length > 0 && productInventory.value?.price > 0) {
            return productInventory.value?.price
        }
        return product.value.price > 0
            ? product.value.price : product.value.offered > 0
                ? product.value.offered : product.value.selling
    });

    const reducedPercent = computed(() => {
        return 100 - parseInt(((currentPricing.value / prevPrice.value) * 100).toString());
    });

    const flashPrice = computed(() => {
        const val = parseFloat(product.value?.price);
        return isNaN(val) ? null : val;
    });

    const sellPrice = computed(() => {
        const val = parseFloat(product.value?.selling);
        return isNaN(val) ? 0 : val;
    });

    const offeredPrice = computed(() => {
        const val = parseFloat(product.value?.offered);
        return isNaN(val) ? 0 : val;
    });

    const prevPrice = computed(() => {
        const sPrice = sellPrice.value;
        const fPrice = flashPrice.value;
        const oPrice = offeredPrice.value;
        return (oPrice > 0 || fPrice !== null) ? sPrice : 0;
    });

    const currentPricing = computed(() => {
        const fPrice = flashPrice.value;
        const oPrice = offeredPrice.value;
        const sPrice = sellPrice.value;
        
        if (fPrice !== null) return fPrice;
        if (oPrice > 0) return oPrice;
        return sPrice;
    });

    const inventoryPrice = computed(() => {
        if(inventory.value?.inventory_attributes.length > 0) {
            return parseFloat(inventory.value?.price) || 0
        }
        return 0
    });

    const currentInventoryPrice = computed(() => {
        return parseFloat(inventoryPrice.value > 0 ? inventoryPrice.value : currentPricing.value)
    });


    return {
        prevPrice, currentPricing, reducedPercent, productPrice
    }
}


