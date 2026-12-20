document.addEventListener('DOMContentLoaded', () => {
    // Live telemetry clock in topbar
    const clockEl = document.getElementById('vkTelemetryClock');
    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('en-IN', {
                timeZone: 'Asia/Kolkata',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            });
        };
        updateClock();
        setInterval(updateClock, 1000);
    }

    // Smooth numeric count-up on KPI counters
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const countUpElements = document.querySelectorAll('[data-countup]');
    if (!reducedMotion && countUpElements.length > 0) {
        countUpElements.forEach((el) => {
            const raw = el.getAttribute('data-countup') || '0';
            const isFloat = raw.includes('.');
            const target = parseFloat(raw);
            if (!Number.isFinite(target) || target <= 0) {
                return;
            }

            const duration = 520;
            const start = performance.now();

            const step = (timestamp) => {
                const progress = Math.min((timestamp - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = target * eased;
                el.textContent = isFloat ? current.toFixed(1) : Math.round(current).toString();
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = isFloat ? target.toFixed(1) : target.toString();
                }
            };

            requestAnimationFrame(step);
        });
    }

    // Live profile photo preview on volunteer create/edit/apply forms
    const photoInput = document.getElementById('profile_photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoFallback = document.getElementById('photoFallback');
    const removePhotoCheckbox = document.getElementById('remove_photo');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];

            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();
            reader.onload = (loadEvent) => {
                photoPreview.src = loadEvent.target.result;
                photoPreview.classList.remove('d-none');

                if (photoFallback) {
                    photoFallback.classList.add('d-none');
                }

                if (removePhotoCheckbox) {
                    removePhotoCheckbox.checked = false;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // Clickable suggested skill chips synchronized with #skills or #required_skills
    const skillsInput = document.getElementById('skills') || document.getElementById('required_skills');
    const skillChips = document.querySelectorAll('.vk-skill-chip');

    if (skillsInput && skillChips.length > 0) {
        const parseSkills = (value) =>
            value
                .split(',')
                .map((item) => item.trim())
                .filter(Boolean);

        const syncChipHighlights = () => {
            const currentLower = parseSkills(skillsInput.value).map((item) => item.toLowerCase());
            skillChips.forEach((chip) => {
                const chipSkill = (chip.dataset.skill || '').trim();
                chip.classList.toggle('active', currentLower.includes(chipSkill.toLowerCase()));
            });
        };

        skillChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const targetSkill = (chip.dataset.skill || '').trim();
                if (!targetSkill) {
                    return;
                }

                const existing = parseSkills(skillsInput.value);
                const index = existing.findIndex(
                    (item) => item.toLowerCase() === targetSkill.toLowerCase()
                );

                if (index >= 0) {
                    existing.splice(index, 1);
                } else {
                    existing.push(targetSkill);
                }

                skillsInput.value = existing.join(', ');
                syncChipHighlights();
            });
        });

        skillsInput.addEventListener('input', syncChipHighlights);
        syncChipHighlights();
    }

    // Reusable delete confirmation modal (supports volunteers, events, users)
    const deleteModalEl = document.getElementById('deleteVolunteerModal');
    const deleteForm = document.getElementById('deleteVolunteerForm');
    const deleteNameEl = document.getElementById('deleteVolunteerName');
    const deleteCodeEl = document.getElementById('deleteVolunteerCode');

    if (deleteModalEl && deleteForm) {
        deleteModalEl.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }

            deleteForm.action = trigger.getAttribute('data-delete-url') || '';
            if (deleteNameEl) {
                deleteNameEl.textContent = trigger.getAttribute('data-volunteer-name') || 'this record';
            }
            if (deleteCodeEl) {
                const code = trigger.getAttribute('data-volunteer-code') || '';
                deleteCodeEl.textContent = code;
                deleteCodeEl.classList.toggle('d-none', code === '');
            }
        });
    }

    // Password visibility toggle on login screen
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            }
        });
    }

    // Client-side SVG QR code generation for volunteer digital ID badges
    if (typeof window.qrcode === 'function') {
        document.querySelectorAll('[data-qr-text]').forEach((container) => {
            const text = container.getAttribute('data-qr-text') || '';
            if (!text) {
                return;
            }

            try {
                const qr = window.qrcode(0, 'M');
                qr.addData(text);
                qr.make();
                container.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0 });
            } catch (error) {
                // Keep text fallback if QR rendering fails
            }
        });
    }

    // Bulk Selection & Action Bar on Volunteer Directory
    const bindBulkCheckboxes = () => {
        const selectAll = document.getElementById('selectAllVolunteers');
        const rowCheckboxes = Array.from(document.querySelectorAll('.volunteer-row-checkbox'));
        const bulkBar = document.getElementById('bulkActionBar');
        const selectedCount = document.getElementById('selectedCountBadge');
        const bulkIdsContainer = document.getElementById('bulkIdsInputs');

        const syncBulkState = () => {
            const checked = rowCheckboxes.filter((cb) => cb.checked);
            if (bulkBar && selectedCount) {
                bulkBar.classList.toggle('d-none', checked.length === 0);
                selectedCount.textContent = checked.length.toString();
            }

            if (bulkIdsContainer) {
                bulkIdsContainer.innerHTML = '';
                checked.forEach((cb) => {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'volunteer_ids[]';
                    hidden.value = cb.value;
                    bulkIdsContainer.appendChild(hidden);
                });
            }

            if (selectAll && rowCheckboxes.length > 0) {
                selectAll.checked = checked.length === rowCheckboxes.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < rowCheckboxes.length;
            }
        };

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                rowCheckboxes.forEach((cb) => {
                    cb.checked = selectAll.checked;
                });
                syncBulkState();
            });
        }

        rowCheckboxes.forEach((cb) => cb.addEventListener('change', syncBulkState));
        syncBulkState();
    };

    bindBulkCheckboxes();

    const bulkForm = document.getElementById('bulkActionForm');
    const bulkActionSelect = document.getElementById('bulkActionSelect');
    if (bulkForm && bulkActionSelect) {
        bulkForm.addEventListener('submit', (event) => {
            if (bulkActionSelect.value === 'delete') {
                if (!window.confirm('Are you sure you want to permanently delete the selected volunteers?')) {
                    event.preventDefault();
                }
            }
        });
    }

    // Live Instant Search & Filter AJAX on Volunteer Directory
    const filterForm = document.getElementById('volunteerFilterForm');
    const tableContainer = document.getElementById('volunteerTableContainer');

    if (filterForm && tableContainer) {
        let debounceTimer = null;
        const matchCountEl = document.getElementById('volunteerMatchCount');
        const exportBtn = document.getElementById('exportCsvBtn');
        const printBtn = document.getElementById('printRosterBtn');

        const fetchVolunteers = async (targetUrl = null) => {
            const params = new URLSearchParams(new FormData(filterForm));
            for (const [k, v] of Array.from(params.entries())) {
                if (!v.trim()) {
                    params.delete(k);
                }
            }

            const baseAction = filterForm.getAttribute('action') || window.location.pathname;
            const browserUrl = targetUrl || (params.toString() ? `${baseAction}?${params.toString()}` : baseAction);
            const ajaxUrl = browserUrl + (browserUrl.includes('?') ? '&partial=1' : '?partial=1');

            tableContainer.style.opacity = '0.6';

            try {
                const response = await fetch(ajaxUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();
                tableContainer.innerHTML = payload.html;

                if (matchCountEl && typeof payload.total !== 'undefined') {
                    matchCountEl.textContent = payload.total;
                }
                if (exportBtn && payload.export_url) {
                    exportBtn.href = payload.export_url;
                }
                if (printBtn && payload.print_url) {
                    printBtn.href = payload.print_url;
                }

                window.history.replaceState({}, '', browserUrl);
                bindBulkCheckboxes();
            } finally {
                tableContainer.style.opacity = '1';
            }
        };

        const searchInput = filterForm.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchVolunteers(), 280);
            });
        }

        filterForm.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => fetchVolunteers());
        });

        tableContainer.addEventListener('click', (event) => {
            const pageLink = event.target.closest('.pagination a');
            if (pageLink && pageLink.href) {
                event.preventDefault();
                fetchVolunteers(pageLink.href);
            }
        });
    }

    // Interactive futuristic particle constellation on Auth / Public Portal screens
    const authCanvas = document.getElementById('vkAuthParticles');
    if (authCanvas && !reducedMotion) {
        const ctx = authCanvas.getContext('2d');
        const nodes = [];
        const nodeCount = 44;
        const pointer = { x: -9999, y: -9999 };

        const resizeCanvas = () => {
            authCanvas.width = window.innerWidth;
            authCanvas.height = window.innerHeight;
        };

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);
        window.addEventListener('mousemove', (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
        });

        for (let i = 0; i < nodeCount; i++) {
            nodes.push({
                x: Math.random() * authCanvas.width,
                y: Math.random() * authCanvas.height,
                vx: (Math.random() - 0.5) * 0.48,
                vy: (Math.random() - 0.5) * 0.48,
                r: Math.random() * 1.8 + 1,
            });
        }

        const renderParticles = () => {
            ctx.clearRect(0, 0, authCanvas.width, authCanvas.height);

            for (let i = 0; i < nodes.length; i++) {
                const a = nodes[i];
                a.x += a.vx;
                a.y += a.vy;

                if (a.x < 0 || a.x > authCanvas.width) a.vx *= -1;
                if (a.y < 0 || a.y > authCanvas.height) a.vy *= -1;

                ctx.beginPath();
                ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(34, 211, 238, 0.55)';
                ctx.fill();

                for (let j = i + 1; j < nodes.length; j++) {
                    const b = nodes[j];
                    const dx = a.x - b.x;
                    const dy = a.y - b.y;
                    const dist = Math.hypot(dx, dy);

                    if (dist < 130) {
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.strokeStyle = `rgba(34, 211, 238, ${(1 - dist / 130) * 0.18})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }

                const pdx = a.x - pointer.x;
                const pdy = a.y - pointer.y;
                const pdist = Math.hypot(pdx, pdy);
                if (pdist < 150) {
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(pointer.x, pointer.y);
                    ctx.strokeStyle = `rgba(16, 185, 129, ${(1 - pdist / 150) * 0.28})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }

            requestAnimationFrame(renderParticles);
        };

        requestAnimationFrame(renderParticles);
    }

    // Login button submit feedback animation
    const loginForm = document.getElementById('vkLoginForm');
    const loginSubmitBtn = document.getElementById('vkLoginSubmitBtn');
    if (loginForm && loginSubmitBtn) {
        loginForm.addEventListener('submit', () => {
            loginSubmitBtn.disabled = true;
            loginSubmitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i>Authenticating...';
        });
    }
});
