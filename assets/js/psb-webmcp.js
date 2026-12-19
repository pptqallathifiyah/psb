(function () {
    'use strict';

    function registerPublicTools() {
        const config = document.getElementById('psb-webmcp-context');
        if (!config) return;

        let navigatorContext = null;
        let documentContext = null;
        try {
            navigatorContext = typeof navigator !== 'undefined' ? navigator.modelContext : null;
            documentContext = document.modelContext || null;
        } catch (error) {
            return;
        }

        const context = navigatorContext || documentContext;
        if (!context || typeof context.registerTool !== 'function') return;

        const baseUrl = config.dataset.baseUrl || window.location.origin + '/';
        const pages = {
            beranda: baseUrl,
            tentang: new URL('tentang', baseUrl).href,
            alur: new URL('alur', baseUrl).href,
            persyaratan: new URL('persyaratan', baseUrl).href,
            jadwal: new URL('jadwal', baseUrl).href,
            pengumuman: new URL('pengumuman', baseUrl).href,
            berita: new URL('blog', baseUrl).href,
            kontak: new URL('kontak', baseUrl).href
        };
        const publicInfo = {
            pesantren: config.dataset.pesantren || '',
            email: config.dataset.email || '',
            whatsapp: config.dataset.whatsapp || '',
            halaman: pages
        };

        const register = function (tool) {
            if (navigatorContext && typeof navigator.modelContext.registerTool === 'function') {
                return navigator.modelContext.registerTool(tool);
            }
            return document.modelContext.registerTool(tool);
        };

        const tools = [
            {
                name: 'get_psb_public_information',
                description: 'Membaca nama pesantren, kontak, dan tautan halaman publik PSB.',
                inputSchema: { type: 'object', properties: {}, additionalProperties: false },
                execute: async function () {
                    return JSON.stringify(publicInfo);
                }
            },
            {
                name: 'open_psb_information_page',
                description: 'Membuka halaman informasi publik PSB yang dipilih.',
                inputSchema: {
                    type: 'object',
                    properties: {
                        page: {
                            type: 'string',
                            enum: Object.keys(pages),
                            description: 'Halaman publik yang akan dibuka.'
                        }
                    },
                    required: ['page'],
                    additionalProperties: false
                },
                execute: async function ({ page }) {
                    if (!Object.prototype.hasOwnProperty.call(pages, page)) {
                        throw new Error('Halaman tidak tersedia.');
                    }
                    window.location.assign(pages[page]);
                    return 'Membuka halaman informasi publik.';
                }
            }
        ];

        tools.forEach(function (tool) {
            try {
                Promise.resolve(register(tool)).catch(function () {});
            } catch (error) {
                // WebMCP hanya aktif pada browser yang menyediakan API ini.
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', registerPublicTools, { once: true });
    } else {
        registerPublicTools();
    }
})();
