<template>
  <nuxt-link
    class="block page-link"
    :to="categoryLink(subCategory)"
    :title="subCategory.title"
  >
    <div class="img-wrapper">
      <ImageLazy
        :lazy-src="categoryImage(subCategory)"
        :title="subCategory.title"
        :alt="subCategory.title"
      />
    </div>
    <h5 class="item-title ellipsis ellipsis-1">
      {{ subCategory.title }}
    </h5>
  </nuxt-link>
</template>

<script>
  import ImageLazy from '~/components/ImageLazy'
  import util from '~/mixin/util'

  export default {
    name: 'SubCategoryTile',
    props: {
      category: {
        type: Object,
        default() {
          return null
        },
      },
      subCategory: {
        type: Object,
        default() {
          return null
        },
      },
    },
    data() {
      return {
      }
    },
    components: {
      ImageLazy
    },
    mixins: [util],
    computed: {
    },
    mounted() {
    },
    methods: {
      categoryImage(subCategory) {
        const premiumImages = {
          'computer-systems': '/categories/cat_computer_systems.png',
          'components': '/categories/cat_components.png',
          'security-solutions': '/categories/cat_security.png',
          'point-of-sale': '/categories/cat_pos.png',
          'gaming': '/categories/cat_gaming.png',
          'connectors-and-convertors': '/categories/cat_connectors.png',
          'camera-and-recorder': '/categories/cat_camera.png',
          'network': '/categories/cat_network.png',
          'audio': '/categories/cat_audio.png',
          'accessories': '/categories/cat_accessories.png',
          'printers--supplies': '/categories/cat_printers_supplies.png',
          'cables': '/categories/cat_cables.png',
          
          // Rescued Sub-categories
          'network-cables': '/images/rescued-cats/network-cables.png',
          'fiber-optic-cable': '/images/rescued-cats/fiber-optic-cable.png',
          'usb-extension-cables': '/images/rescued-cats/usb-extension-cables.png',
          'usb-cables': '/images/rescued-cats/usb-cables.png',
          'audio-cables': '/images/rescued-cats/audio-cables.png',
          'hdmi-cables': '/images/rescued-cats/hdmi-cables.png',
          'vga-cables': '/images/rescued-cats/vga-cables.png',
          'display-cables': '/images/rescued-cats/display-cables.png',
          'data-cable': '/images/rescued-cats/data-cable.png',
          'printer-cables': '/images/rescued-cats/printer-cables.png',
          'power-cables': '/images/rescued-cats/power-cables.png',
          'digital-optical-audio-cables': '/images/rescued-cats/digital-optical-audio-cables.png',
          'aux--rca-cables': '/images/rescued-cats/aux--rca-cables.png',
          'coaxial-cables': '/images/rescued-cats/coaxial-cables.png',
          'sata-cable': '/images/rescued-cats/sata-cable.png',
          'printers': '/images/rescued-cats/printers.png',
          'scanners': '/images/rescued-cats/scanners.png',
          'printer-supplies': '/images/rescued-cats/printer-supplies.png'
        };

        if (subCategory && premiumImages[subCategory.slug]) {
          return premiumImages[subCategory.slug];
        }

        if (subCategory?.image) {
          return this.thumbImageURL(subCategory);
        }

        // Keyword matching fallback for beautiful visual consistency
        const title = (subCategory?.title || '').toLowerCase();
        const slug = (subCategory?.slug || '').toLowerCase();

        if (slug.includes('cable') || slug.includes('wire') || title.includes('cable') || title.includes('wire')) {
          return '/categories/cat_cables.png';
        }
        if (slug.includes('router') || slug.includes('switch') || slug.includes('network') || slug.includes('vpn') || slug.includes('ap') || title.includes('router') || title.includes('switch') || title.includes('network')) {
          return '/categories/cat_network.png';
        }
        if (slug.includes('gaming') || slug.includes('controller') || slug.includes('game') || title.includes('gaming') || title.includes('game')) {
          return '/categories/cat_gaming.png';
        }
        if (slug.includes('camera') || slug.includes('security') || slug.includes('cctv') || slug.includes('dvr') || title.includes('camera') || title.includes('security')) {
          return '/categories/cat_camera.png';
        }
        if (slug.includes('printer') || slug.includes('scanner') || slug.includes('ink') || title.includes('printer') || title.includes('scanner')) {
          return '/categories/cat_printers_supplies.png';
        }
        if (slug.includes('audio') || slug.includes('speaker') || slug.includes('headphone') || title.includes('audio') || title.includes('speaker') || title.includes('sound')) {
          return '/categories/cat_audio.png';
        }
        if (slug.includes('pos') || slug.includes('sale') || title.includes('pos') || title.includes('point of sale')) {
          return '/categories/cat_pos.png';
        }
        if (slug.includes('connector') || slug.includes('converter') || slug.includes('adapter') || slug.includes('splitter') || title.includes('connector') || title.includes('converter')) {
          return '/categories/cat_connectors.png';
        }
        if (slug.includes('component') || slug.includes('ram') || slug.includes('ssd') || slug.includes('cpu') || title.includes('component')) {
          return '/categories/cat_components.png';
        }
        if (slug.includes('computer') || slug.includes('system') || slug.includes('pc') || slug.includes('laptop') || title.includes('computer') || title.includes('laptop')) {
          return '/categories/cat_computer_systems.png';
        }

        return this.thumbImageURL(subCategory);
      }
    },
  };
</script>
