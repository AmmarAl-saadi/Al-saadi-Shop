import {useRuntimeConfig} from "nuxt/app";
import json from '~/jsConfig.json'


export const prepareGetUrl = (params) => {
     return new URLSearchParams(Object?.entries(params)?.filter(([key, value]) => value !== null && value !== undefined))?.toString();
}

export const createFetchClient = (headers, defaultHeaders = {
    Accept: 'application/json',
    "Content-type": "application/json; charset=UTF-8"
}) => {
    return async (url, options = {}) => {
        const mergedOptions = {
            ...options,
            // Avoid stale responses (PWA/browser caching) for API reads.
            // This is especially important for brands/categories that change in the portal.
            cache: options.cache ?? 'no-store',
            headers: {
                ...headers,
                ...defaultHeaders,
                ...options.headers,
                // Extra hint for servers/proxies; browsers will still use `cache: no-store`.
                'Cache-Control': options.headers?.['Cache-Control'] ?? 'no-cache, no-store, max-age=0, must-revalidate',
                Pragma: options.headers?.Pragma ?? 'no-cache',
            },
        };

        const config = useRuntimeConfig();
        const baseUrl = config.public.apiBase + json.api.url;
        return await fetch(`${baseUrl}${url}`, mergedOptions);
    };
};
