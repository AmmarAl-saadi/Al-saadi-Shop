import {useAuthStore} from "../store/auth";
import {storeToRefs} from "pinia";
import {useCommonStore} from "../store/common";

export function useCompareHelper({product, emit}) {
    const ajaxingCompare = ref(false);

    const authStore = useAuthStore();
    const {authenticated} = storeToRefs(authStore)

    const commonStore = useCommonStore();
    const {setToastMessage,setToastError, postRequest} = commonStore;
    const route = useRoute();

    const addToCompare = async (doCompare = false, targetProduct = null) => {
        const activeProduct = targetProduct || product.value;
        if (!activeProduct) return;

        if (!authenticated.value) {
            let compared = JSON.parse(localStorage.getItem('compared') || '[]');
            const productId = activeProduct.id.toString();
            const index = compared.findIndex(id => id.toString() === productId);
            
            if (index > -1) {
                if (!doCompare) {
                    compared.splice(index, 1);
                    setToastMessage('Removed from compare list');
                    emit && emit('removed');
                } else {
                    setToastMessage('Already in compare list');
                }
            } else {
                compared.push(productId);
                setToastMessage('Added to compare list');
            }
            
            localStorage.setItem('compared', JSON.stringify(compared));
            return;
        }

        ajaxingCompare.value = true;
        const data = await postRequest({
            params: {product_id: activeProduct.id, compare: doCompare},
            api: 'compareListAction'
        });
        ajaxingCompare.value = false;

        if (data?.status === 200){
            if(!data.data) {
                emit && emit('removed');
            }
            setToastMessage(data.message);
        }else {
            setToastError(data?.data?.form.join(', '));
        }
    };

    return {ajaxingCompare, addToCompare}
}


