<?php
declare(strict_types=1);

function render_ad_head_scripts(): string
{
    $requireConsent = get_setting('privacy_require_consent_for_ads', '0') === '1';
    if ($requireConsent && !has_consent_for('advertising')) {
        return '';
    }
    $out = [];
    if (get_setting('adsense_enabled', '0') === '1') {
        $pubId = trim(get_setting('adsense_client_id', ''));
        if ($pubId !== '') {
            $out[] = '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . e($pubId) . '" crossorigin="anonymous"></script>';
        }
        $extraAdsense = trim(get_setting('adsense_head_code', ''));
        if ($extraAdsense !== '') {
            $out[] = $extraAdsense;
        }
    }
    $adsterraHead = trim(get_setting('adsterra_head_code', ''));
    if ($adsterraHead !== '') {
        $out[] = $adsterraHead;
    }
    return implode("
  ", $out);
}

function get_ad_slot(string $slotKey): ?array
{
    static $slots = null;
    if ($slots === null) {
        $slots = [];
        try {
            $stmt = db()->query('SELECT * FROM ad_slots');
            foreach ($stmt->fetchAll() as $row) {
                $slots[$row['slot_key']] = $row;
            }
        } catch (Throwable $e) {
            return null;
        }
    }
    return $slots[$slotKey] ?? null;
}

function render_ad_slot(string $slotKey, string $currentPage = 'home'): string
{
    $slot = get_ad_slot($slotKey);
    if (!$slot || (int)$slot['is_active'] !== 1 || trim((string)$slot['ad_code']) === '') {
        return '';
    }

    $requireConsent = get_setting('privacy_require_consent_for_ads', '0') === '1';
    if ($requireConsent && !has_consent_for('advertising')) {
        return '';
    }

    $pages = array_map('trim', explode(',', (string)$slot['page_visibility']));
    if (!in_array('all', $pages, true) && !in_array($currentPage, $pages, true)) {
        return '';
    }

    $device = detect_device_type();
    if ($device === 'mobile' && (int)$slot['show_mobile'] !== 1) {
        return '';
    }
    if ($device !== 'mobile' && (int)$slot['show_desktop'] !== 1) {
        return '';
    }

    try {
        db()->prepare('UPDATE ad_slots SET impressions_count = impressions_count + 1 WHERE id = ?')->execute([$slot['id']]);
        db()->prepare('INSERT INTO analytics (stat_date, ad_impressions) VALUES (?, 1) ON DUPLICATE KEY UPDATE ad_impressions = ad_impressions + 1')->execute([date('Y-m-d')]);
    } catch (Throwable $e) {
        // Non-blocking
    }

    $label = trim((string)($slot['ad_label'] ?? ''));
    $network = $slot['ad_network'] ?? 'adsterra';
    $html = '<div class="ad-slot-container ad-net-' . e($network) . ' ad-slot-' . e($slotKey) . '" data-ad-slot="' . e($slotKey) . '">';
    if ($label !== '') {
        $html .= '<span class="ad-slot-label">' . e($label) . '</span>';
    }
    $html .= '<div class="ad-slot-inner">' . $slot['ad_code'] . '</div>';
    $html .= '</div>';
    return $html;
}
