const NOTIFICATION_POLL_INTERVAL = 15000;

const FEATURE_LABELS = {
    raw_materials: 'Persediaan Bahan Baku',
    stock_transactions: 'Riwayat Perubahan Stok',
    purchase_requests: 'Pengajuan Pembelian Bahan',
    raw_material_damages: 'Bahan Baku Rusak',
    products: 'Data Produk Jadi',
    product_batches: 'Riwayat Hasil Produksi',
    product_damages: 'Produk Rusak',
    distributions: 'Pengiriman Produk',
    production: 'Rencana dan Proses Produksi',
    material_requirements: 'Kebutuhan Bahan Baku',
    quality_control: 'Quality Control',
    contacts: 'Daftar Kontak Petugas',
    other: 'Aktivitas Lainnya',
};

function formatNotificationBadge(count) {
    const total = Number(count) || 0;

    if (total <= 0) return '';

    return total > 99 ? '99+' : String(total);
}

function updateBadge(element, count) {
    if (!element) return;

    const text = formatNotificationBadge(count);

    element.textContent = text;
    element.hidden = !text;
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => {
        const entities = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        };

        return entities[character];
    });
}

function getFeatureLabel(feature) {
    return FEATURE_LABELS[feature] || 'Aktivitas Lainnya';
}

function renderNotificationList(notifications, total, indexUrl) {
    const list = document.querySelector('[data-notification-list]');
    const footer = document.querySelector('[data-notification-footer]');

    if (!list) return;

    if (!Array.isArray(notifications) || notifications.length === 0) {
        list.innerHTML = `
            <div class="notification-empty">
                <p class="notification-empty-title">
                    Tidak ada notifikasi baru
                </p>
                <p class="notification-empty-text">
                    Semua aktivitas terbaru sudah diperiksa.
                </p>
            </div>
        `;
    } else {
        list.innerHTML = notifications.map((notification) => `
            <a href="${escapeHtml(notification.open_url)}"
               class="notification-item">

                <div class="notification-icon">
                    <span aria-hidden="true">●</span>
                </div>

                <div class="notification-item-content">

                    <span class="notification-feature-label">
                        ${escapeHtml(getFeatureLabel(notification.feature))}
                    </span>

                    <p class="notification-item-title">
                        ${escapeHtml(notification.title)}
                    </p>

                    <p class="notification-item-message">
                        ${escapeHtml(notification.message)}
                    </p>

                    <p class="notification-item-time">
                        ${escapeHtml(notification.created_at)}
                    </p>

                </div>

                <span class="notification-unread-dot"></span>
            </a>
        `).join('');
    }

    if (!footer) return;

    if (total > notifications.length) {
        footer.innerHTML = `
            Menampilkan ${notifications.length} notifikasi terbaru dari
            ${total} yang belum dibaca.
            <a href="${escapeHtml(indexUrl)}">Lihat semua</a>
        `;
    } else if (total > 0) {
        footer.textContent =
            'Menampilkan notifikasi terbaru yang belum dibaca.';
    } else {
        footer.textContent =
            'Notifikasi baru akan muncul di sini.';
    }
}

async function refreshNotifications() {
    const wrapper = document.querySelector(
        '[data-notification-summary-url]'
    );

    if (!wrapper) return;

    const summaryUrl = wrapper.dataset.notificationSummaryUrl;
    const indexUrl = wrapper.dataset.notificationIndexUrl || '/notifications';

    if (!summaryUrl) return;

    try {
        const response = await fetch(summaryUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            cache: 'no-store',
        });

        if (!response.ok) return;

        const data = await response.json();
        const total = Number(data.total) || 0;
        const features = data.features || {};

        document.querySelectorAll('[data-notification-total]').forEach(
            (badge) => updateBadge(badge, total)
        );

        document.querySelectorAll('[data-notification-features]').forEach(
            (badge) => {
                const featureNames = badge.dataset.notificationFeatures
                    .split(',')
                    .map((feature) => feature.trim())
                    .filter(Boolean);

                const count = featureNames.reduce((sum, feature) => {
                    return sum + (Number(features[feature]) || 0);
                }, 0);

                updateBadge(badge, count);
            }
        );

        const countText = document.querySelector(
            '[data-notification-count-text]'
        );

        if (countText) {
            countText.textContent = `${total} notifikasi baru`;
        }

        const readAllButton = document.querySelector(
            '[data-notification-read-all]'
        );

        if (readAllButton) {
            readAllButton.disabled = total < 1;
        }

        renderNotificationList(
            data.notifications || [],
            total,
            indexUrl
        );

    } catch (error) {
        console.error('Gagal memperbarui notifikasi:', error);
    }
}

function startNotificationPolling() {
    refreshNotifications();

    window.setInterval(() => {
        if (!document.hidden) {
            refreshNotifications();
        }
    }, NOTIFICATION_POLL_INTERVAL);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startNotificationPolling);
} else {
    startNotificationPolling();
}
