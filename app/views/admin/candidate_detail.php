<?php
ob_start();
$pageTitle = e($candidate['full_name']) . " | Candidate Profile";
$viewTitle = $candidate['full_name'];

$profile = $candidate['profile'] ?? [];
$social = $profile['social'] ?? [];
$test = $candidate['test_attempt'] ?? null;
$docs = $candidate['documents'] ?? [];
$emergency = $candidate['emergency'] ?? [];
$education = $candidate['education'] ?? [];
$experience = $candidate['experience'] ?? [];
$bank = $candidate['bank'] ?? [];

function formatFileSize(?int $bytes): string {
    if (!$bytes || $bytes <= 0) return '0 KB';
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1) . ' MB';
    }
    return number_format($bytes / 1024, 0) . ' KB';
}
?>

<style>
    /* -------------------------------------------------------------
       5. CANDIDATE PROFILE PAGE STYLES
       ------------------------------------------------------------- */
    
    /* Header Card */
    .profile-header-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .profile-identity-group {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        min-width: 0;
        flex: 1;
    }

    .profile-avatar-large {
        width: 64px;
        height: 64px;
        border-radius: var(--r-full);
        background: var(--brand-soft);
        color: var(--brand);
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .profile-identity-details {
        min-width: 0;
        flex: 1;
    }

    .profile-name-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .profile-name {
        font-size: 24px;
        font-weight: 600;
        color: var(--text);
        letter-spacing: -0.02em;
        margin: 0;
        line-height: 1.2;
    }

    .chip-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        font-size: 12px;
        font-weight: 600;
        border-radius: var(--r-sm);
        background: var(--bg);
        color: var(--muted);
        border: 1px solid var(--line);
    }

    .profile-email-line {
        font-size: 14px;
        color: var(--text);
        overflow-wrap: anywhere;
        margin-bottom: 8px;
    }

    .profile-numbers-row {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .number-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--brand);
        text-decoration: none;
        white-space: nowrap;
    }

    .number-link:hover {
        text-decoration: underline;
    }

    /* Progress bar */
    .completion-bar-wrap {
        max-width: 280px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .completion-text {
        font-size: 12px;
        font-weight: 500;
        color: var(--muted);
    }

    .completion-progress {
        width: 100%;
        height: 4px;
        background: var(--line);
        border-radius: var(--r-full);
        overflow: hidden;
    }

    .completion-progress-fill {
        height: 100%;
        background: var(--brand);
        border-radius: var(--r-full);
        transition: width 0.3s ease;
    }

    /* Header Actions */
    .profile-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .btn-header-primary {
        height: 44px;
        padding: 0 18px;
        background: var(--brand);
        color: var(--surface);
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease;
        white-space: nowrap;
    }

    .btn-header-primary:hover {
        background: var(--brand-hover);
    }

    .dropdown-wrap {
        position: relative;
    }

    .btn-header-more {
        height: 44px;
        padding: 0 16px;
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-header-more:hover {
        background: var(--surface-2);
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        box-shadow: 0 8px 24px rgba(38, 51, 45, 0.1);
        min-width: 190px;
        z-index: 100;
        padding: 6px 0;
    }

    .dropdown-menu.show {
        display: block;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        font-size: 13.5px;
        color: var(--text);
        text-decoration: none;
        transition: background 0.15s ease;
    }

    .dropdown-item:hover {
        background: var(--surface-2);
    }

    /* Layout: 2 Columns on Desktop (2/3 + 1/3) */
    .profile-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Stacked Cards Styling: --r-lg, 24px padding, 1px --line border */
    .content-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        padding: 24px;
        margin-bottom: 24px;
    }

    .content-card-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text);
        margin: 0 0 20px 0;
        letter-spacing: -0.01em;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* 2-Column Grid for Personal Details */
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 24px;
    }

    @media (max-width: 640px) {
        .details-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .detail-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--muted);
        line-height: 1.2;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 500;
        color: var(--text);
        line-height: 1.3;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-reveal {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        background: var(--brand-soft);
        color: var(--brand);
        border: 1px solid transparent;
        border-radius: var(--r-sm);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-reveal:hover {
        background: var(--line);
    }

    .social-icons-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .social-link-icon {
        width: 32px;
        height: 32px;
        border-radius: var(--r-sm);
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--brand);
        text-decoration: none;
        transition: background 0.15s ease;
    }

    .social-link-icon:hover {
        background: var(--surface-2);
    }

    /* Documents List */
    .documents-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .document-card {
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        padding: 16px;
        background: var(--surface);
    }

    .doc-main-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .doc-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1;
    }

    .doc-thumb {
        width: 48px;
        height: 48px;
        border-radius: var(--r-sm);
        border: 1px solid var(--line);
        background: var(--bg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--brand);
        flex-shrink: 0;
        overflow: hidden;
    }

    .doc-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .doc-info {
        min-width: 0;
    }

    .doc-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 2px;
    }

    .doc-meta {
        font-size: 12.5px;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .doc-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .btn-doc-view {
        height: 34px;
        padding: 0 12px;
        background: var(--surface);
        color: var(--brand);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-doc-view:hover {
        background: var(--brand-soft);
        border-color: var(--brand);
    }

    .btn-doc-download {
        height: 34px;
        padding: 0 12px;
        background: var(--brand);
        color: var(--surface);
        border: none;
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-doc-download:hover {
        background: var(--brand-hover);
    }

    .doc-versions-row {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed var(--line);
        font-size: 12px;
        color: var(--muted);
    }

    .doc-version-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 4px 0;
    }

    /* Right Sticky Column */
    .sticky-right-col {
        position: sticky;
        top: 80px;
    }

    /* WhatsApp Button: outline button with small whatsapp icon, radius --r-md; no bright green square */
    .btn-whatsapp-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 18px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        color: var(--brand);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        width: 100%;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-whatsapp-outline:hover {
        background: var(--brand-soft);
        border-color: var(--brand);
    }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: var(--text);
        text-decoration: none;
        padding: 10px 14px;
        border-radius: var(--r-md);
        border: 1px solid var(--line);
        background: var(--bg);
        transition: background 0.15s ease;
    }

    .contact-item:hover {
        background: var(--surface-2);
    }

    .contact-item svg {
        color: var(--brand);
        flex-shrink: 0;
    }

    /* Aptitude Test Card */
    .score-display-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 8px;
    }

    .score-large {
        font-size: 28px;
        font-weight: 700;
        color: var(--brand);
        letter-spacing: -0.02em;
    }

    .score-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        font-size: 13px;
        margin-bottom: 16px;
        padding-top: 10px;
        border-top: 1px solid var(--line);
    }

    .btn-view-answers {
        color: var(--brand);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-view-answers:hover {
        text-decoration: underline;
    }

    .btn-create-test-link {
        height: 40px;
        width: 100%;
        background: var(--brand);
        color: var(--surface);
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-create-test-link:hover {
        background: var(--brand-hover);
    }

    /* Drawers (Slide-in Panels) */
    .drawer-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(38, 51, 45, 0.4);
        z-index: 150;
        backdrop-filter: blur(2px);
    }

    .drawer-overlay.active {
        display: block;
    }

    .drawer-panel {
        position: fixed;
        top: 0;
        right: -600px;
        width: 100%;
        max-width: 560px;
        height: 100vh;
        height: 100dvh;
        background: var(--surface);
        box-shadow: -8px 0 32px rgba(38, 51, 45, 0.15);
        z-index: 160;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .drawer-panel.open {
        transform: translateX(-600px);
    }

    .drawer-header {
        height: 64px;
        padding: 0 24px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .drawer-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text);
        margin: 0;
    }

    .drawer-close {
        background: transparent;
        border: none;
        color: var(--muted);
        cursor: pointer;
        padding: 6px;
        border-radius: var(--r-sm);
    }

    .drawer-close:hover {
        background: var(--surface-2);
        color: var(--text);
    }

    .drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
    }

    /* Answer Items in Drawer */
    .answer-item {
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        padding: 16px;
        margin-bottom: 14px;
        background: var(--surface);
    }

    .answer-q-text {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
    }

    .answer-row {
        font-size: 13px;
        margin-bottom: 4px;
        display: flex;
        align-items: flex-start;
        gap: 6px;
    }

    .ans-tag {
        font-weight: 600;
        min-width: 65px;
    }

    /* Page Actions / Soft Archive Bar */
    .page-actions-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        padding: 18px 24px;
        margin-top: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-archive {
        background: transparent;
        border: 1px solid var(--line);
        color: var(--danger);
        padding: 8px 16px;
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-archive:hover {
        background: var(--danger-soft);
        border-color: var(--danger);
    }

    .btn-restore {
        background: transparent;
        border: 1px solid var(--line);
        color: var(--brand);
        padding: 8px 16px;
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }

    .btn-restore:hover {
        background: var(--brand-soft);
    }

    /* Modal Overlay & Dialog Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(38, 51, 45, 0.45);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-dialog {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        box-shadow: 0 12px 36px rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        position: relative;
        z-index: 10;
        overflow: hidden;
        pointer-events: auto !important;
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px;
        border-bottom: 1px solid var(--line);
        flex-shrink: 0;
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }

    .modal-close-btn {
        background: transparent;
        border: none;
        color: var(--muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        border-radius: var(--r-sm);
        transition: color 0.15s ease;
    }

    .modal-close-btn:hover {
        color: var(--text);
        background: var(--surface-2);
    }

    .modal-body {
        padding: 24px;
        overflow-y: auto;
        max-height: calc(90vh - 140px);
    }

    .modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px 24px;
        border-top: 1px solid var(--line);
        background: var(--surface);
        flex-shrink: 0;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    @media (max-width: 600px) {
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }

    .form-input, .form-select, .form-textarea {
        width: 100%;
        height: 40px;
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        background: var(--bg);
        padding: 0 12px;
        font-size: 14px;
        color: var(--text);
        outline: none;
        transition: border-color 0.15s ease, background 0.15s ease;
        box-sizing: border-box;
    }

    .form-textarea {
        height: 72px;
        padding: 10px 12px;
        resize: vertical;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: var(--brand);
        background: var(--surface);
    }

    .btn-modal-cancel {
        height: 40px;
        padding: 0 16px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        color: var(--text);
        cursor: pointer;
    }

    .btn-modal-cancel:hover {
        background: var(--surface-2);
    }

    .btn-modal-save {
        height: 40px;
        padding: 0 20px;
        background: var(--brand);
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        color: var(--surface);
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-modal-save:hover {
        background: var(--brand-hover);
    }
</style>

<!-- 1. Header Card -->
<section class="profile-header-card" aria-label="Candidate Header Overview">
    <div class="profile-identity-group">
        <div class="profile-avatar-large" aria-hidden="true">
            <?= strtoupper(substr($candidate['full_name'], 0, 2)) ?>
        </div>
        <div class="profile-identity-details">
            <div class="profile-name-row">
                <h1 class="profile-name"><?= e($candidate['full_name']) ?></h1>
                <span class="chip-badge">ID #<?= sprintf('%04d', $candidate['id']) ?></span>
                <span class="chip-badge"><?= date('d M Y', strtotime($candidate['created_at'])) ?></span>
                <?php $jDate = $profile['joining_date'] ?? ($candidate['joining_date'] ?? null); ?>
                <?php if (!empty($jDate)): ?>
                    <span class="chip-badge" style="background: var(--surface-2); color: var(--text);">Joined: <?= date('d M Y', strtotime($jDate)) ?></span>
                <?php endif; ?>
                <?php if (!empty($candidate['is_guest'])): ?>
                    <span class="chip-badge" style="background: var(--brand-soft); color: var(--brand);">Guest</span>
                <?php endif; ?>
                <?php if (!empty($candidate['is_archived'])): ?>
                    <span class="chip-badge" style="background: var(--danger-soft); color: var(--danger);">Archived</span>
                <?php endif; ?>
                <?php if (!empty($profile['hrms_employee_code'])): ?>
                    <span class="chip-badge" style="background: #e6f4ea; color: #137333; font-weight: 600; border: 1px solid #ceead6;" title="Realty Smartz HRMS Employee ID">
                        <i class="fas fa-id-badge" style="margin-right: 4px;"></i> HRMS: <?= e($profile['hrms_employee_code']) ?>
                    </span>
                <?php elseif (!empty($profile['hrms_sync_status']) && $profile['hrms_sync_status'] === 'failed'): ?>
                    <span class="chip-badge" style="background: #fce8e6; color: #c5221f; border: 1px solid #fad2cf;" title="HRMS Sync Notice: <?= e($profile['hrms_sync_error'] ?? '') ?>">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 4px;"></i> HRMS Pending
                    </span>
                <?php endif; ?>
            </div>

            <!-- Email on its own line (overflow-wrap: anywhere) -->
            <div class="profile-email-line"><?= e($candidate['email']) ?></div>

            <!-- Mobile and WhatsApp as two clickable items that wrap cleanly -->
            <div class="profile-numbers-row">
                <a href="tel:<?= e($candidate['mobile'] ?? '') ?>" class="number-link" aria-label="Call <?= e($candidate['mobile'] ?? '') ?>">
                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-phone"></use></svg>
                    <span><?= e($candidate['mobile'] ?? '-') ?></span>
                </a>
                <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $candidate['whatsapp'] ?? ($candidate['mobile'] ?? '')) ?>" target="_blank" rel="noopener" class="number-link" aria-label="WhatsApp <?= e($candidate['whatsapp'] ?? ($candidate['mobile'] ?? '')) ?>">
                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
                    <span>WhatsApp</span>
                </a>
            </div>

            <!-- Thin progress bar: Profile 100% complete -->
            <?php $pct = (int)($profile['completion_percentage'] ?? (!empty($candidate['documents']) ? 100 : 50)); ?>
            <div class="completion-bar-wrap">
                <span class="completion-text">Profile <?= $pct ?>% complete</span>
                <div class="completion-progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="completion-progress-fill" style="width: <?= $pct ?>%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right of Header: Primary Download full file (PDF) + Secondary Dropdown More -->
    <div class="profile-header-actions">
        <?php if (empty($profile['hrms_employee_code'])): ?>
            <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/sync-hrms') ?>" method="POST" style="margin: 0; display: inline-flex;">
                <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
                <button type="submit" class="btn-header-more" style="background: var(--surface-2); border-color: var(--line); color: var(--brand);" title="Sync Candidate to Realty Smartz HRMS Portal">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                    <span>Sync to HRMS</span>
                </button>
            </form>
        <?php else: ?>
            <a href="https://rshrms.in" target="_blank" rel="noopener" class="btn-header-more" style="background: #f0fdf4; border-color: #bbf7d0; color: #15803d; text-decoration: none;" title="Open in Realty Smartz HRMS Portal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>HRMS: <?= e($profile['hrms_employee_code']) ?></span>
            </a>
        <?php endif; ?>

        <a href="<?= url('/admin/candidates/' . $candidate['id'] . '/export-full-pdf') ?>" class="btn-header-primary" aria-label="Download full file PDF">
            <svg width="16" height="16" aria-hidden="true"><use href="#icon-download"></use></svg>
            <span>Download full file (PDF)</span>
        </a>

        <div class="dropdown-wrap">
            <button type="button" class="btn-header-more" id="moreDropdownBtn" aria-label="More export options" onclick="toggleMoreMenu()">
                <span>More</span>
                <svg width="14" height="14" aria-hidden="true"><use href="#icon-chevron-down"></use></svg>
            </button>
            <div class="dropdown-menu" id="moreDropdownMenu">
                <a href="<?= url('/admin/candidates/' . $candidate['id'] . '/export-pdf') ?>" class="dropdown-item" aria-label="Download profile only PDF">
                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-file-text"></use></svg>
                    <span>Profile only (PDF)</span>
                </a>
                <a href="<?= url('/admin/candidates/' . $candidate['id'] . '/export-zip') ?>" class="dropdown-item" aria-label="Download documents ZIP">
                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-folder"></use></svg>
                    <span>Documents (ZIP)</span>
                </a>
                <a href="<?= url('/admin/candidates/' . $candidate['id'] . '/export-docx') ?>" class="dropdown-item" aria-label="Download profile DOCX">
                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-file"></use></svg>
                    <span>Profile (DOCX)</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Two-Column Layout (2/3 + 1/3) -->
<div class="profile-grid">
    
    <!-- LEFT COLUMN (2/3 width) -->
    <div class="left-col">
        
        <!-- Card 1: Personal Details -->
        <div class="content-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <h2 class="content-card-title" style="margin: 0;">Personal details</h2>
                <button type="button" class="btn-doc-view" onclick="openProfileEditModal()" aria-label="Edit candidate personal details">
                    <svg width="14" height="14" aria-hidden="true"><use href="#icon-edit"></use></svg>
                    <span>Edit details</span>
                </button>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Full legal name</span>
                    <span class="detail-value" id="profileFullNameVal"><?= e($candidate['full_name']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Father's name</span>
                    <span class="detail-value" id="profileFatherNameVal"><?= e($candidate['father_name'] ?? ($profile['father_name'] ?? '-')) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Joining date</span>
                    <span class="detail-value" id="profileJoiningDateVal">
                        <?= !empty($jDate) ? date('d M Y', strtotime($jDate)) : '<span style="color:var(--muted); font-style:italic;">Not set</span>' ?>
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Date of birth</span>
                    <span class="detail-value" id="profileDobVal"><?= !empty($profile['dob']) ? date('d M Y', strtotime($profile['dob'])) : '-' ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Gender</span>
                    <span class="detail-value" id="profileGenderVal"><?= !empty($profile['gender']) ? ucfirst($profile['gender']) : '-' ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">HRMS Employee Code</span>
                    <span class="detail-value">
                        <?php if (!empty($profile['hrms_employee_code'])): ?>
                            <span style="display: inline-flex; align-items: center; gap: 6px; color: #166534; font-weight: 700;">
                                <i class="fas fa-check-circle" style="color: #22c55e;"></i>
                                <?= e($profile['hrms_employee_code']) ?>
                                <?php if (!empty($profile['hrms_synced_at'])): ?>
                                    <small style="color: var(--muted); font-weight: normal; font-size: 11px;">(Synced <?= date('d M Y, h:i A', strtotime($profile['hrms_synced_at'])) ?>)</small>
                                <?php endif; ?>
                            </span>
                        <?php else: ?>
                            <span style="color: var(--muted); display: inline-flex; align-items: center; gap: 8px;">
                                Not synced
                                <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/sync-hrms') ?>" method="POST" style="display:inline; margin:0;">
                                    <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="btn-doc-view" style="padding: 2px 8px; font-size: 11px; cursor: pointer;">Sync now</button>
                                </form>
                            </span>
                        <?php endif; ?>
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value" style="overflow-wrap: anywhere;"><?= e($candidate['email']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Mobile</span>
                    <span class="detail-value"><?= e($candidate['mobile'] ?? '-') ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">WhatsApp</span>
                    <span class="detail-value"><?= e($candidate['whatsapp'] ?? ($candidate['mobile'] ?? '-')) ?></span>
                </div>

                <div class="detail-item" style="grid-column: 1 / -1;">
                    <span class="detail-label">Residential / Current Address</span>
                    <span class="detail-value" id="profileAddressVal"><?= e($profile['address'] ?? ($profile['current_address'] ?? ($profile['permanent_address'] ?? '-'))) ?></span>
                </div>

                <?php if (!empty($profile['permanent_address']) && $profile['permanent_address'] !== ($profile['address'] ?? ($profile['current_address'] ?? ''))): ?>
                    <div class="detail-item" style="grid-column: 1 / -1;">
                        <span class="detail-label">Permanent Address</span>
                        <span class="detail-value"><?= e($profile['permanent_address']) ?></span>
                    </div>
                <?php endif; ?>

                <div class="detail-item">
                    <span class="detail-label">City</span>
                    <span class="detail-value" id="profileCityVal"><?= e($profile['city'] ?? '-') ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">State</span>
                    <span class="detail-value" id="profileStateVal"><?= e($profile['state'] ?? '-') ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Pincode</span>
                    <span class="detail-value" id="profilePincodeVal"><?= e($profile['pincode'] ?? '-') ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Social links</span>
                    <div class="detail-value">
                        <div class="social-icons-row" id="profileSocialIconsRow">
                            <?php if (!empty($social['linkedin'])): ?>
                                <a href="<?= e($social['linkedin']) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="LinkedIn profile" title="LinkedIn">
                                <a href="<?= e(normalize_social_url('linkedin', $social['linkedin'])) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="LinkedIn profile" title="LinkedIn">
                                    <svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($social['instagram'])): ?>
                                <a href="<?= e($social['instagram']) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Instagram profile" title="Instagram">
                                <a href="<?= e(normalize_social_url('instagram', $social['instagram'])) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Instagram profile" title="Instagram">
                                    <svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($social['twitter'])): ?>
                                <a href="<?= e($social['twitter']) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Twitter profile" title="Twitter / X">
                                <a href="<?= e(normalize_social_url('twitter', $social['twitter'])) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Twitter profile" title="Twitter / X">
                                    <svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($social['facebook'])): ?>
                                <a href="<?= e($social['facebook']) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Facebook profile" title="Facebook">
                                <a href="<?= e(normalize_social_url('facebook', $social['facebook'])) ?>" target="_blank" rel="noopener" class="social-link-icon" aria-label="Facebook profile" title="Facebook">
                                    <svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg>
                                </a>
                            <?php endif; ?>
                            <?php if (empty($social['linkedin']) && empty($social['instagram']) && empty($social['twitter']) && empty($social['facebook'])): ?>
                                <span style="color: var(--muted);">-</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Aadhaar Masked with Permission-Checked Reveal -->
                <div class="detail-item">
                    <span class="detail-label">Aadhaar number</span>
                    <div class="detail-value">
                        <span id="aadhaarDisplayValue">
                            <?= !empty($profile['aadhaar_masked']) ? e($profile['aadhaar_masked']) : (!empty($profile['aadhaar_last4']) ? 'XXXX XXXX ' . e($profile['aadhaar_last4']) : '-') ?>
                        </span>
                        <?php if (!empty($profile['aadhaar_enc']) || !empty($profile['aadhaar_last4'])): ?>
                            <button type="button" class="btn-reveal" onclick="revealIdentity('aadhaar')" aria-label="Reveal Aadhaar number">Reveal</button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- PAN Masked with Permission-Checked Reveal -->
                <div class="detail-item">
                    <span class="detail-label">PAN number</span>
                    <div class="detail-value">
                        <span id="panDisplayValue">
                            <?= !empty($profile['pan_masked']) ? e($profile['pan_masked']) : (!empty($profile['pan_last4']) ? 'XXXXX' . e($profile['pan_last4']) : '-') ?>
                        </span>
                        <?php if (!empty($profile['pan_enc']) || !empty($profile['pan_last4'])): ?>
                            <button type="button" class="btn-reveal" onclick="revealIdentity('pan')" aria-label="Reveal PAN number">Reveal</button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Digital Signature -->
                <div class="detail-item" style="grid-column: 1 / -1;">
                    <span class="detail-label">Digital Signature &amp; Declaration</span>
                    <div class="detail-value" style="display:flex; align-items:center; gap:16px; margin-top:6px; flex-wrap:wrap;">
                        <?php if (($profile['signature_type'] ?? '') === 'drawn' && str_starts_with($profile['signature_data'] ?? '', 'data:image')): ?>
                            <img src="<?= e($profile['signature_data']) ?>" alt="Signature" style="max-height:48px; border:1px solid var(--line); border-radius:var(--r-sm); background:#fff; padding:4px 8px;">
                        <?php elseif (!empty($profile['signature_data'])): ?>
                            <span style="font-size:22px; font-weight:600; color:var(--brand);"><?= e($profile['signature_data']) ?></span>
                        <?php else: ?>
                            <span style="color:var(--muted); font-style:italic;">Not signed yet</span>
                        <?php endif; ?>
                        <?php if (!empty($profile['declaration_date'])): ?>
                            <span style="font-size:12px; color:var(--muted); background:var(--bg); padding:4px 10px; border-radius:var(--r-sm); border:1px solid var(--line);">
                                Verified on <?= date('d M Y, h:i A', strtotime($profile['declaration_date'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Emergency Contacts -->
        <div class="content-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <h2 class="content-card-title" style="margin: 0; display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" aria-hidden="true" style="color:var(--brand);"><use href="#icon-phone"></use></svg>
                    <span>Emergency contacts</span>
                </h2>
                <?php if (!empty($emergency['contact_name']) && !empty($emergency['mobile'])): ?>
                    <span class="chip-badge" style="background: var(--brand-soft); color: var(--brand);">Recorded</span>
                <?php else: ?>
                    <span class="chip-badge" style="background: var(--danger-soft); color: var(--danger);">Pending</span>
                <?php endif; ?>
            </div>

            <?php if (empty($emergency['contact_name']) && empty($emergency['mobile'])): ?>
                <div style="padding: 24px 16px; text-align: center; color: var(--muted); font-size: 13.5px;">
                    No emergency contact details recorded yet.
                </div>
            <?php else: ?>
                <div class="details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Primary Contact Person</span>
                        <span class="detail-value" style="font-weight: 600;" id="profileEmgNameVal"><?= e($emergency['contact_name'] ?? '-') ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Relationship</span>
                        <span class="detail-value" id="profileEmgRelVal"><?= e($emergency['relationship'] ?? '-') ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Primary Mobile</span>
                        <div class="detail-value">
                            <?php if (!empty($emergency['mobile'])): ?>
                                <a href="tel:<?= e($emergency['mobile']) ?>" class="number-link" id="profileEmgPhoneVal" aria-label="Call emergency contact">
                                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-phone"></use></svg>
                                    <span><?= e($emergency['mobile']) ?></span>
                                </a>
                                <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $emergency['mobile']) ?>" target="_blank" rel="noopener" class="number-link" style="margin-left: 10px;" aria-label="WhatsApp emergency contact">
                                    <svg width="15" height="15" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
                                    <span>WhatsApp</span>
                                </a>
                            <?php else: ?>
                                <span id="profileEmgPhoneVal">-</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($emergency['alternate_mobile'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Secondary / Alternate Contact</span>
                            <span class="detail-value"><?= e($emergency['alternate_mobile']) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($emergency['address'])): ?>
                        <div class="detail-item" style="grid-column: 1 / -1;">
                            <span class="detail-label">Emergency Residential Address</span>
                            <span class="detail-value"><?= e($emergency['address']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Card 3: Education & Academic Qualifications -->
        <?php if (!empty($education)): ?>
            <div class="content-card">
                <h2 class="content-card-title" style="margin-bottom: 18px;">
                    <span>Education &amp; Qualifications</span>
                    <span style="font-size: 13px; font-weight: 500; color: var(--muted);"><?= count($education) ?> qualification(s)</span>
                </h2>
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <?php foreach ($education as $edu): ?>
                        <div style="padding: 14px 18px; border: 1px solid var(--line); border-radius: var(--r-md); background: var(--bg);">
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <strong style="font-size: 14.5px; color: var(--text);"><?= e($edu['highest_qualification'] ?? $edu['degree'] ?? 'Degree') ?></strong>
                                <span class="chip-badge"><?= e($edu['year_of_passing'] ?? '-') ?></span>
                            </div>
                            <div style="font-size: 13.5px; color: var(--muted); margin-bottom: 4px;">
                                <?= e($edu['institute'] ?? $edu['college_name'] ?? '-') ?>
                            </div>
                            <?php if (!empty($edu['percentage']) || !empty($edu['cgpa'])): ?>
                                <div style="font-size: 12.5px; color: var(--brand); font-weight: 600;">
                                    Score: <?= e($edu['percentage'] ?? $edu['cgpa']) ?><?= !empty($edu['percentage']) && is_numeric($edu['percentage']) ? '%' : '' ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Card 4: Work Experience -->
        <?php if (!empty($experience)): ?>
            <div class="content-card">
                <h2 class="content-card-title" style="margin-bottom: 18px;">
                    <span>Work Experience</span>
                    <?php
                    $isAnyFresher = false;
                    foreach ($experience as $expCheck) {
                        if (!empty($expCheck['is_fresher'])) $isAnyFresher = true;
                    }
                    ?>
                    <?php if ($isAnyFresher): ?>
                        <span class="chip-badge" style="background: var(--brand-soft); color: var(--brand);">Fresher</span>
                    <?php else: ?>
                        <span class="chip-badge" style="background: var(--surface-2); color: var(--text);">Experienced</span>
                    <?php endif; ?>
                </h2>

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <?php foreach ($experience as $exp): ?>
                        <?php if (!empty($exp['is_fresher'])): ?>
                            <div style="padding: 16px; border: 1px dashed var(--line); border-radius: var(--r-md); background: var(--bg); text-align: center; color: var(--muted); font-size: 13.5px;">
                                Candidate registered as a Fresher with no prior corporate experience.
                            </div>
                        <?php else: ?>
                            <div style="padding: 14px 18px; border: 1px solid var(--line); border-radius: var(--r-md); background: var(--bg);">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                    <strong style="font-size: 14.5px; color: var(--text);"><?= e($exp['designation'] ?? '-') ?></strong>
                                    <span style="font-size: 12px; color: var(--muted);">
                                        <?= !empty($exp['joining_date']) ? date('M Y', strtotime($exp['joining_date'])) : '' ?>
                                        &ndash;
                                        <?= !empty($exp['last_working_date']) ? date('M Y', strtotime($exp['last_working_date'])) : 'Present' ?>
                                    </span>
                                </div>
                                <div style="font-size: 13.5px; color: var(--brand); font-weight: 500; margin-bottom: 6px;">
                                    <?= e($exp['company'] ?? '-') ?>
                                </div>
                                <?php if (!empty($exp['last_salary'])): ?>
                                    <div style="font-size: 12.5px; color: var(--muted);">
                                        Last CTC / Salary: <strong style="color:var(--text);"><?= e($exp['last_salary']) ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Card 5: Bank Details (Salary & Payroll) -->
        <?php if (!empty($bank['bank_name']) || !empty($bank['account_number']) || !empty($bank['account_number_decrypted'])): ?>
            <div class="content-card">
                <h2 class="content-card-title" style="margin-bottom: 18px;">
                    <span>Bank details (Payroll)</span>
                    <span class="chip-badge" style="background: var(--surface-2); color: var(--text);">Direct Deposit</span>
                </h2>
                <div class="details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Account Holder Name</span>
                        <span class="detail-value"><?= e($bank['account_holder_name'] ?? $candidate['full_name']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Bank Name</span>
                        <span class="detail-value"><?= e($bank['bank_name'] ?? '-') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Account Number</span>
                        <span class="detail-value">
                            <?php
                            $accRaw = $bank['account_number_decrypted'] ?? ($bank['account_number'] ?? '');
                            echo !empty($accRaw) ? ('•••• ' . substr($accRaw, -4)) : '-';
                            ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">IFSC Code</span>
                        <span class="detail-value" style="font-family: monospace; font-weight: 600;"><?= e($bank['ifsc_code'] ?? '-') ?></span>
                    </div>
                    <?php if (!empty($bank['branch_name'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Branch</span>
                            <span class="detail-value"><?= e($bank['branch_name']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Card 6: Documents (ALL uploaded documents in ONE list/grid) -->
        <div class="content-card">
            <h2 class="content-card-title" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div>
                    <span>Documents</span>
                    <span style="font-size: 13px; font-weight: 500; color: var(--muted); margin-left: 8px;"><?= count($docs) ?> uploaded</span>
                </div>
                <button type="button" class="btn-doc-view" style="background: var(--brand); color: #fff; border-color: var(--brand);" onclick="openUploadDocModal()">
                    <span>+ Upload New Document</span>
                </button>
            </h2>

            <?php if (empty($docs)): ?>
                <div style="padding: 32px 16px; text-align: center; color: var(--muted); font-size: 14px;">
                    No documents uploaded
                </div>
            <?php else: ?>
                <div class="documents-list">
                    <?php foreach ($docs as $doc): ?>
                        <?php
                        $docTypeTitle = ucwords(str_replace('_', ' ', $doc['document_type']));
                        $sizeBefore = formatFileSize($doc['file_size_before'] ?? null);
                        $sizeAfter = formatFileSize($doc['file_size_after'] ?? ($doc['file_size'] ?? null));
                        $isImage = str_starts_with($doc['mime_type'] ?? '', 'image/');
                        ?>
                        <div class="document-card">
                            <div class="doc-main-row">
                                <div class="doc-left">
                                    <div class="doc-thumb">
                                        <?php if ($isImage): ?>
                                            <img src="<?= url('/document/download/' . $doc['id']) ?>" alt="Thumbnail">
                                        <?php else: ?>
                                            <svg width="24" height="24" aria-hidden="true"><use href="#icon-file-text"></use></svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="doc-info">
                                        <div class="doc-title"><?= e($docTypeTitle) ?></div>
                                        <div class="doc-meta">
                                            <span><?= e($doc['original_name']) ?></span>
                                            <span>&bull;</span>
                                            <span><?= $sizeBefore ?> &rarr; <?= $sizeAfter ?></span>
                                            <span>&bull;</span>
                                            <span><?= date('d M Y', strtotime($doc['uploaded_at'])) ?></span>
                                            <span>&bull;</span>
                                            <span style="font-weight: 600;">v<?= (int)($doc['version'] ?? 1) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="doc-actions">
                                    <button type="button" class="btn-doc-view" 
                                            onclick="openDocPreview('<?= e(addslashes($docTypeTitle)) ?>', '<?= url('/document/download/' . $doc['id']) ?>', '<?= e($doc['mime_type'] ?? '') ?>')" 
                                            aria-label="View preview of <?= e($docTypeTitle) ?>">
                                        <svg width="14" height="14" aria-hidden="true"><use href="#icon-eye"></use></svg>
                                        <span>View</span>
                                    </button>
                                    <button type="button" class="btn-doc-view"
                                            onclick="openReplaceDocModal(<?= htmlspecialchars(json_encode($doc['document_type']), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($docTypeTitle), ENT_QUOTES, 'UTF-8') ?>)"
                                            aria-label="Replace or edit <?= e($docTypeTitle) ?>">
                                        <svg width="14" height="14" aria-hidden="true"><use href="#icon-edit"></use></svg>
                                        <span>Edit / Replace</span>
                                    </button>
                                    <a href="<?= url('/document/download/' . $doc['id']) ?>" class="btn-doc-download" aria-label="Download <?= e($docTypeTitle) ?>">
                                        <svg width="14" height="14" aria-hidden="true"><use href="#icon-download"></use></svg>
                                        <span>Download</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Older versions collapsed row -->
                            <?php if (!empty($doc['versions'])): ?>
                                <details class="doc-versions-row">
                                    <summary style="cursor: pointer; font-weight: 600; color: var(--brand);">Previous versions (<?= count($doc['versions']) ?>)</summary>
                                    <div style="margin-top: 8px;">
                                        <?php foreach ($doc['versions'] as $v): ?>
                                            <div class="doc-version-item">
                                                <span>v<?= (int)$v['version'] ?> &bull; <?= e($v['original_name']) ?> &bull; <?= formatFileSize($v['file_size']) ?> &bull; <?= date('d M Y', strtotime($v['replaced_at'])) ?></span>
                                                <a href="<?= url('/document-version/download/' . $v['id']) ?>" style="font-weight: 500;" aria-label="Download version <?= (int)$v['version'] ?>">Download</a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </details>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- RIGHT COLUMN (1/3 width, sticky on desktop) -->
    <div class="right-col sticky-right-col">
        
        <!-- Card 3: Contact -->
        <div class="content-card">
            <h2 class="content-card-title">Contact</h2>

            <div class="contact-list">
                <!-- Phone -->
                <a href="tel:<?= e($candidate['mobile'] ?? '') ?>" class="contact-item" aria-label="Call candidate directly">
                    <svg width="18" height="18" aria-hidden="true"><use href="#icon-phone"></use></svg>
                    <span><?= e($candidate['mobile'] ?? 'No phone provided') ?></span>
                </a>

                <!-- WhatsApp Button: outline button with small whatsapp icon, radius --r-md; no bright green square -->
                <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $candidate['whatsapp'] ?? ($candidate['mobile'] ?? '')) ?>" target="_blank" rel="noopener" class="btn-whatsapp-outline" aria-label="Open WhatsApp chat with candidate">
                    <svg width="18" height="18" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
                    <span>Message on WhatsApp</span>
                </a>

                <!-- Email -->
                <a href="mailto:<?= e($candidate['email']) ?>" class="contact-item" aria-label="Send email to candidate">
                    <svg width="18" height="18" aria-hidden="true"><use href="#icon-mail"></use></svg>
                    <span style="overflow-wrap: anywhere;"><?= e($candidate['email']) ?></span>
                </a>

                <!-- Emergency Contact Quick Call -->
                <?php if (!empty($emergency['mobile'])): ?>
                    <a href="tel:<?= e($emergency['mobile']) ?>" class="contact-item" style="border-color: rgba(220, 38, 38, 0.25); background: rgba(220, 38, 38, 0.04);" aria-label="Call emergency contact">
                        <svg width="18" height="18" aria-hidden="true" style="color: var(--danger);"><use href="#icon-phone"></use></svg>
                        <div style="min-width: 0;">
                            <div style="font-size: 11px; color: var(--danger); font-weight: 700; text-transform: uppercase;">Emergency (<?= e($emergency['relationship'] ?? 'Contact') ?>)</div>
                            <span style="font-weight: 500;"><?= e($emergency['mobile']) ?> &bull; <?= e($emergency['contact_name'] ?? '') ?></span>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card 4: Aptitude Test -->
        <div class="content-card">
            <h2 class="content-card-title">Aptitude test</h2>

            <?php if ($test && isset($test['score'])): ?>
                <div class="score-display-row">
                    <span class="score-large"><?= (int)$test['score'] ?> / <?= (int)($test['total_questions'] ?? 15) ?></span>
                    <span style="font-size: 16px; font-weight: 600; color: var(--muted);">(<?= round($test['percentage'] ?? 0) ?>%)</span>
                    <span class="chip-badge" style="margin-left: auto; <?= !empty($test['passed']) ? 'background: var(--brand-soft); color: var(--brand);' : 'background: var(--danger-soft); color: var(--danger);' ?>">
                        <?= !empty($test['passed']) ? 'Passed' : 'Not passed' ?>
                    </span>
                </div>

                <div class="score-meta-grid">
                    <div>
                        <span style="color: var(--muted);">Set used:</span>
                        <div style="font-weight: 600;"><?= e($test['set_code'] ?? ($test['set_name'] ?? 'Set A')) ?></div>
                    </div>
                    <div>
                        <span style="color: var(--muted);">Time taken:</span>
                        <div style="font-weight: 600;">
                            <?= !empty($test['time_spent_seconds']) ? sprintf('%dm %ds', floor($test['time_spent_seconds'] / 60), $test['time_spent_seconds'] % 60) : '-' ?>
                        </div>
                    </div>
                    <div>
                        <span style="color: var(--muted);">Date:</span>
                        <div style="font-weight: 600;"><?= date('d M Y', strtotime($test['created_at'])) ?></div>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap;">
                    <?php if (!empty($testAnswers)): ?>
                        <button type="button" class="btn-view-answers" onclick="openAnswersDrawer()" aria-label="View candidate test answers">
                            <svg width="16" height="16" aria-hidden="true"><use href="#icon-file-check"></use></svg>
                            <span>View answers</span>
                        </button>
                    <?php endif; ?>

                    <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/allow-reattempt') ?>" method="POST" onsubmit="return confirm('Allow <?= e(addslashes($candidate['full_name'])) ?> to retake the aptitude assessment? Previous test will be reset for a fresh chance.');" style="display:inline; margin:0;">
                        <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
                        <button type="submit" style="height: 38px; padding: 0 12px; background: #e2eee8; color: #1F5C4A; border: 1px solid #1F5C4A; border-radius: var(--r-md); font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                            <span>Give Retake Chance</span>
                        </button>
                    </form>

                    <button type="button" onclick="openEditScoreModal()" style="height: 38px; padding: 0 12px; background: var(--surface-2); color: var(--text); border: 1px solid var(--line); border-radius: var(--r-md); font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        <span>Change Score</span>
                    </button>
                </div>

            <?php else: ?>
                <div style="margin-bottom: 16px;">
                    <div style="font-size: 16px; font-weight: 600; color: var(--muted); margin-bottom: 4px;">Test not taken</div>
                    <p style="font-size: 13px; color: var(--muted); margin: 0 0 16px 0;">Generate a direct test link to allow candidate evaluation without login, or record a score directly.</p>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" class="btn-create-test-link" onclick="openCreateTestLinkModal()" style="width: auto; padding: 0 16px;" aria-label="Create guest test link for candidate">
                            <svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg>
                            <span>Create test link</span>
                        </button>
                        <button type="button" onclick="openEditScoreModal()" style="height: 40px; padding: 0 14px; background: var(--surface-2); color: var(--text); border: 1px solid var(--line); border-radius: var(--r-md); font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            <span>Assign / Change Score</span>
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Existing Guest Links if any -->
            <?php if (!empty($guestLinks)): ?>
                <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--line);">
                    <div style="font-size: 12px; font-weight: 600; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Generated Test Links</div>
                    <?php foreach ($guestLinks as $gl): ?>
                        <div style="font-size: 12.5px; padding: 6px 0; border-bottom: 1px dashed var(--line); display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <span style="font-weight:600;"><?= e($gl['set_name']) ?></span> &bull; 
                                <span style="color: <?= $gl['status'] === 'active' ? 'var(--brand)' : 'var(--muted)' ?>;"><?= ucfirst($gl['status']) ?></span>
                            </div>
                            <?php if ($gl['status'] === 'active'): ?>
                                <button type="button" class="btn-reveal" onclick="revokeGuestLink(<?= $gl['id'] ?>)" aria-label="Revoke link">Revoke</button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Page Actions: Soft Archive Only -->
        <div class="page-actions-card">
            <span style="font-size: 13px; color: var(--muted);">Candidate record action:</span>
            <?php if (empty($candidate['is_archived'])): ?>
                <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/archive') ?>" method="POST" onsubmit="return confirm('Archive this candidate profile?');">
                    <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn-archive" aria-label="Archive candidate">
                        Archive candidate
                    </button>
                </form>
            <?php else: ?>
                <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/restore') ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn-restore" aria-label="Restore candidate">
                        Restore candidate
                    </button>
                </form>
            <?php endif; ?>
        </div>

    </div>

</div>

<!-- -----------------------------------------------------------------
     DRAWERS & MODALS
     ----------------------------------------------------------------- -->

<!-- Drawer Overlay -->
<div class="drawer-overlay" id="drawerOverlay" onclick="closeAllDrawers()"></div>

<!-- Document Preview Drawer -->
<div class="drawer-panel" id="docPreviewDrawer" role="dialog" aria-modal="true" aria-label="Document Preview">
    <div class="drawer-header">
        <h3 class="drawer-title" id="docPreviewTitle">Document Preview</h3>
        <button type="button" class="drawer-close" onclick="closeAllDrawers()" aria-label="Close document preview">
            <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
        </button>
    </div>
    <div class="drawer-body" id="docPreviewBody">
        <!-- Rendered dynamically -->
    </div>
</div>

<!-- Test Answers Drawer -->
<div class="drawer-panel" id="answersDrawer" role="dialog" aria-modal="true" aria-label="Aptitude Test Answers">
    <div class="drawer-header">
        <h3 class="drawer-title">Test Answers Evaluation</h3>
        <button type="button" class="drawer-close" onclick="closeAllDrawers()" aria-label="Close answers drawer">
            <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
        </button>
    </div>
    <div class="drawer-body">
        <?php if (!empty($testAnswers)): ?>
            <?php foreach ($testAnswers as $idx => $ans): ?>
                <div class="answer-item">
                    <div class="answer-q-text">Q<?= $idx + 1 ?>. <?= e($ans['question_text']) ?></div>
                    <div class="answer-row">
                        <span class="ans-tag" style="color: <?= !empty($ans['is_correct']) ? 'var(--brand)' : 'var(--danger)' ?>;">Candidate:</span>
                        <span><?= e($ans['candidate_answer'] ?? 'Not answered') ?></span>
                        <?php if (!empty($ans['is_correct'])): ?>
                            <svg width="16" height="16" style="color: var(--brand); margin-left: auto;" aria-hidden="true"><use href="#icon-check-circle"></use></svg>
                        <?php else: ?>
                            <svg width="16" height="16" style="color: var(--danger); margin-left: auto;" aria-hidden="true"><use href="#icon-alert-circle"></use></svg>
                        <?php endif; ?>
                    </div>
                    <?php if (empty($ans['is_correct']) && !empty($ans['correct_answer'])): ?>
                        <div class="answer-row" style="color: var(--muted);">
                            <span class="ans-tag" style="color: var(--brand);">Correct:</span>
                            <span><?= e($ans['correct_answer']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--muted);">No answers recorded for this attempt.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Create Test Link Modal -->
<div class="drawer-overlay" id="testLinkModal" style="display:none; align-items:center; justify-content:center;">
    <div style="background: var(--surface); border-radius: var(--r-lg); border: 1px solid var(--line); padding: 28px; width: 90%; max-width: 480px; box-shadow: 0 16px 40px rgba(38,51,45,0.15);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px;">
            <h3 style="font-size: 18px; font-weight: 600; margin: 0;">Create Guest Test Link</h3>
            <button type="button" class="drawer-close" onclick="closeTestLinkModal()" aria-label="Close modal">
                <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
            </button>
        </div>

        <form id="createTestLinkForm" onsubmit="submitCreateGuestLink(event)">
            <input type="hidden" name="_csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="user_id" value="<?= $candidate['id'] ?>">

            <div style="margin-bottom: 14px;">
                <label style="font-size: 13px; font-weight: 500; color: var(--muted); display: block; margin-bottom: 6px;">Link Expiry</label>
                <select name="expiry_hours" class="filter-select" style="width: 100%;">
                    <option value="24">24 hours</option>
                    <option value="48" selected>48 hours (Standard)</option>
                    <option value="72">72 hours</option>
                </select>
            </div>

            <button type="submit" class="btn-create-test-link" id="genLinkBtn" aria-label="Generate Link">
                Generate Link
            </button>
        </form>

        <div id="testLinkResultArea" style="display:none; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--line);">
            <div style="font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 6px;">Sharable Test Link:</div>
            <div style="display:flex; gap: 8px; margin-bottom: 12px;">
                <input type="text" id="generatedLinkInput" readonly style="flex:1; height: 38px; padding: 0 10px; border-radius: var(--r-md); border: 1px solid var(--line); font-size: 13px;" aria-label="Generated guest link URL">
                <button type="button" class="btn-reveal" onclick="copyGeneratedLink()" aria-label="Copy guest test link">Copy</button>
            </div>
            <a id="shareWhatsAppBtn" href="#" target="_blank" rel="noopener" class="btn-whatsapp-outline" style="height: 38px;" aria-label="Share guest test link via WhatsApp">
                <svg width="16" height="16" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
                <span>Share on WhatsApp</span>
            </a>
        </div>
    </div>
</div>

<script>
function toggleMoreMenu() {
    var menu = document.getElementById('moreDropdownMenu');
    menu.classList.toggle('show');
}

window.addEventListener('click', function(e) {
    var btn = document.getElementById('moreDropdownBtn');
    var menu = document.getElementById('moreDropdownMenu');
    if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('show');
    }
});

function openDocPreview(title, url, mime) {
    document.getElementById('docPreviewTitle').textContent = title;
    var body = document.getElementById('docPreviewBody');
    body.innerHTML = '';
    if (mime.indexOf('image/') === 0) {
        body.innerHTML = '<img src="' + url + '" style="max-width:100%; height:auto; border-radius: var(--r-sm);" alt="' + title + '">';
    } else {
        body.innerHTML = '<iframe src="' + url + '#toolbar=0" style="width:100%; height:75vh; border:none; border-radius: var(--r-sm);"></iframe>';
    }
    document.getElementById('drawerOverlay').classList.add('active');
    document.getElementById('docPreviewDrawer').classList.add('open');
}

function openAnswersDrawer() {
    document.getElementById('drawerOverlay').classList.add('active');
    document.getElementById('answersDrawer').classList.add('open');
}

function closeAllDrawers() {
    document.getElementById('drawerOverlay').classList.remove('active');
    var p1 = document.getElementById('docPreviewDrawer');
    var p2 = document.getElementById('answersDrawer');
    if (p1) p1.classList.remove('open');
    if (p2) p2.classList.remove('open');
}

function openCreateTestLinkModal() {
    document.getElementById('testLinkModal').style.display = 'flex';
}

function closeTestLinkModal() {
    document.getElementById('testLinkModal').style.display = 'none';
}

function submitCreateGuestLink(e) {
    e.preventDefault();
    var form = document.getElementById('createTestLinkForm');
    var btn = document.getElementById('genLinkBtn');
    btn.disabled = true;
    btn.textContent = 'Generating...';

    var formData = new FormData(form);
    fetch('<?= url("/admin/guest-links/create") ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.textContent = 'Generate Link';
        if (data.success && data.url) {
            document.getElementById('testLinkResultArea').style.display = 'block';
            document.getElementById('generatedLinkInput').value = data.url;
            var waMsg = encodeURIComponent("Hello <?= e(addslashes($candidate['full_name'])) ?>, here is your Realty Smartz Pathshala Aptitude Assessment test link:\n" + data.url + "\nThis link is active for 48 hours. Best of luck!");
            document.getElementById('shareWhatsAppBtn').href = 'https://wa.me/91<?= preg_replace("/[^0-9]/", "", $candidate["whatsapp"] ?? ($candidate["mobile"] ?? "")) ?>?text=' + waMsg;
        } else {
            alert(data.error || 'Failed to create guest link.');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Generate Link';
        alert('Server connection error.');
    });
}

function copyGeneratedLink() {
    var input = document.getElementById('generatedLinkInput');
    input.select();
    navigator.clipboard.writeText(input.value);
    alert('Guest test link copied to clipboard!');
}

function revokeGuestLink(id) {
    if (!confirm('Revoke this guest test link?')) return;
    var fd = new FormData();
    fd.append('_csrf_token', '<?= csrf_token() ?>');
    fetch('<?= url("/admin/guest-links/") ?>' + id + '/revoke', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        location.reload();
    });
}

function revealIdentity(type) {
    var fd = new FormData();
    fd.append('_csrf_token', '<?= csrf_token() ?>');
    fd.append('type', type);

    fetch('<?= url("/admin/candidates/" . $candidate["id"] . "/reveal-identity") ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.revealed) {
            if (type === 'aadhaar') {
                document.getElementById('aadhaarDisplayValue').textContent = data.revealed;
            } else if (type === 'pan') {
                document.getElementById('panDisplayValue').textContent = data.revealed;
            }
        } else {
            alert('Unable to reveal identity number.');
        }
    });
}

// Edit Candidate Details Modal in Profile Page
var profileCandidateData = <?= json_encode([
    'id' => $candidate['id'],
    'full_name' => $candidate['full_name'],
    'father_name' => $candidate['father_name'] ?? ($profile['father_name'] ?? ''),
    'email' => $candidate['email'],
    'mobile' => $candidate['mobile'] ?? '',
    'whatsapp' => $candidate['whatsapp'] ?? '',
    'joining_date' => $candidate['joining_date'] ?? ($profile['joining_date'] ?? ''),
    'dob' => $profile['dob'] ?? '',
    'gender' => $profile['gender'] ?? '',
    'city' => $profile['city'] ?? '',
    'state' => $profile['state'] ?? '',
    'pincode' => $profile['pincode'] ?? '',
    'address' => $profile['address'] ?? ($profile['current_address'] ?? ($profile['permanent_address'] ?? '')),
    'emergency_name' => $emergency['contact_name'] ?? '',
    'emergency_rel' => $emergency['relationship'] ?? '',
    'emergency_phone' => $emergency['mobile'] ?? '',
    'linkedin' => $social['linkedin'] ?? '',
    'instagram' => $social['instagram'] ?? '',
    'twitter' => $social['twitter'] ?? '',
    'facebook' => $social['facebook'] ?? ''
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

function openProfileEditModal() {
    document.getElementById('editFullName').value = profileCandidateData.full_name || '';
    document.getElementById('editFatherName').value = profileCandidateData.father_name || '';
    document.getElementById('editEmail').value = profileCandidateData.email || '';
    document.getElementById('editMobile').value = profileCandidateData.mobile || '';
    document.getElementById('editWhatsApp').value = profileCandidateData.whatsapp || '';
    document.getElementById('editJoiningDate').value = profileCandidateData.joining_date || '';
    document.getElementById('editDob').value = profileCandidateData.dob || '';
    document.getElementById('editGender').value = profileCandidateData.gender || '';
    document.getElementById('editAddress').value = profileCandidateData.address || '';
    document.getElementById('editCity').value = profileCandidateData.city || '';
    document.getElementById('editState').value = profileCandidateData.state || '';
    document.getElementById('editPincode').value = profileCandidateData.pincode || '';
    if (document.getElementById('editEmergencyName')) {
        document.getElementById('editEmergencyName').value = profileCandidateData.emergency_name || '';
    }
    if (document.getElementById('editEmergencyRel')) {
        document.getElementById('editEmergencyRel').value = profileCandidateData.emergency_rel || '';
    }
    if (document.getElementById('editEmergencyPhone')) {
        document.getElementById('editEmergencyPhone').value = profileCandidateData.emergency_phone || '';
    }
    if (document.getElementById('editLinkedIn')) {
        document.getElementById('editLinkedIn').value = profileCandidateData.linkedin || '';
    }
    if (document.getElementById('editInstagram')) {
        document.getElementById('editInstagram').value = profileCandidateData.instagram || '';
    }
    if (document.getElementById('editTwitter')) {
        document.getElementById('editTwitter').value = profileCandidateData.twitter || '';
    }
    if (document.getElementById('editFacebook')) {
        document.getElementById('editFacebook').value = profileCandidateData.facebook || '';
    }
    document.getElementById('editProfileFormError').style.display = 'none';
    document.getElementById('editProfileModal').classList.add('active');
}

function closeProfileEditModal() {
    document.getElementById('editProfileModal').classList.remove('active');
}

function handleSaveProfileDetails(e) {
    if (e && typeof e.preventDefault === 'function') {
        e.preventDefault();
    }
    var form = document.getElementById('editProfileForm');
    var btn = document.getElementById('btnSaveProfile');
    var errEl = document.getElementById('editProfileFormError');

    btn.disabled = true;
    btn.textContent = 'Saving...';
    errEl.style.display = 'none';

    var fd = new FormData(form);

    fetch('<?= url("/admin/candidates/" . $candidate["id"] . "/update") ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: fd
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        btn.disabled = false;
        btn.textContent = 'Save changes';
        if (res.success) {
            closeProfileEditModal();
            // Cache updated data
            profileCandidateData.full_name = res.candidate.full_name;
            profileCandidateData.father_name = res.candidate.father_name || '';
            profileCandidateData.email = res.candidate.email;
            profileCandidateData.mobile = res.candidate.mobile || '';
            profileCandidateData.whatsapp = res.candidate.whatsapp || '';
            profileCandidateData.joining_date = res.candidate.joining_date || '';
            profileCandidateData.dob = res.candidate.dob || '';
            profileCandidateData.gender = res.candidate.gender || '';
            profileCandidateData.city = res.candidate.city || '';
            profileCandidateData.state = res.candidate.state || '';
            profileCandidateData.pincode = res.candidate.pincode || '';
            profileCandidateData.address = res.candidate.address || '';
            profileCandidateData.emergency_name = res.candidate.emergency_name || '';
            profileCandidateData.emergency_rel = res.candidate.emergency_rel || '';
            profileCandidateData.emergency_phone = res.candidate.emergency_phone || '';
            profileCandidateData.linkedin = res.candidate.linkedin || '';
            profileCandidateData.instagram = res.candidate.instagram || '';
            profileCandidateData.twitter = res.candidate.twitter || '';
            profileCandidateData.facebook = res.candidate.facebook || '';

            // Update DOM fields in real time
            if (document.getElementById('profileFullNameVal')) {
                document.getElementById('profileFullNameVal').textContent = res.candidate.full_name;
            }
            if (document.querySelector('.profile-name')) {
                document.querySelector('.profile-name').textContent = res.candidate.full_name;
            }
            if (document.getElementById('profileFatherNameVal')) {
                document.getElementById('profileFatherNameVal').textContent = res.candidate.father_name || '-';
            }
            if (document.getElementById('profileJoiningDateVal')) {
                document.getElementById('profileJoiningDateVal').textContent = res.candidate.joining_date_formatted || 'Not set';
            }
            if (document.getElementById('profileDobVal')) {
                document.getElementById('profileDobVal').textContent = res.candidate.dob ? res.candidate.dob : '-';
            }
            if (document.getElementById('profileGenderVal')) {
                document.getElementById('profileGenderVal').textContent = res.candidate.gender ? (res.candidate.gender.charAt(0).toUpperCase() + res.candidate.gender.slice(1)) : '-';
            }
            if (document.getElementById('profileAddressVal')) {
                document.getElementById('profileAddressVal').textContent = res.candidate.address || '-';
            }
            if (document.getElementById('profileCityVal')) {
                document.getElementById('profileCityVal').textContent = res.candidate.city || '-';
            }
            if (document.getElementById('profileStateVal')) {
                document.getElementById('profileStateVal').textContent = res.candidate.state || '-';
            }
            if (document.getElementById('profilePincodeVal')) {
                document.getElementById('profilePincodeVal').textContent = res.candidate.pincode || '-';
            }
            if (document.getElementById('profileEmgNameVal')) {
                document.getElementById('profileEmgNameVal').textContent = res.candidate.emergency_name || '-';
            }
            if (document.getElementById('profileEmgRelVal')) {
                document.getElementById('profileEmgRelVal').textContent = res.candidate.emergency_rel || '-';
            }
            if (document.getElementById('profileEmgPhoneVal')) {
                var emgEl = document.getElementById('profileEmgPhoneVal');
                if (emgEl.tagName === 'A') {
                    emgEl.href = 'tel:' + (res.candidate.emergency_phone || '');
                    var span = emgEl.querySelector('span');
                    if (span) span.textContent = res.candidate.emergency_phone || '-';
                } else {
                    emgEl.textContent = res.candidate.emergency_phone || '-';
                }
            }

            // Update Social Icons row in real time
            var socRow = document.getElementById('profileSocialIconsRow');
            if (socRow) {
                var socHtml = '';
                var escapeAttr = function(s) { return String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };
                var normSoc = function(platform, val) {
                    val = String(val || '').trim();
                    if (!val) return '';
                    if (/^https?:\/\//i.test(val)) return val;
                    if (val.startsWith('//')) return 'https:' + val;
                    if (/^[a-z0-9.-]+\.[a-z]{2,}(\/|$)/i.test(val)) return 'https://' + val.replace(/^\/+/, '');
                    var h = val.replace(/^[@\/]+/, '');
                    if (platform === 'instagram') return 'https://www.instagram.com/' + h;
                    if (platform === 'linkedin') return 'https://www.linkedin.com/in/' + h;
                    if (platform === 'twitter') return 'https://x.com/' + h;
                    if (platform === 'facebook') return 'https://www.facebook.com/' + h;
                    return 'https://' + h;
                };
                if (res.candidate.linkedin) {
                    socHtml += '<a href="' + escapeAttr(res.candidate.linkedin) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="LinkedIn profile" title="LinkedIn"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                    socHtml += '<a href="' + escapeAttr(normSoc('linkedin', res.candidate.linkedin)) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="LinkedIn profile" title="LinkedIn"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                }
                if (res.candidate.instagram) {
                    socHtml += '<a href="' + escapeAttr(res.candidate.instagram) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Instagram profile" title="Instagram"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                    socHtml += '<a href="' + escapeAttr(normSoc('instagram', res.candidate.instagram)) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Instagram profile" title="Instagram"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                }
                if (res.candidate.twitter) {
                    socHtml += '<a href="' + escapeAttr(res.candidate.twitter) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Twitter profile" title="Twitter / X"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                    socHtml += '<a href="' + escapeAttr(normSoc('twitter', res.candidate.twitter)) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Twitter profile" title="Twitter / X"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                }
                if (res.candidate.facebook) {
                    socHtml += '<a href="' + escapeAttr(res.candidate.facebook) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Facebook profile" title="Facebook"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                    socHtml += '<a href="' + escapeAttr(normSoc('facebook', res.candidate.facebook)) + '" target="_blank" rel="noopener" class="social-link-icon" aria-label="Facebook profile" title="Facebook"><svg width="16" height="16" aria-hidden="true"><use href="#icon-link"></use></svg></a> ';
                }
                if (!socHtml) socHtml = '<span style="color: var(--muted);">-</span>';
                socRow.innerHTML = socHtml;
            }
        } else {
            errEl.textContent = res.error || 'Failed to save changes.';
            errEl.style.display = 'block';
        }
    })
    .catch(function(err) {
        btn.disabled = false;
        btn.textContent = 'Save changes';
        errEl.textContent = 'Network or server error.';
        errEl.style.display = 'block';
    });
}
</script>

<!-- Edit Candidate Details Modal (Profile Page) -->
<div class="modal-overlay" id="editProfileModal" role="dialog" aria-modal="true" aria-labelledby="editProfileModalTitle">
    <div class="modal-dialog">
        <div class="modal-header">
            <h2 class="modal-title" id="editProfileModalTitle">Edit candidate details</h2>
            <button type="button" class="modal-close-btn" onclick="closeProfileEditModal()" aria-label="Close edit dialog">
                <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
            </button>
        </div>
        <form id="editProfileForm" onsubmit="handleSaveProfileDetails(event)">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editFullName">Full legal name *</label>
                        <input type="text" name="full_name" id="editFullName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editFatherName">Father's name</label>
                        <input type="text" name="father_name" id="editFatherName" class="form-input">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editEmail">Email address *</label>
                        <input type="email" name="email" id="editEmail" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editMobile">Mobile number</label>
                        <input type="tel" name="mobile" id="editMobile" class="form-input">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editWhatsApp">WhatsApp number</label>
                        <input type="tel" name="whatsapp" id="editWhatsApp" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editJoiningDate">Joining date</label>
                        <input type="date" name="joining_date" id="editJoiningDate" class="form-input">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editDob">Date of birth</label>
                        <input type="date" name="dob" id="editDob" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editGender">Gender</label>
                        <select name="gender" id="editGender" class="form-select">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editAddress">Address</label>
                    <textarea name="address" id="editAddress" class="form-textarea" placeholder="Street address"></textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editCity">City</label>
                        <input type="text" name="city" id="editCity" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editState">State</label>
                        <input type="text" name="state" id="editState" class="form-input">
                    </div>
                </div>

                <div class="form-group" style="max-width: 280px;">
                    <label class="form-label" for="editPincode">Pincode</label>
                    <input type="text" name="pincode" id="editPincode" class="form-input">
                </div>

                <div style="margin-top: 18px; margin-bottom: 12px; border-top: 1px solid var(--line); padding-top: 16px;">
                    <h3 style="font-size: 14px; font-weight: 700; color: var(--text); margin: 0 0 12px 0; display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" aria-hidden="true" style="color:var(--brand);"><use href="#icon-phone"></use></svg>
                        <span>Emergency Contact</span>
                    </h3>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editEmergencyName">Contact Person Name</label>
                        <input type="text" name="emergency_name" id="editEmergencyName" class="form-input" placeholder="e.g. Ramesh Kumar">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editEmergencyRel">Relationship</label>
                        <input type="text" name="emergency_rel" id="editEmergencyRel" class="form-input" placeholder="e.g. Father, Mother, Spouse">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editEmergencyPhone">Emergency Mobile Number</label>
                    <input type="tel" name="emergency_phone" id="editEmergencyPhone" class="form-input" placeholder="10-digit mobile number">
                </div>

                <div style="margin-top: 18px; margin-bottom: 12px; border-top: 1px solid var(--line); padding-top: 16px;">
                    <h3 style="font-size: 14px; font-weight: 700; color: var(--text); margin: 0 0 12px 0; display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" aria-hidden="true" style="color:var(--brand);"><use href="#icon-share-2"></use></svg>
                        <span>Candidate Social Profiles</span>
                    </h3>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editLinkedIn">LinkedIn Profile URL</label>
                        <input type="url" name="linkedin" id="editLinkedIn" class="form-input" placeholder="https://linkedin.com/in/username">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editInstagram">Instagram Profile / Handle</label>
                        <input type="text" name="instagram" id="editInstagram" class="form-input" placeholder="https://instagram.com/username or @handle">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="editTwitter">Twitter / X Profile</label>
                        <input type="text" name="twitter" id="editTwitter" class="form-input" placeholder="https://x.com/username">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editFacebook">Facebook Profile</label>
                        <input type="text" name="facebook" id="editFacebook" class="form-input" placeholder="https://facebook.com/username">
                    </div>
                </div>

                <div id="editProfileFormError" style="display:none; color: var(--danger); font-size: 13px; margin-top: 8px;"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnCancelProfileEdit" onclick="closeProfileEditModal()">Cancel</button>
                <button type="button" class="btn-modal-save" id="btnSaveProfile" onclick="handleSaveProfileDetails(event)">Save changes</button>
            </div>
        </form>
    </div>
</div>


<!-- Edit Candidate Test Score Modal -->
<div class="modal-overlay" id="editTestScoreModal" role="dialog" aria-modal="true" style="display:none; align-items:center; justify-content:center;">
    <div class="modal-dialog" style="max-width: 440px; background: #fff; border-radius: var(--r-lg); box-shadow: 0 16px 40px rgba(0,0,0,0.15);">
        <div class="modal-header">
            <h2 class="modal-title">Change Aptitude Test Score</h2>
            <button type="button" class="modal-close-btn" onclick="closeEditScoreModal()" aria-label="Close dialog">
                <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
            </button>
        </div>
        <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/update-test-score') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="attempt_id" value="<?= (int)($test['id'] ?? 0) ?>">
            <div class="modal-body" style="padding: 24px;">
                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="form-label" for="inputTestScore" style="display:block; margin-bottom:6px; font-weight:600;">Marks Scored (out of 15) *</label>
                    <input type="number" step="0.5" min="0" max="15" name="score" id="inputTestScore" class="form-input" value="<?= (float)($test['score'] ?? 0) ?>" required style="width:100%; height:40px; padding:0 12px; border:1px solid var(--line); border-radius:var(--r-md);">
                    <small style="color: var(--muted); font-size: 12px; margin-top: 4px; display: block;">Passing cutoff is 7.5 / 15 (50%).</small>
                </div>
                <div class="form-group">
                    <label class="form-label" for="selectTestPassed" style="display:block; margin-bottom:6px; font-weight:600;">Assessment Status *</label>
                    <select name="passed" id="selectTestPassed" class="form-input" style="width:100%; height:40px; padding:0 12px; border:1px solid var(--line); border-radius:var(--r-md);">
                        <option value="1" <?= !empty($test['passed']) ? 'selected' : '' ?>>Passed &bull; Recommended</option>
                        <option value="0" <?= empty($test['passed']) ? 'selected' : '' ?>>Failed &bull; Below Benchmark</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--line); display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeEditScoreModal()">Cancel</button>
                <button type="submit" class="btn-modal-save" style="background:var(--brand); color:#fff; border:none; padding:8px 18px; border-radius:var(--r-md); font-weight:600; cursor:pointer;">Save Score</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditScoreModal() {
    var m = document.getElementById('editTestScoreModal');
    if (m) m.style.display = 'flex';
}
function closeEditScoreModal() {
    var m = document.getElementById('editTestScoreModal');
    if (m) m.style.display = 'none';
}

function openUploadDocModal() {
    var m = document.getElementById('adminDocModal');
    document.getElementById('adminDocModalTitle').textContent = 'Upload New Document';
    document.getElementById('adminDocReplaceNote').style.display = 'none';
    document.getElementById('adminDocTypeSelectWrap').style.display = 'block';
    document.getElementById('adminDocTypeSelect').value = 'aadhaar_front';
    document.getElementById('adminDocTypeSelect').disabled = false;
    document.getElementById('adminDocTypeHidden').disabled = true;
    document.getElementById('adminDocTypeHidden').value = '';
    toggleCustomDocType();
    document.getElementById('adminDocFileInput').value = '';
    if (m) m.style.display = 'flex';
}

function openReplaceDocModal(docType, docTitle) {
    var m = document.getElementById('adminDocModal');
    document.getElementById('adminDocModalTitle').textContent = 'Edit / Replace: ' + docTitle;
    document.getElementById('adminDocReplaceNote').textContent = 'Uploading a new file will replace the current "' + docTitle + '" and archive the older version in Previous versions.';
    document.getElementById('adminDocReplaceNote').style.display = 'block';
    document.getElementById('adminDocTypeSelectWrap').style.display = 'none';
    document.getElementById('adminDocCustomWrap').style.display = 'none';
    document.getElementById('adminDocTypeSelect').disabled = true;
    document.getElementById('adminDocTypeHidden').disabled = false;
    document.getElementById('adminDocTypeHidden').value = docType;
    document.getElementById('adminDocFileInput').value = '';
    if (m) m.style.display = 'flex';
}

function closeAdminDocModal() {
    var m = document.getElementById('adminDocModal');
    if (m) m.style.display = 'none';
}

function toggleCustomDocType() {
    var sel = document.getElementById('adminDocTypeSelect');
    var wrap = document.getElementById('adminDocCustomWrap');
    var customInp = document.getElementById('adminDocCustomInput');
    if (sel && sel.value === 'other') {
        wrap.style.display = 'block';
        customInp.required = true;
    } else {
        wrap.style.display = 'none';
        customInp.required = false;
        customInp.value = '';
    }
}
</script>

<!-- Admin Document Upload / Replace Modal -->
<div class="modal-overlay" id="adminDocModal" role="dialog" aria-modal="true" style="display:none; align-items:center; justify-content:center;" onclick="if(event.target===this) closeAdminDocModal()">
    <div class="modal-dialog" style="max-width: 480px; width: 92%; background: #fff; border-radius: var(--r-lg); box-shadow: 0 16px 40px rgba(0,0,0,0.15);">
        <div class="modal-header">
            <h2 class="modal-title" id="adminDocModalTitle">Upload Document</h2>
            <button type="button" class="modal-close-btn" onclick="closeAdminDocModal()" aria-label="Close dialog">
                <svg width="20" height="20" aria-hidden="true"><use href="#icon-x"></use></svg>
            </button>
        </div>
        <form action="<?= url('/admin/candidates/' . $candidate['id'] . '/documents/upload') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="document_type" id="adminDocTypeHidden" value="">
            <div class="modal-body" style="padding: 24px;">
                <div id="adminDocReplaceNote" style="display:none; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; font-size: 13px; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px;"></div>

                <div class="form-group" id="adminDocTypeSelectWrap" style="margin-bottom: 16px;">
                    <label class="form-label" for="adminDocTypeSelect" style="display:block; margin-bottom:6px; font-weight:600;">Document Type *</label>
                    <select name="document_type" id="adminDocTypeSelect" onchange="toggleCustomDocType()" class="form-input" style="width:100%; height:40px; padding:0 12px; border:1px solid var(--line); border-radius:var(--r-md);">
                        <option value="profile_photo">Profile Photo</option>
                        <option value="aadhaar_front">Aadhaar Front</option>
                        <option value="aadhaar_back">Aadhaar Back</option>
                        <option value="pan_card">PAN Card</option>
                        <option value="last_study">Education / Last Study</option>
                        <option value="resume">Resume / CV</option>
                        <option value="offer_letter">Offer Letter</option>
                        <option value="experience_letter">Experience Letter</option>
                        <option value="relieving_letter">Relieving Letter</option>
                        <option value="salary_slip">Salary Slip</option>
                        <option value="bank_details">Bank Passbook / Cancelled Cheque</option>
                        <option value="other">Other (Custom Document Name)</option>
                    </select>
                </div>

                <div class="form-group" id="adminDocCustomWrap" style="display:none; margin-bottom: 16px;">
                    <label class="form-label" for="adminDocCustomInput" style="display:block; margin-bottom:6px; font-weight:600;">Custom Document Name *</label>
                    <input type="text" name="custom_type" id="adminDocCustomInput" class="form-input" placeholder="e.g. Police Verification, Driving License" maxlength="50" style="width:100%; height:40px; padding:0 12px; border:1px solid var(--line); border-radius:var(--r-md);">
                </div>

                <div class="form-group">
                    <label class="form-label" for="adminDocFileInput" style="display:block; margin-bottom:6px; font-weight:600;">Select File (PDF, JPG, PNG, WEBP, DOC, DOCX &bull; Max 2MB) *</label>
                    <input type="file" name="file" id="adminDocFileInput" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" required style="width:100%; padding:10px; border:1px dashed var(--line); border-radius:var(--r-md); background:var(--bg); font-size:13px;">
                </div>
            </div>
            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--line); display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeAdminDocModal()">Cancel</button>
                <button type="submit" class="btn-modal-save" style="background:var(--brand); color:#fff; border:none; padding:8px 18px; border-radius:var(--r-md); font-weight:600; cursor:pointer;">Upload Document</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_PATH . '/views/layouts/admin.php';
?>
