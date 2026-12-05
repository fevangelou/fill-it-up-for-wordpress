/**
 * @version    2.0.0
 * @package    Fill It Up (for WordPress)
 * @author     Nuevvo Webware P.C. - https://nuevvo.com
 * @copyright  Copyright (c) 2010 - 2026 Nuevvo Webware P.C. All rights reserved.
 * @license    GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

(() => {
    'use strict';

    let generating = false;
    let startTime = 0;
    let timerInterval = null;

    const config = window.FillItUpConfig || {
        ajaxUrl: window.ajaxurl || '',
        nonce: '',
        strings: {},
    };

    window.addEventListener('beforeunload', (event) => {
        if (!generating) {
            return;
        }
        const message = config.strings.leaveWarning || 'Process has not completed!';
        event.preventDefault();
        event.returnValue = message;
        return message;
    });

    const formatDuration = (seconds) => {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    };

    const initSettingsPage = () => {
        const customField = document.getElementById('fillitup-custom-url-field');
        const radios = document.querySelectorAll('input[name="fillitup_image_source"]');
        if (!customField || radios.length === 0) {
            return;
        }

        const syncVisibility = () => {
            const selected = document.querySelector('input[name="fillitup_image_source"]:checked');
            const isCustom = selected && selected.value === 'custom_url';
            customField.style.opacity = isCustom ? '1' : '0.6';
        };

        radios.forEach((radio) => radio.addEventListener('change', syncVisibility));
        syncVisibility();
    };

    const initGeneratorPage = () => {
        const form = document.getElementById('fillitup-generate-form');
        const formContainer = document.getElementById('fillitup-form-container');
        const progressContainer = document.getElementById('fillitup-progress-container');
        const progressTrack = document.getElementById('fillitup-progress-track');
        const statusBar = document.getElementById('fillitup-status-bar');
        const percentageEl = document.getElementById('fillitup-percentage');
        const statusTextEl = document.getElementById('fillitup-status-text');
        const statCountEl = document.getElementById('fillitup-stat-count');
        const statElapsedEl = document.getElementById('fillitup-stat-elapsed');
        const statEtaEl = document.getElementById('fillitup-stat-eta');
        const logListEl = document.getElementById('fillitup-activity-log');
        const errorBannerEl = document.getElementById('fillitup-error-banner');
        const completedEl = document.getElementById('fillitup-completed-message');
        const startOverBtn = document.getElementById('fillitup-start-over-button');

        if (!form || !formContainer || !progressContainer) {
            return;
        }

        const totalInput = form.querySelector('input[name="total"]');
        const offsetInput = form.querySelector('input[name="offset"]');
        const definitionsInput = form.querySelector('input[name="definitions"]');

        const stopTimer = () => {
            if (timerInterval !== null) {
                window.clearInterval(timerInterval);
                timerInterval = null;
            }
        };

        const startTimer = () => {
            stopTimer();
            startTime = Date.now();
            statElapsedEl.textContent = '00:00';
            timerInterval = window.setInterval(() => {
                const elapsed = (Date.now() - startTime) / 1000;
                statElapsedEl.textContent = formatDuration(elapsed);
            }, 1000);
        };

        const appendLog = (title, metaText) => {
            const li = document.createElement('li');
            const titleSpan = document.createElement('span');
            titleSpan.className = 'fillitup-log-title';
            titleSpan.textContent = title;

            const metaSpan = document.createElement('span');
            metaSpan.className = 'fillitup-log-meta';
            metaSpan.textContent = metaText;

            li.appendChild(titleSpan);
            li.appendChild(metaSpan);
            logListEl.prepend(li);
        };

        const showError = (message) => {
            generating = false;
            stopTimer();
            errorBannerEl.textContent = `${config.strings.errorPrefix || 'Error:'} ${message}`;
            errorBannerEl.hidden = false;
        };

        const updateProgress = (completedCount, totalCount) => {
            const pct = Math.min(100, Math.round((completedCount / totalCount) * 100));
            percentageEl.textContent = `${pct}%`;
            statusBar.style.width = `${pct}%`;
            progressTrack.setAttribute('aria-valuenow', String(pct));
            statCountEl.textContent = `${completedCount} / ${totalCount}`;

            const elapsedSec = (Date.now() - startTime) / 1000;
            if (completedCount > 0 && completedCount < totalCount) {
                const avgPerItem = elapsedSec / completedCount;
                const remainingSec = avgPerItem * (totalCount - completedCount);
                statEtaEl.textContent = formatDuration(remainingSec);
            } else if (completedCount >= totalCount) {
                statEtaEl.textContent = '00:00';
            }
        };

        const generateNext = async () => {
            const formData = new FormData(form);
            formData.append('nonce', config.nonce);

            const total = parseInt(totalInput.value, 10);
            const currentOffset = parseInt(offsetInput.value, 10);

            if (currentOffset === 1 && parseInt(form.querySelector('input[name="users"]').value, 10) > 0) {
                statusTextEl.textContent = config.strings.generatingUsers || 'Creating categories & random users...';
            } else {
                statusTextEl.textContent = (config.strings.generatingItem || 'Generating item %1$d of %2$d...')
                    .replace('%1$d', String(currentOffset))
                    .replace('%2$d', String(total));
            }

            try {
                const response = await fetch(`${config.ajaxUrl}?action=fillitup&task=generate`, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                });

                const payload = await response.json();
                if (!response.ok || !payload.success) {
                    const msg = payload?.data?.message || response.statusText || 'Unknown error';
                    showError(msg);
                    return;
                }

                const data = payload.data;
                if (data.usersCreated > 0) {
                    appendLog(`Created ${data.usersCreated} user(s) with avatars`, 'Users');
                }

                const metaParts = [];
                if (data.category) {
                    metaParts.push(data.category);
                }
                if (data.hasThumbnail) {
                    metaParts.push('WebP');
                }
                appendLog(`#${data.offset}: ${data.postTitle}`, metaParts.join(' · '));

                updateProgress(data.offset, total);
                definitionsInput.value = JSON.stringify(data.definitions);
                offsetInput.value = String(data.offset + 1);

                if (data.offset >= total) {
                    generating = false;
                    stopTimer();
                    statusBar.classList.add('is-complete');
                    statusTextEl.textContent = (config.strings.completed || 'All %d items generated successfully.')
                        .replace('%d', String(total));
                    completedEl.hidden = false;
                } else {
                    await generateNext();
                }
            } catch (err) {
                showError(err instanceof Error ? err.message : String(err));
            }
        };

        if (startOverBtn) {
            startOverBtn.addEventListener('click', () => {
                progressContainer.hidden = true;
                formContainer.hidden = false;
                statusBar.style.width = '0%';
                statusBar.classList.remove('is-complete');
                percentageEl.textContent = '0%';
                statCountEl.textContent = '0 / 0';
                statElapsedEl.textContent = '00:00';
                statEtaEl.textContent = '--:--';
                logListEl.innerHTML = '';
                errorBannerEl.hidden = true;
                completedEl.hidden = true;
            });
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const total = parseInt(totalInput.value, 10);
            if (Number.isNaN(total) || total < 1) {
                window.alert(config.strings.invalidTotal || 'Invalid number of entries.');
                return;
            }

            generating = true;
            offsetInput.value = '1';
            logListEl.innerHTML = '';
            errorBannerEl.hidden = true;
            completedEl.hidden = true;
            statusBar.style.width = '0%';
            statusBar.classList.remove('is-complete');
            percentageEl.textContent = '0%';
            statCountEl.textContent = `0 / ${total}`;
            statEtaEl.textContent = '--:--';
            statusTextEl.textContent = config.strings.loadingDefinitions || 'Preparing sample data definitions...';

            formContainer.hidden = true;
            progressContainer.hidden = false;
            startTimer();

            try {
                const url = `${config.ajaxUrl}?action=fillitup&task=definitions&nonce=${encodeURIComponent(config.nonce)}`;
                const response = await fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                });

                const payload = await response.json();
                if (!response.ok || !payload.success) {
                    const msg = payload?.data?.message || response.statusText || 'Failed to load definitions';
                    showError(msg);
                    return;
                }

                definitionsInput.value = JSON.stringify(payload.data.definitions);
                await generateNext();
            } catch (err) {
                showError(err instanceof Error ? err.message : String(err));
            }
        });
    };

    const initDashboardCleanup = () => {
        const clearBtn = document.getElementById('fillitup-clear-btn');
        const feedbackEl = document.getElementById('fillitup-clear-feedback');
        if (!clearBtn || !feedbackEl) {
            return;
        }

        clearBtn.addEventListener('click', async () => {
            const confirmMsg = config.strings.confirmClear || 'Delete all Fill It Up generated content?';
            if (!window.confirm(confirmMsg)) {
                return;
            }

            clearBtn.disabled = true;
            clearBtn.textContent = config.strings.clearing || 'Clearing...';
            feedbackEl.hidden = true;
            feedbackEl.className = 'fillitup-alert';

            try {
                const body = new FormData();
                body.append('nonce', config.nonce);

                const response = await fetch(`${config.ajaxUrl}?action=fillitup&task=clear`, {
                    method: 'POST',
                    body,
                    credentials: 'same-origin',
                });

                const payload = await response.json();
                if (!response.ok || !payload.success) {
                    const msg = payload?.data?.message || response.statusText || 'Failed to clear content.';
                    feedbackEl.classList.add('fillitup-alert-error');
                    feedbackEl.textContent = msg;
                    feedbackEl.hidden = false;
                    clearBtn.disabled = false;
                    clearBtn.textContent = config.strings.clearButton || 'Clear All Generated Content';
                    return;
                }

                const d = payload.data;
                document.getElementById('fillitup-count-posts').textContent = '0';
                document.getElementById('fillitup-count-attachments').textContent = '0';
                document.getElementById('fillitup-count-terms').textContent = '0';
                document.getElementById('fillitup-count-users').textContent = '0';

                feedbackEl.classList.add('fillitup-alert-success');
                feedbackEl.textContent = `Cleared ${d.deletedPosts} post(s), ${d.deletedAttachments} media file(s), ${d.deletedTerms} term(s), and ${d.deletedUsers} user(s).`;
                feedbackEl.hidden = false;
                clearBtn.textContent = config.strings.clearButton || 'Clear All Generated Content';
            } catch (err) {
                feedbackEl.classList.add('fillitup-alert-error');
                feedbackEl.textContent = err instanceof Error ? err.message : String(err);
                feedbackEl.hidden = false;
                clearBtn.disabled = false;
                clearBtn.textContent = config.strings.clearButton || 'Clear All Generated Content';
            }
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initSettingsPage();
        initGeneratorPage();
        initDashboardCleanup();
    });
})();
