jQuery(function ($) {
    lucide.createIcons();

    const mobile = matchMedia('(max-width: 959px)');
    const sidebar = $('#admin-sidebar')[0];
    const workspace = $('#admin-workspace')[0];
    const backdrop = $('#sidebar-backdrop')[0];
    const skipLink = $('.skip-link')[0];
    const toggle = $('#sidebar-toggle')[0];
    const drawerClose = $('#drawer-close')[0];
    const profile = $('#admin-profile')[0];
    let desktopExpanded = true;
    let drawerOpen = false;

    function updateNavigation() {
        const smallScreen = mobile.matches;
        const expanded = smallScreen ? drawerOpen : desktopExpanded;
        const modal = smallScreen && drawerOpen;

        document.body.classList.toggle('sidebar-collapsed', !smallScreen && !desktopExpanded);
        document.body.classList.toggle('drawer-open', modal);
        sidebar.inert = smallScreen && !drawerOpen;
        workspace.inert = modal;
        skipLink.inert = modal;
        backdrop.hidden = !modal;
        toggle.setAttribute('aria-expanded', String(expanded));

        if (modal) {
            sidebar.setAttribute('role', 'dialog');
            sidebar.setAttribute('aria-modal', 'true');
        } else {
            sidebar.removeAttribute('role');
            sidebar.removeAttribute('aria-modal');
        }
    }

    function closeDrawer() {
        drawerOpen = false;
        updateNavigation();
        toggle.focus();
    }

    $(toggle).on('click', function () {
        if (mobile.matches) {
            drawerOpen = true;
            profile.open = false;
            updateNavigation();
            revealActiveLink();
            drawerClose.focus();
        } else {
            desktopExpanded = !desktopExpanded;
            updateNavigation();
        }
    });

    $(sidebar).on('click', 'details > summary', function (event) {
        if (!mobile.matches && !desktopExpanded) {
            desktopExpanded = true;
            updateNavigation();
            if (this.parentElement.open) event.preventDefault();
        }
    });

    $(drawerClose).add(backdrop).on('click', closeDrawer);
    mobile.addEventListener('change', function () {
        const focusWasInSidebar = sidebar.contains(document.activeElement);
        const closeHadFocus = document.activeElement === drawerClose;
        drawerOpen = false;
        updateNavigation();
        if (closeHadFocus || (focusWasInSidebar && sidebar.inert)) toggle.focus();
    });

    $(document).on('click', function (event) {
        if (!profile.contains(event.target)) profile.open = false;
    });

    $(document).on('keydown', function (event) {
        if (drawerOpen && event.key === 'Tab') {
            const items = $(sidebar).find('a[href], button, summary').filter(':visible').not('details:not([open]) a');
            const edge = event.shiftKey ? items.last()[0] : items.first()[0];
            const end = event.shiftKey ? items.first()[0] : items.last()[0];
            if (document.activeElement === end) {
                event.preventDefault();
                edge.focus();
            }
        }

        if (event.key !== 'Escape') return;
        if (drawerOpen) {
            closeDrawer();
        } else if (profile.open) {
            profile.open = false;
            profile.querySelector('summary').focus();
        }
    });

    const $sidebarNav = $(sidebar).find('.sidebar-nav');
    const SIDEBAR_SCROLL_KEY = 'vip_admin_sidebar_scroll';

    function revealActiveLink() {
        if (!$sidebarNav.length) return;
        const navEl = $sidebarNav[0];
        const savedScroll = sessionStorage.getItem(SIDEBAR_SCROLL_KEY);
        if (savedScroll !== null) {
            navEl.scrollTop = parseInt(savedScroll, 10) || 0;
            return;
        }
        const active = sidebar.querySelector('[aria-current="page"]');
        if (active) {
            navEl.scrollTop = Math.max(0, active.offsetTop - navEl.clientHeight / 2);
        }
    }

    if ($sidebarNav.length) {
        $sidebarNav.on('click', 'a', function () {
            sessionStorage.setItem(SIDEBAR_SCROLL_KEY, String($sidebarNav[0].scrollTop));
        });
    }

    updateNavigation();
    if (!mobile.matches) revealActiveLink();

    // Register once, including after switching viewport or toggling the sidebar.
    $(document).on('change', '[data-pagination-form] [data-auto-submit]', function () {
        const form = this.form;
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            $(form).trigger('submit');
        }
    });

    // Live image picker preview & remove button
    $(document).on('change', '[data-image-select]', function () {
        const $picker = $(this).closest('[data-image-picker]');
        const $selected = $(this).find('option:selected');
        const preview = $selected.attr('data-preview') || '';
        const $img = $picker.find('[data-image-preview]');
        const $empty = $picker.find('[data-image-empty]');
        const $clear = $picker.find('[data-image-clear]');
        if (preview) {
            $img.attr('src', preview).prop('hidden', false);
            $empty.prop('hidden', true);
            $clear.prop('hidden', false);
        } else {
            $img.attr('src', '').prop('hidden', true);
            $empty.prop('hidden', false);
            $clear.prop('hidden', true);
        }
        // Also sync any dedicated brand/favicon preview targets
        const syncTarget = $(this).attr('data-sync-preview');
        if (syncTarget) {
            $(syncTarget).each(function () {
                if (preview) {
                    $(this).attr('src', preview).prop('hidden', false);
                } else {
                    $(this).attr('src', '').prop('hidden', true);
                }
            });
        }
    });

    $(document).on('click', '[data-image-clear]', function () {
        const $picker = $(this).closest('[data-image-picker]');
        $picker.find('[data-image-select]').val('').trigger('change');
    });

    // Auto-fill country name & dial code when selecting a country
    $(document).on('change', '[data-country-select]', function () {
        const $opt = $(this).find('option:selected');
        const name = $opt.attr('data-name') || '';
        const dial = $opt.attr('data-dial') || '';
        if (name) { $('[data-country-name]').val(name); }
        if (dial) { $('[data-country-dial]').val(dial); }
    });

    // Show/hide password toggle
    $(document).on('click', '[data-toggle-password]', function () {
        const $btn = $(this);
        const $input = $($btn.attr('data-toggle-password'));
        if (!$input.length) return;
        const show = $input.attr('type') === 'password';
        $input.attr('type', show ? 'text' : 'password');
        $btn.attr('aria-pressed', String(show)).attr('aria-label', show ? 'Hide password' : 'Show password');
        $btn.html('<i data-lucide="' + (show ? 'eye-off' : 'eye') + '" aria-hidden="true"></i>');
        if (window.lucide) { lucide.createIcons(); }
    });

    // Visual Lucide icon picker
    $(document).on('click', '[data-icon-choice]', function () {
        const iconName = $(this).attr('data-icon-choice');
        const $picker = $(this).closest('[data-icon-picker]');
        $picker.find('[data-icon-input]').val(iconName).trigger('input');
        $picker.find('[data-icon-choice]').removeClass('is-selected').attr('aria-pressed', 'false');
        $(this).addClass('is-selected').attr('aria-pressed', 'true');
        const $badge = $picker.find('[data-icon-current]');
        $badge.html('<i data-lucide="' + iconName + '" aria-hidden="true"></i>');
        if (window.lucide) { lucide.createIcons(); }
    });

    // Unsaved changes indicator
    let formDirty = false;
    $('form[data-track-dirty]').on('input change', 'input, select, textarea', function () {
        formDirty = true;
        $('[data-unsaved-badge]').prop('hidden', false);
    }).on('submit', function () {
        formDirty = false;
    });

    $(window).on('beforeunload', function () {
        if (formDirty) {
            return 'You have unsaved changes.';
        }
    });

    // Client-side quick filter for links & catalog lists (supports <li> and <tr>)
    $(document).on('input', '[data-filter-list]', function () {
        const term = $.trim($(this).val()).toLowerCase();
        const target = $(this).attr('data-filter-list');
        $(target).children('li, tr').each(function () {
            const text = ($(this).attr('data-filter-text') || $(this).text()).toLowerCase();
            $(this).prop('hidden', term !== '' && text.indexOf(term) === -1);
        });
    });

    // Real-time unsaved content preview inside Website Management iframe
    const $pageForm = $('#page-editor-form');
    const previewFrame = $('#page-preview-frame')[0];
    if ($pageForm.length && previewFrame) {
        const bindings = {};
        let frameDoc = null;
        let previewScope = null;
        let targetSectionEl = null;

        function stripQuery(url) {
            return (url || '').split('?')[0].replace(/^\.\.\//, '');
        }

        function collectTextNodes(root) {
            const list = [];
            const walker = frameDoc.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
                acceptNode: function (node) {
                    const tag = node.parentNode && node.parentNode.nodeName;
                    if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT') {
                        return NodeFilter.FILTER_REJECT;
                    }
                    return $.trim(node.nodeValue) !== '' ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_SKIP;
                }
            });
            let cur;
            while ((cur = walker.nextNode())) {
                list.push({ node: cur, initial: $.trim(cur.nodeValue) });
            }
            return list;
        }

        function applyFieldToPreview($field) {
            const name = $field.attr('name');
            if (!name || !frameDoc) return;

            if (name === 'is_active' && targetSectionEl) {
                targetSectionEl.style.opacity = $field.val() === '0' ? '0.35' : '';
                return;
            }

            const binding = bindings[name];
            if (!binding) return;

            if (binding.type === 'img') {
                const src = $field.find('option:selected').attr('data-preview') || '';
                if (src) {
                    binding.nodes.forEach(function (img) { img.src = src; });
                }
            } else if (binding.type === 'text') {
                const val = $field.val();
                binding.nodes.forEach(function (node) { node.nodeValue = val; });
            }
        }

        function indexPreviewDom() {
            try {
                frameDoc = previewFrame.contentDocument || (previewFrame.contentWindow && previewFrame.contentWindow.document);
                if (!frameDoc || !frameDoc.body) return;

                const hash = (previewFrame.getAttribute('src') || '').split('#')[1] || '';
                previewScope = (hash && frameDoc.getElementById(hash)) || frameDoc.body;

                const textNodes = collectTextNodes(previewScope);
                const imgNodes = Array.prototype.slice.call(previewScope.querySelectorAll('img'));

                $pageForm.find('input[name], select[name], textarea[name]').each(function () {
                    const $el = $(this);
                    const name = $el.attr('name');
                    if (!name || name === 'csrf' || name === 'is_active' || name === 'sort_order') return;

                    if ($el.is('[data-image-select]')) {
                        const initialPreview = stripQuery($el.find('option[selected]').attr('data-preview') || $el.find('option:selected').attr('data-preview') || '');
                        if (initialPreview) {
                            const matchedImgs = imgNodes.filter(function (img) {
                                const imgSrc = stripQuery(img.getAttribute('src') || '');
                                return imgSrc !== '' && (imgSrc.indexOf(initialPreview) !== -1 || initialPreview.indexOf(imgSrc) !== -1);
                            });
                            if (matchedImgs.length) {
                                bindings[name] = { type: 'img', nodes: matchedImgs };
                            }
                        }
                    } else {
                        const initialVal = $.trim(this.defaultValue !== undefined ? this.defaultValue : $el.val());
                        if (initialVal !== '') {
                            const matchedText = [];
                            textNodes.forEach(function (item) {
                                if (item.initial === initialVal) {
                                    matchedText.push(item.node);
                                }
                            });
                            if (matchedText.length) {
                                bindings[name] = { type: 'text', nodes: matchedText };
                            }
                        }
                    }
                    applyFieldToPreview($el);
                });

                // Scroll the edited section into view inside the iframe and track its <section>
                const priorityKeys = ['heading_1', 'kicker_1', 'text_1', 'copy_1'];
                let anchorNode = null;
                for (let i = 0; i < priorityKeys.length; i++) {
                    if (bindings[priorityKeys[i]] && bindings[priorityKeys[i]].nodes.length) {
                        anchorNode = bindings[priorityKeys[i]].nodes[0];
                        break;
                    }
                }
                if (!anchorNode) {
                    const firstKey = Object.keys(bindings)[0];
                    if (firstKey && bindings[firstKey].nodes.length) {
                        anchorNode = bindings[firstKey].nodes[0];
                    }
                }
                if (anchorNode) {
                    const anchorEl = anchorNode.nodeType === 3 ? anchorNode.parentElement : anchorNode;
                    if (anchorEl) {
                        targetSectionEl = (previewScope !== frameDoc.body ? previewScope : anchorEl.closest('section')) || anchorEl;
                        if (!hash && previewFrame.contentWindow) {
                            const frameWin = previewFrame.contentWindow;
                            const rect = targetSectionEl.getBoundingClientRect();
                            const targetTop = Math.max(0, (frameWin.pageYOffset || frameDoc.documentElement.scrollTop || 0) + rect.top - 24);
                            frameWin.scrollTo(0, targetTop);
                        }
                        applyFieldToPreview($pageForm.find('[name="is_active"]'));
                    }
                } else if (previewScope !== frameDoc.body) {
                    targetSectionEl = previewScope;
                    applyFieldToPreview($pageForm.find('[name="is_active"]'));
                }
            } catch (e) {
                // Ignore cross-origin or incomplete iframe states safely
            }
        }

        $(previewFrame).on('load', indexPreviewDom);
        if (previewFrame.contentDocument && previewFrame.contentDocument.readyState === 'complete') {
            indexPreviewDom();
        }

        $pageForm.on('input change', 'input, select, textarea', function () {
            $('[data-preview-status]').text('Unsaved preview').removeClass('badge-muted').addClass('badge-warning');
            applyFieldToPreview($(this));
        });
    }
});
