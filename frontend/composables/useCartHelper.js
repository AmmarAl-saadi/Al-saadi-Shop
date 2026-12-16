import {storeToRefs} from "pinia";
import {useUserStore} from "../store/user";
import {useLanguageStore} from "../store/language";
import {useCommonStore} from "../store/common";
import {useAuthStore} from "../store/auth";
import {useCartStore} from "../store/cart";
import {useDetailStore} from "../store/detail";

export function useCartHelper({product, productInventory, emit}) {

    const ajaxingWishlist = ref(false);
    const ajaxing = ref(false);
    const buyingNow = ref(false)
    const quantity = ref(1);
    const cartError = ref({
        attribute: null,
        quantity: null,
    });
    const router = useRouter();
    const route = useRoute();

    const languageStore = useLanguageStore();
    const {langCode} = storeToRefs(languageStore);

    const cartStore = useCartStore();
    const {cartAction, buyNow} = cartStore;

    const userStore = useUserStore();
    const {getUserToken} = userStore;
    const {profile} = storeToRefs(userStore);

    const commonStore = useCommonStore();
    const {setting} = storeToRefs(commonStore);
    const {setToastError, postRequest, setToastMessage} = commonStore;


    const authStore = useAuthStore();
    const {authenticated} = storeToRefs(authStore);

    const detailStore = useDetailStore();
    const {updateWishlist} = detailStore;
    const {t} = useI18n();

    const wishListed = computed(() => {
        if (authenticated.value) {
            return profile.value?.id && product.value?.wishlisted;
        }
        // Guest mode
        if (process.client) {
            const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            return wishlist.includes(product.value?.id);
        }
        return false;
    });


    const wishListAction = async () => {
        const activeProduct = product.value;
        if (!activeProduct) return;

        if (!authenticated.value) {
            let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            const productId = activeProduct.id.toString();
            const index = wishlist.findIndex(id => id.toString() === productId);
            
            if (index > -1) {
                wishlist.splice(index, 1);
                setToastMessage(t('wishlist.removed'));
            } else {
                wishlist.push(activeProduct.id);
                setToastMessage(t('wishlist.added'));
            }
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            return {wishlisted: index === -1};
        }
        ajaxingWishlist.value = true;

        const data = await postRequest({
            api: 'userWishlistAction',
            params: {
                product_id: product.value.id
            }
        });

        ajaxingWishlist.value = false;

        if (data?.status === 200) {
            setToastMessage(data.message)
            updateWishlist(data)
        } else {
            setToastError(data.data.form.join(', '))
        }
        return data?.data;
    };

    const emitCartError = () => {
        emit('cart-error', cartError.value)
    };

    const inventory = computed(() => {
        if (productInventory?.value) {
            return productInventory.value;
        }
        return product.value?.inventory?.[0] || {};
    });

    const addToCart = async (isBuyNow = false) => {
        if (!setting.value?.guest_checkout) {
            if (!authenticated.value) {
                return navigateTo('/login');
            }
        }

        cartError.value = {
            attribute: null,
            quantity: null
        };

        // Check if explicitly out of stock. If in_stock is missing (e.g. from list view), 
        // we'll rely on the inventory check below.
        if (product.value?.hasOwnProperty('in_stock') && !product.value.in_stock) {
            setToastError(t('detailRight.outOfStock'))
            return false
        }

        const selectedInventory = inventory.value;

        if (!selectedInventory || Object.values(selectedInventory).length === 0) {
            const attr = product.value?.attribute?.map(i => {
                return i?.title
            }) || []
            cartError.value.attribute = t('detailRight.requiredAttributes')
            if (attr.length) {
                cartError.value.attribute += `(${attr.join(' / ')})`
            }
            emitCartError();
            return false
        }

        if (selectedInventory.quantity < quantity.value) {

            cartError.value.quantity = t('detailRight.exceedsInventory')
            emitCartError()
            return false
        }
        if (isBuyNow) {
            await buyNowProduct()
            setToastMessage(t('cart.productAdded'))
            setTimeout(() => {
                router.push({path: '/shipping'})
            }, 300)

        } else {
            await cartAdd()
            setToastMessage(t('cart.productAdded'))
        }
    };


    const buyNowProduct = async () => {
        const {langCode} = storeToRefs(useLanguageStore());

        const userStore = useUserStore()
        const {getUserToken} = userStore
        buyingNow.value = true;

        const data = await buyNow({
            payload: {
                is_user: true,
                user_token: await getUserToken(),
                product_id: product.value.id,
                inventory_id: inventory.value.id,
                quantity: quantity.value
            },
            lang: langCode.value
        })

        buyingNow.value = false;

        return data;
    };

    const cartAdd = async () => {
        ajaxing.value = true;
        const userToken = await getUserToken();

        await cartAction({
            payload: {
                user_token: userToken,
                apiVal: {
                    is_user: true,
                    user_token: userToken,
                    product_id: product.value.id,
                    inventory_id: inventory.value?.id,
                    quantity: quantity.value
                },
                isBundle: !!product.value?.bundle_deal,
                storeVal: {
                    product: {
                        id: product.value.id,
                        title: product.value.title,
                        offered: product.value.offered,
                        selling: product.value.selling,
                        image: product.value.image,
                        shipping_rule: product.value.shipping_rule
                    },
                    inventory: inventory.value,
                    quantity: quantity.value,
                    selected: 1,
                    offered: 0,
                    bundle_deal: product.value?.bundle_deal,
                    shipping_type: 1
                }
            },
            lang: langCode.value

        })
        ajaxing.value = false;
    };

    return {wishListAction, cartAdd, cartError, ajaxingWishlist, buyingNow,
        addToCart, quantity, ajaxing, wishListed}
}


