const state = () => ({
  slider: null,
  banners: null,
  collections: null,
  siteFeatures: null,
  featuredCategories: null,
  featuredBrands: null,
  flashSales: null,
  hasHomeData: null,
  products: null
});

const actions = {
  setHomeProducts(data){
    this.products = data
  },
  setFlashSale(data){
    this.flashSales =  data
  },
  setHomeData(data){
    const home = data?.data

    this.hasHomeData = true
    this.slider = home?.slider || null
    this.siteFeatures = home?.site_features || null
    this.banners =  home?.banners || null
    this.collections =  home?.collections || null
    this.featuredCategories =  home?.featured_categories || null
    this.featuredBrands =  home?.featured_brands || null
    this.flashSales =  home?.flash_sales || null
  }
}

export const useHomeStore = defineStore('home', {
  state,
  actions
});
