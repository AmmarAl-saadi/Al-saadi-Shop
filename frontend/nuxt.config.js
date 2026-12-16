
import {defineNuxtConfig} from 'nuxt/config'
import configJson from './jsConfig.json'

export default defineNuxtConfig({
  nitro: {
    preset: 'node-server',
    routeRules: {
      '/': { prerender: true, ssr: false },
      '/robots.txt': { prerender: true },
      '/sitemap.xml': { prerender: true },
    },
    prerender: {
      routes: ['/', '/robots.txt', '/sitemap.xml'],
      failOnError: false
    },
    handlers: [
      {
        route: '/robots.txt',
        handler: '~/server/routes/robots.txt.js',
      },
      {
        route: '/sitemap.xml',
        handler: '~/server/routes/sitemap.xml.js',
      }
    ]
  },
  vite: {
    optimizeDeps: {
      exclude: ['#app-manifest']
    },
    server: {
      hmr: {
        overlay: false,
      },
      watch: {
        usePolling: false,
        ignored: ['**/node_modules/**', '**/.git/**'],
      },
      fs: {
        strict: true,
      },
    },
  },
  compatibilityDate: '2024-11-01',
  devtools: {enabled: false},
  experimental: {
    appManifest: false
  },

  // Disable server-side rendering
  ssr: process.env.SSR === 'true',

  modules: ['@pinia/nuxt', '@nuxtjs/i18n', '@vite-pwa/nuxt', '@nuxtjs/tailwindcss'],

  // Global page headers
  app: {
    head: {

      htmlAttrs: {
        lang: 'en'
      },
      meta: [
        {charset: 'utf-8'},
        {name: 'viewport', content: 'width=device-width, initial-scale=1'},
        {hid: 'description', name: 'description', content: 'Explore premium computer hardware, custom gaming PCs, laptops, and smart home security systems at DC Tech Shop Jordan. High quality, best prices, fast delivery.'},
        {name: 'format-detection', content: 'telephone=no'}
      ],
      link: [
        { rel: 'icon', type: 'image/x-icon', href: '/favicon.png' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        { rel: 'preload', as: 'style', href: 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@400;700&display=swap' },
        { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@400;700&display=swap', media: 'print', onload: "this.media='all'" }
      ],
      script: [
        {
          children: `
            window.addEventListener('load', function() {
                const observer = new MutationObserver(function() {
                    const xPathResult = document.evaluate("//text()[normalize-space()='Share:']", document, null, XPathResult.UNORDERED_NODE_SNAPSHOT_TYPE, null);
                    for (let i = 0; i < xPathResult.snapshotLength; i++) {
                        let textNode = xPathResult.snapshotItem(i);
                        let container = textNode.parentElement;
                        let wrapper = container;
                        let limit = 0;
                        while(wrapper && !wrapper.querySelector('a, svg, img, i') && limit < 3) {
                            wrapper = wrapper.parentElement;
                            limit++;
                        }
                        if (wrapper && !wrapper.hasAttribute('data-wa-added')) {
                            wrapper.setAttribute('data-wa-added', 'true');
                            Array.from(wrapper.children).forEach(child => {
                                if (!child.textContent.includes('Share:')) {
                                    child.style.display = 'none';
                                }
                            });
                            const waHTML = '<a href="https://api.whatsapp.com/send?phone=962782683333&text=Hi, I would like to know more about this product: ' + url + '" target="_blank" style="display:inline-flex;align-items:center;margin-left:10px;gap:5px;color:#25D366;font-weight:bold;text-decoration:none;cursor:pointer;"><svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg> Order Via Whatsapp</a>';
                            wrapper.insertAdjacentHTML('beforeend', waHTML);
                        }
                    }
                });
                observer.observe(document.body, { childList: true, subtree: true });
            });
          `
        }
      ]
    }
  },
  css: [
    '~/assets/styles/styles.styl',
  ],
  runtimeConfig: {
    public: {
      apiBase: process.env.API_BASE || 'http://127.0.0.1:8000/',
      auth_token_key: 'ishop_frontend_auth',
    }
  },
  components: true,
  i18n: {
    compilation: {
      strictMessage: false,
    },
    locales: [
      {code: 'en',},
      {code: 'fr',},
      {code: 'ar'},
      {code: 'tr',},
      {code: 'hi',},
    ],
    lazy: true,
    vueI18n: '~/lang/config.js',
    strategy: 'no_prefix',
    detectBrowserLanguage: false,
    defaultLocale: null
  },

  pwa: {
    manifest: {
      name: process.env.APP_NAME,
      short_name: process.env.APP_NAME,
      theme_color:'#000000',
      description: "An ecommerce app",
      icons: [
        {
          src: 'pwa-icon.png',
          sizes: "150x150",
          type: "image/png"
        },
      ]
    },
    workbox: {
      navigateFallback: null,
    },
    devOptions: {
      enabled: false,
      type: "module"
    }
  },
  // Build Configuration
  build: {
    transpile: []
  },
})
