/**
 * TechHub Website Builder — Editor Enhancements (SEO Panel, Theme Switcher, History, Page CRUD, Pro Sections)
 */
(function () {
    function getCtx() {
        return window.__BUILDER_CTX__ || {};
    }

    function toast(msg, type = 'success') {
        if (typeof window.showStudioToast === 'function') {
            window.showStudioToast(msg, type);
        } else {
            alert(msg);
        }
    }

    function registerProSections() {
        const ctx = getCtx();
        const lib = window.TechHubBuilderLibrary;
        const ed = window.editor;
        if (!ed || !lib) return;

        const bm = ed.BlockManager;
        const sections = lib.getModularSections(ctx.websiteId, ctx.websiteName);
        sections.forEach(sec => {
            if (!bm.get(sec.id)) {
                bm.add(sec.id, {
                    label: sec.label,
                    category: sec.category,
                    media: sec.media,
                    content: sec.content,
                });
            }
        });
    }

    function initThemeAndTemplatesPane() {
        const lib = window.TechHubBuilderLibrary;
        const ctx = getCtx();
        if (!lib) return;

        const tplContainer = document.getElementById('pro-industry-templates-list');
        if (tplContainer && ctx.templates) {
            tplContainer.innerHTML = '';
            Object.entries(ctx.templates).forEach(([key, info]) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'pro-tpl-card';
                btn.innerHTML = `
                    <div style="font-size:1.25rem;">${info.icon || '🌐'}</div>
                    <div style="text-align:left;flex:1;">
                        <div style="font-weight:700;font-size:0.78rem;color:#0f172a;">${info.label}</div>
                        <div style="font-size:0.68rem;color:#64748b;margin-top:2px;">${info.desc}</div>
                    </div>
                `;
                btn.onclick = () => {
                    if (!confirm(`Áp dụng mẫu "${info.label}" lên trang hiện tại? Nội dung cũ có thể Hoàn tác (Undo).`)) return;
                    const tpl = lib.buildIndustryPage(key, ctx.websiteName, ctx.websiteId);
                    if (window.editor) {
                        window.editor.setStyle(tpl.css);
                        window.editor.setComponents(tpl.html);
                        toast(`✨ Đã nạp giao diện "${info.label}"!`);
                    }
                };
                tplContainer.appendChild(btn);
            });
        }

        const themeContainer = document.getElementById('pro-theme-palettes');
        if (themeContainer) {
            themeContainer.innerHTML = '';
            lib.THEMES.forEach(t => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'pro-theme-chip';
                chip.innerHTML = `
                    <span style="display:inline-flex;gap:3px;">
                        <span style="width:12px;height:12px;border-radius:99px;background:${t.primary};"></span>
                        <span style="width:12px;height:12px;border-radius:99px;background:${t.accent};"></span>
                    </span>
                    <span style="font-size:0.74rem;font-weight:700;color:#0f172a;">${t.name}</span>
                `;
                chip.onclick = () => applyGlobalTheme(t.primary, t.accent, null);
                themeContainer.appendChild(chip);
            });
        }

        const fontSelect = document.getElementById('pro-global-font-select');
        if (fontSelect) {
            fontSelect.innerHTML = lib.FONTS.map(f => `<option value="${f.family}">${f.name}</option>`).join('');
            fontSelect.onchange = () => applyGlobalTheme(null, null, fontSelect.value);
        }
    }

    async function applyGlobalTheme(primary, accent, fontFamily) {
        const ed = window.editor;
        const ctx = getCtx();
        if (!ed) return;

        let currentCss = ed.getCss() || '';
        // Inject or update CSS custom properties cleanly
        const props = [];
        if (primary) props.push(`--th-primary: ${primary};`);
        if (accent) props.push(`--th-accent: ${accent};`);
        if (fontFamily) props.push(`--th-font: ${fontFamily}; font-family: ${fontFamily};`);

        const themeRule = `:root, body { ${props.join(' ')} }`;
        const marker = '/* TH-GLOBAL-THEME */';
        const cleaned = currentCss.replace(/\/\* TH-GLOBAL-THEME \*\/[\s\S]*?\/\* \/TH-GLOBAL-THEME \*\//g, '').trim();
        ed.setStyle(`${cleaned}\n${marker}\n${themeRule}\n/* /TH-GLOBAL-THEME */`);

        try {
            await fetch(`/api/builder/websites/${ctx.websiteId}/settings`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': ctx.csrfToken,
                },
                body: JSON.stringify({
                    custom_css: (ctx.customCss || '').replace(/\/\* TH-GLOBAL-THEME \*\/[\s\S]*?\/\* \/TH-GLOBAL-THEME \*\//g, '').trim() + `\n${marker}\n${themeRule}\n/* /TH-GLOBAL-THEME */`,
                }),
            });
        } catch (_) {}

        toast('🎨 Đã cập nhật bảng màu & font toàn site!');
    }

    // =========================================================================
    // YOAST-STYLE SEO INSPECTOR
    // =========================================================================
    function updateSeoSerpAndScore() {
        const ctx = getCtx();
        const titleEl = document.getElementById('seo-meta-title');
        const descEl = document.getElementById('seo-meta-desc');
        const slugEl = document.getElementById('seo-page-slug');
        if (!titleEl || !descEl || !slugEl) return;

        const titleVal = (titleEl.value || ctx.pageTitle || '').trim();
        const descVal = (descEl.value || '').trim();
        const slugVal = (slugEl.value || ctx.pageSlug || 'home').trim();
        const domain = ctx.primaryDomain || `${ctx.subdomain || 'site'}.muabanwebsite.io.vn`;

        const serpTitle = document.getElementById('serp-preview-title');
        const serpUrl = document.getElementById('serp-preview-url');
        const serpDesc = document.getElementById('serp-preview-desc');
        if (serpTitle) serpTitle.innerText = titleVal || 'Tiêu đề SEO trang web của bạn';
        if (serpUrl) serpUrl.innerText = `https://${domain}/${slugVal === 'home' ? '' : slugVal}`;
        if (serpDesc) serpDesc.innerText = descVal || 'Nhập mô tả Meta Description (120–155 ký tự) để tăng tỷ lệ click từ Google Tìm Kiếm.';

        const titleCount = document.getElementById('seo-title-count');
        const descCount = document.getElementById('seo-desc-count');
        if (titleCount) titleCount.innerText = `${titleVal.length}/60 ký tự`;
        if (descCount) descCount.innerText = `${descVal.length}/160 ký tự`;

        // Check canvas DOM health (H1 count, images missing alt)
        const html = window.editor ? window.editor.getHtml() : '';
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const h1Count = doc.querySelectorAll('h1').length;
        const imgs = Array.from(doc.querySelectorAll('img'));
        const missingAltCount = imgs.filter(img => !(img.getAttribute('alt') || '').trim()).length;

        const checks = [
            { ok: titleVal.length >= 25 && titleVal.length <= 65, msg: `Meta Title đạt chuẩn (25–65 ký tự, hiện tại: ${titleVal.length})` },
            { ok: descVal.length >= 60 && descVal.length <= 165, msg: `Meta Description hấp dẫn (60–165 ký tự, hiện tại: ${descVal.length})` },
            { ok: h1Count === 1, msg: h1Count === 1 ? 'Có đúng 1 thẻ tiêu đề chính H1' : `Cảnh báo: Hiện có ${h1Count} thẻ H1 (nên có đúng 1 H1)` },
            { ok: missingAltCount === 0, msg: missingAltCount === 0 ? 'Tất cả hình ảnh đều có mô tả ALT' : `${missingAltCount} ảnh chưa có thẻ ALT (hệ thống sẽ tự bổ sung khi xuất bản)` },
        ];

        const checklist = document.getElementById('seo-audit-checklist');
        if (checklist) {
            checklist.innerHTML = checks.map(c => `
                <div style="display:flex;align-items:flex-start;gap:6px;font-size:0.73rem;color:${c.ok ? '#065f46' : '#b45309'};background:${c.ok ? '#ecfdf5' : '#fffbeb'};border:1px solid ${c.ok ? '#a7f3d0' : '#fde68a'};padding:6px 8px;border-radius:6px;">
                    <span>${c.ok ? '✅' : '⚠️'}</span>
                    <span>${c.msg}</span>
                </div>
            `).join('');
        }
    }

    window.savePageSeoAndSettings = async function () {
        const ctx = getCtx();
        const pageTitle = document.getElementById('seo-page-title')?.value || ctx.pageTitle;
        const pageSlug = document.getElementById('seo-page-slug')?.value || ctx.pageSlug;
        const metaTitle = document.getElementById('seo-meta-title')?.value || '';
        const metaDesc = document.getElementById('seo-meta-desc')?.value || '';
        const ogImg = document.getElementById('seo-og-image')?.value || '';
        const noindex = !!document.getElementById('seo-page-noindex')?.checked;

        const faviconUrl = document.getElementById('seo-site-favicon')?.value || '';
        const customJsHead = document.getElementById('seo-site-ga4')?.value || '';

        try {
            const [resPage, resSite] = await Promise.all([
                fetch(`/api/builder/pages/${ctx.pageId}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
                    body: JSON.stringify({
                        title: pageTitle,
                        slug: pageSlug,
                        meta_title: metaTitle,
                        meta_description: metaDesc,
                        og_image_url: ogImg,
                        noindex: noindex,
                    }),
                }),
                fetch(`/api/builder/websites/${ctx.websiteId}/settings`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
                    body: JSON.stringify({
                        favicon_url: faviconUrl,
                        custom_js_head: customJsHead,
                    }),
                }),
            ]);

            if (resPage.ok && resSite.ok) {
                toast('✅ Đã lưu cấu hình SEO trang & Cài đặt Website!');
                updateSeoSerpAndScore();
            } else {
                const err = await resPage.json().catch(() => ({}));
                toast(err.message || 'Không thể lưu SEO. Vui lòng kiểm tra lại.', 'error');
            }
        } catch (e) {
            toast('Lỗi kết nối khi lưu SEO!', 'error');
        }
    };

    // =========================================================================
    // PAGE VERSION HISTORY & ROLLBACK
    // =========================================================================
    window.loadPageVersionHistory = async function () {
        const ctx = getCtx();
        const container = document.getElementById('pro-version-history-list');
        if (!container) return;
        container.innerHTML = '<div style="font-size:0.78rem;color:#64748b;padding:12px;">Đang tải lịch sử phiên bản...</div>';

        try {
            const res = await fetch(`/api/builder/pages/${ctx.pageId}/versions`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();
            const versions = data.data || [];

            if (versions.length === 0) {
                container.innerHTML = '<div style="font-size:0.78rem;color:#64748b;padding:14px;text-align:center;border:1px dashed #cbd5e1;border-radius:8px;">Chưa có mốc xuất bản nào. Nhấn <strong>Xuất Bản</strong> để tạo snapshot đầu tiên.</div>';
                return;
            }

            container.innerHTML = versions.map(v => `
                <div style="border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;background:#fff;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                    <div>
                        <div style="font-weight:700;font-size:0.78rem;color:#0f172a;">🏷️ ${v.version_tag}</div>
                        <div style="font-size:0.68rem;color:#64748b;margin-top:2px;">${v.created_at ? new Date(v.created_at).toLocaleString('vi-VN') : ''}</div>
                    </div>
                    <button type="button" onclick="restorePageVersion(${v.id}, '${v.version_tag}')" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:6px;padding:5px 9px;font-size:0.72rem;font-weight:700;cursor:pointer;">Khôi phục</button>
                </div>
            `).join('');
        } catch (e) {
            container.innerHTML = '<div style="color:#dc2626;font-size:0.78rem;">Lỗi tải lịch sử phiên bản.</div>';
        }
    };

    window.restorePageVersion = async function (versionId, tag) {
        const ctx = getCtx();
        if (!confirm(`Khôi phục bản nháp về mốc "${tag}"? Trang sẽ tải lại sau khi khôi phục.`)) return;
        try {
            const res = await fetch(`/api/builder/pages/${ctx.pageId}/versions/${versionId}/restore`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
            });
            if (res.ok) {
                toast('✅ Đã khôi phục phiên bản! Đang tải lại Editor...');
                setTimeout(() => window.location.reload(), 700);
            } else {
                toast('Không thể khôi phục phiên bản này.', 'error');
            }
        } catch (_) {
            toast('Lỗi kết nối khi khôi phục.', 'error');
        }
    };

    // =========================================================================
    // PAGE CRUD ACTIONS (Rename, Set Home, Duplicate, Delete)
    // =========================================================================
    window.renamePagePrompt = async function (pId, currentTitle) {
        const ctx = getCtx();
        const newTitle = prompt('Nhập tên trang mới:', currentTitle);
        if (!newTitle || newTitle.trim() === '' || newTitle.trim() === currentTitle) return;
        const res = await fetch(`/api/builder/pages/${pId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
            body: JSON.stringify({ title: newTitle.trim() }),
        });
        if (res.ok) window.location.reload();
        else toast('Không thể đổi tên trang.', 'error');
    };

    window.setHomePageAction = async function (pId) {
        const ctx = getCtx();
        const res = await fetch(`/api/builder/pages/${pId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
            body: JSON.stringify({ is_home: true }),
        });
        if (res.ok) window.location.reload();
        else toast('Không thể đặt trang chủ.', 'error');
    };

    window.duplicatePageAction = async function (pId) {
        const ctx = getCtx();
        const res = await fetch(`/api/builder/pages/${pId}/duplicate`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.data?.id) {
            window.location.href = `/builder/editor/${data.data.id}`;
        } else {
            toast(data.message || 'Không thể nhân bản trang.', 'error');
        }
    };

    window.deletePageAction = async function (pId, title) {
        const ctx = getCtx();
        if (!confirm(`Xóa trang "${title}"? Hành động này không thể hoàn tác.`)) return;
        const res = await fetch(`/api/builder/pages/${pId}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': ctx.csrfToken },
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok) {
            window.location.href = `/builder`;
        } else {
            toast(data.message || 'Không thể xóa trang.', 'error');
        }
    };

    function bootstrap() {
        registerProSections();
        initThemeAndTemplatesPane();
        updateSeoSerpAndScore();

        ['seo-page-title', 'seo-page-slug', 'seo-meta-title', 'seo-meta-desc', 'seo-og-image'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', updateSeoSerpAndScore);
        });

        if (window.editor) {
            window.editor.on('change:changesCount', () => {
                setTimeout(updateSeoSerpAndScore, 250);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => setTimeout(bootstrap, 150));
    } else {
        setTimeout(bootstrap, 150);
    }
})();
