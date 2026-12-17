<?php
use App\Models\Setting;

ob_start();
$pageTitle = "Interview Candidates | Realty Smartz Pathshala";
$viewTitle = "Interview Candidates";
?>

<style>
    /* Header row */
    .top-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .top-left-group {
        display: flex;
        align-items: baseline;
        gap: 12px;
        flex-wrap: wrap;
    }
    .top-left-group h2 {
        font-size: 24px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.02em;
        margin: 0;
    }
    .last-updated-text {
        font-size: 13px;
        color: var(--muted);
    }
    .top-right-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-action-outline {
        height: 38px;
        padding: 0 14px;
        background: transparent;
        color: var(--text);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .btn-action-outline:hover {
        background-color: var(--surface-2);
        color: var(--text);
    }

    .btn-action-primary {
        height: 38px;
        padding: 0 16px;
        background: var(--brand);
        color: #FFFFFF;
        border: none;
        border-radius: var(--r-md);
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .btn-action-primary:hover {
        background-color: var(--brand-hover);
        color: #FFFFFF;
    }

    /* Filter Chips */
    .filter-chips-row {
        display: flex;
        gap: 8px;
        margin-bottom: 18px;
        overflow-x: auto;
        padding-bottom: 4px;
        -webkit-overflow-scrolling: touch;
    }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 36px;
        padding: 0 16px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-full);
        font-size: 13.5px;
        font-weight: 500;
        color: var(--text);
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .filter-chip:hover {
        background: var(--surface-2);
        color: var(--text);
    }
    .filter-chip.active {
        background: var(--brand);
        color: #FFFFFF;
        border-color: var(--brand);
        font-weight: 600;
    }
    .chip-count {
        padding: 2px 8px;
        border-radius: var(--r-full);
        font-size: 11.5px;
        font-weight: 700;
        background: var(--surface-2);
        color: var(--text);
    }
    .filter-chip.active .chip-count {
        background: rgba(255, 255, 255, 0.25);
        color: #FFFFFF;
    }

    /* Filters Bar */
    .filter-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .filter-form-grid {
        display: grid;
        grid-template-columns: 2fr 1.2fr 1fr 1fr 1.2fr auto;
        gap: 12px;
        align-items: center;
    }
    @media (max-width: 1024px) {
        .filter-form-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 640px) {
        .filter-form-grid {
            grid-template-columns: 1fr;
        }
        .filter-btn-group {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }
        .filter-btn-group button,
        .filter-btn-group a {
            justify-content: center;
        }
    }
    .filter-input {
        height: 40px;
        width: 100%;
        font-size: 14px;
        font-family: inherit;
        padding: 0 12px;
        border: 1px solid var(--line);
        border-radius: var(--r-md);
        background: #FFFFFF;
        color: var(--text);
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .filter-input:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 2px var(--brand-soft);
    }

    /* Floating New Submissions Pill */
    .new-pill-banner {
        display: none;
        position: sticky;
        top: 76px;
        z-index: 25;
        margin-bottom: 14px;
        text-align: center;
    }
    .btn-new-pill {
        background: var(--brand);
        color: #FFFFFF;
        border: none;
        padding: 8px 18px;
        border-radius: var(--r-full);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(31, 92, 74, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        animation: bounce 1.2s infinite alternate;
    }
    @keyframes bounce {
        from { transform: translateY(0); }
        to { transform: translateY(-3px); }
    }

    /* Table & Stacked Rows */
    .table-responsive-wrapper {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--r-lg);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .interview-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }
    .interview-table th {
        background: var(--surface-2);
        color: var(--text);
        font-weight: 600;
        padding: 12px 14px;
        font-size: 13px;
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }
    .interview-table td {
        padding: 14px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
        color: var(--text);
    }
    .interview-table tbody tr {
        cursor: pointer;
        transition: background-color 0.12s ease;
    }
    .interview-table tbody tr:hover {
        background-color: rgba(31, 92, 74, 0.03);
    }
    .interview-table tbody tr.new-highlight {
        animation: highlightFade 3s ease forwards;
    }
    @keyframes highlightFade {
        0% { background-color: #E8F1EE; }
        100% { background-color: transparent; }
    }

    /* Decision Pill Badges */
    .pill-decision {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: var(--r-full);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .pill-pending {
        background: #FEF3D6;
        color: #9A6410;
    }
    .pill-selected {
        background: #E8F5E9;
        color: #226B35;
    }
    .pill-rejected {
        background: #FDF2F2;
        color: #B3261E;
    }

    .pill-feedback {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: var(--r-full);
        font-size: 11.5px;
        font-weight: 600;
    }
    .feedback-filled {
        background: var(--brand-soft);
        color: var(--brand);
    }
    .feedback-pending {
        background: var(--surface-2);
        color: var(--muted);
    }

    .new-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--brand);
        display: inline-block;
        margin-right: 6px;
    }

    .candidate-name-cell {
        font-weight: 500;
    }
    .unopened-row .candidate-name-cell {
        font-weight: 700;
    }

    /* Mobile Stacked Cards */
    @media (max-width: 767.98px) {
        .top-action-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        .top-right-group {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .top-right-group .btn-action-outline,
        .top-right-group .btn-action-primary {
            flex: 1 1 auto;
            justify-content: center;
        }
        .table-responsive-wrapper {
            background: transparent;
            border: none;
            border-radius: 0;
            margin-bottom: 16px;
        }
        .interview-table, .interview-table thead, .interview-table tbody, .interview-table tr, .interview-table td {
            display: block;
            width: 100%;
        }
        .interview-table thead {
            display: none;
        }
        .interview-table tbody tr {
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            margin: 0 0 14px 0;
            padding: 16px;
            background: var(--surface);
            box-shadow: 0 2px 8px rgba(38, 51, 45, 0.03);
        }
        .interview-table td {
            padding: 8px 0;
            border: none;
            border-bottom: 1px dashed rgba(226, 221, 208, 0.7);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
        }
        .interview-table td:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .interview-table td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--muted);
            font-size: 12.5px;
        }
        .mobile-main-header {
            border-bottom: 1px solid var(--line) !important;
            padding-bottom: 10px !important;
            margin-bottom: 4px;
            font-size: 15px !important;
        }
    }

    /* Empty State */
    .empty-state {
        padding: 56px 20px;
        text-align: center;
        color: var(--muted);
    }
    .empty-state svg {
        margin-bottom: 14px;
        color: var(--muted);
    }
    .empty-state p {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
    }

    /* Toast Notification */
    .quiet-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--text);
        color: #FFFFFF;
        padding: 12px 20px;
        border-radius: var(--r-md);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        font-size: 14px;
        font-weight: 500;
        z-index: 1000;
        display: none;
        align-items: center;
        gap: 10px;
        animation: slideUp 0.25s ease;
    }
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Automation Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(38, 51, 45, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1100;
        backdrop-filter: blur(2px);
        padding: 16px;
    }
    .modal-dialog {
        background: #FFFFFF;
        border-radius: var(--r-lg);
        border: 1px solid var(--line);
        width: 100%;
        max-width: 640px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 28px;
        box-shadow: 0 12px 36px rgba(0,0,0,0.12);
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 12px;
    }
    .modal-header h3 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }
    .modal-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: var(--muted);
    }
    .setting-group {
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px dashed var(--line);
    }
    .setting-group:last-child {
        border-bottom: none;
    }
    .setting-label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }
    .setting-desc {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 8px;
    }
</style>

<div class="top-action-bar">
    <div class="top-left-group">
        <h2>Interview Candidates</h2>
        <span class="last-updated-text" id="updatedText">Updated just now</span>
    </div>
    <div class="top-right-group">
        <button type="button" class="btn-action-outline" id="btnRefresh" onclick="manualRefresh()" aria-label="Refresh interview list">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" id="refreshIcon"><path d="M23 4v6h-6"></path><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
            <span id="refreshLabel">Refresh</span>
        </button>

        <a href="<?= url('/admin/interview-candidates/export?' . http_build_query($_GET)) ?>" class="btn-action-outline" aria-label="Export interview list">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            <span>Export Excel/CSV</span>
        </a>

        <?php if (auth()['role'] !== 'reviewer'): ?>
        <button type="button" class="btn-action-outline" onclick="openHrNamesModal()" aria-label="Manage HR names">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Manage HR Names</span>
        </button>
        <button type="button" class="btn-action-primary" onclick="openAutomationModal()" aria-label="Open automation settings">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
            <span>Automation</span>
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Filter Chips with Live Counts -->
<div class="filter-chips-row">
    <?php
    $curDecision = $filters['decision'] ?? '';
    $chipAllUrl = url('/admin/interview-candidates?' . http_build_query(array_merge($filters, ['decision' => ''])));
    $chipPendUrl = url('/admin/interview-candidates?' . http_build_query(array_merge($filters, ['decision' => 'pending'])));
    $chipSelUrl = url('/admin/interview-candidates?' . http_build_query(array_merge($filters, ['decision' => 'selected'])));
    $chipRejUrl = url('/admin/interview-candidates?' . http_build_query(array_merge($filters, ['decision' => 'rejected'])));
    ?>
    <a href="<?= $chipAllUrl ?>" class="filter-chip <?= ($curDecision === '') ? 'active' : '' ?>">
        <span>All</span>
        <span class="chip-count" id="count_all"><?= $counts['all'] ?></span>
    </a>
    <a href="<?= $chipPendUrl ?>" class="filter-chip <?= ($curDecision === 'pending') ? 'active' : '' ?>">
        <span>Pending</span>
        <span class="chip-count" id="count_pending"><?= $counts['pending'] ?></span>
    </a>
    <a href="<?= $chipSelUrl ?>" class="filter-chip <?= ($curDecision === 'selected') ? 'active' : '' ?>">
        <span>Selected</span>
        <span class="chip-count" id="count_selected"><?= $counts['selected'] ?></span>
    </a>
    <a href="<?= $chipRejUrl ?>" class="filter-chip <?= ($curDecision === 'rejected') ? 'active' : '' ?>">
        <span>Rejected</span>
        <span class="chip-count" id="count_rejected"><?= $counts['rejected'] ?></span>
    </a>
</div>

<!-- Filters Bar -->
<div class="filter-card">
    <form method="GET" action="<?= url('/admin/interview-candidates') ?>" id="filterForm">
        <?php if (!empty($filters['decision'])): ?>
            <input type="hidden" name="decision" value="<?= e($filters['decision']) ?>">
        <?php endif; ?>
        <div class="filter-form-grid">
            <input type="text" name="search" class="filter-input" placeholder="Search name, mobile, email, post..." value="<?= e($filters['search']) ?>">

            <select name="hr_name" id="hrNameFilterSelect" class="filter-input">
                <option value="">All HR Names</option>
                <?php foreach ($hrNames as $hn): ?>
                    <option value="<?= e($hn) ?>" <?= ($filters['hr_name'] === $hn) ? 'selected' : '' ?>><?= e($hn) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="experience_type" class="filter-input">
                <option value="">Exp / Fresher</option>
                <option value="experience" <?= ($filters['experience_type'] === 'experience') ? 'selected' : '' ?>>Experience</option>
                <option value="fresher" <?= ($filters['experience_type'] === 'fresher') ? 'selected' : '' ?>>Fresher</option>
            </select>

            <select name="immediate_joiner" class="filter-input">
                <option value="">Immediate</option>
                <option value="yes" <?= ($filters['immediate_joiner'] === 'yes') ? 'selected' : '' ?>>Immediate (Yes)</option>
                <option value="no" <?= ($filters['immediate_joiner'] === 'no') ? 'selected' : '' ?>>Immediate (No)</option>
            </select>

            <select name="feedback_status" class="filter-input">
                <option value="">Feedback</option>
                <option value="pending" <?= ($filters['feedback_status'] === 'pending') ? 'selected' : '' ?>>Feedback Pending</option>
                <option value="filled" <?= ($filters['feedback_status'] === 'filled') ? 'selected' : '' ?>>Feedback Filled</option>
            </select>

            <div class="filter-btn-group" style="display: flex; gap: 8px;">
                <button type="submit" class="btn-action-primary" style="height: 40px; padding: 0 16px;">Filter</button>
                <a href="<?= url('/admin/interview-candidates') ?>" class="btn-action-outline" style="height: 40px; padding: 0 14px;" title="Reset filters">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Floating "N new, show" pill for scrolled/filtered users -->
<div class="new-pill-banner" id="newPillBanner">
    <button type="button" class="btn-new-pill" onclick="showNewSubmissionsNow()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
        <span id="newPillText">1 new form, show</span>
    </button>
</div>

<!-- Main Applications Table -->
<div class="table-responsive-wrapper">
    <table class="interview-table" id="interviewTable" aria-label="Interview Candidate Applications">
        <thead>
            <tr>
                <th>Name</th>
                <th>Post applied</th>
                <th>Mobile</th>
                <th>HR name</th>
                <th>Experience / Fresher</th>
                <th>Submitted</th>
                <th>Decision</th>
                <th>Offered salary</th>
                <th>Joining date</th>
                <th>Feedback</th>
            </tr>
        </thead>
        <tbody id="interviewTableBody">
            <?php if (empty($result['items'])): ?>
                <tr id="emptyRow">
                    <td colspan="10">
                        <div class="empty-state">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <p>No interview forms yet</p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($result['items'] as $item): 
                    $isUnopened = empty($item['first_viewed_at']);
                    $hasFeedback = (!empty(trim((string)$item['feedback_hr'])) || !empty(trim((string)$item['feedback_final'])));
                    $exactTime = date('d M Y, h:i A', strtotime($item['submitted_at']));
                    $timeAgo = time_ago($item['submitted_at']);
                    $formattedDate = date('d M Y', strtotime($item['submitted_at']));
                    $formattedTime = date('h:i A', strtotime($item['submitted_at']));
                ?>
                <tr class="<?= $isUnopened ? 'unopened-row' : '' ?>" data-id="<?= $item['id'] ?>" onclick="window.location.href='<?= url('/admin/interview-candidates/' . $item['id']) ?>'">
                    <td data-label="Name" class="mobile-main-header candidate-name-cell">
                        <?php if ($isUnopened): ?>
                            <span class="new-dot" title="New application"></span>
                        <?php endif; ?>
                        <?= e($item['full_name']) ?>
                    </td>
                    <td data-label="Post applied">
                        <div style="font-weight: 500;"><?= e($item['post_applied']) ?></div>
                        <?php if (!empty($item['applied_for_type'])): ?>
                            <span style="display:inline-block; font-size:11px; padding:1px 6px; border-radius:999px; background:var(--brand-soft); color:var(--brand); font-weight:600; margin-top:2px;">
                                <?= e(ucfirst($item['applied_for_type'])) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Mobile"><?= e($item['mobile']) ?></td>
                    <td data-label="HR name"><?= e($item['hr_name']) ?></td>
                    <td data-label="Experience / Fresher"><?= ucfirst(e($item['experience_type'])) ?></td>
                    <td data-label="Submitted" title="<?= e($exactTime) ?>">
                        <div style="font-weight: 500;"><?= e($formattedDate) ?></div>
                        <div style="font-size: 11.5px; color: var(--muted);"><?= e($formattedTime) ?></div>
                    </td>
                    <td data-label="Decision">
                        <?php if ($item['decision'] === 'selected'): ?>
                            <span class="pill-decision pill-selected">Selected</span>
                        <?php elseif ($item['decision'] === 'rejected'): ?>
                            <span class="pill-decision pill-rejected">Rejected</span>
                        <?php else: ?>
                            <span class="pill-decision pill-pending">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Offered salary">
                        <?= $item['offered_salary'] ? '₹' . number_format((float)$item['offered_salary'], 0) : '-' ?>
                    </td>
                    <td data-label="Joining date">
                        <?= $item['joining_date'] ? date('d M Y', strtotime($item['joining_date'])) : '-' ?>
                    </td>
                    <td data-label="Feedback">
                        <?php if ($hasFeedback): ?>
                            <span class="pill-feedback feedback-filled">Filled</span>
                        <?php else: ?>
                            <span class="pill-feedback feedback-pending">Pending</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Server-side Pagination -->
<?php if (!empty($result['total_pages']) && $result['total_pages'] > 1): ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; flex-wrap: wrap; gap: 12px;">
    <div style="font-size: 13.5px; color: var(--muted);">
        Showing <?= count($result['items']) ?> of <?= $result['total'] ?> interview forms
    </div>
    <div style="display: flex; gap: 6px;">
        <?php for ($p = 1; $p <= $result['total_pages']; $p++): ?>
            <a href="<?= url('/admin/interview-candidates?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>" 
               class="btn-action-outline" 
               style="<?= ($p === $result['page']) ? 'background:var(--brand); color:#FFFFFF; border-color:var(--brand);' : '' ?> min-width: 38px; justify-content: center;">
                <?= $p ?>
            </a>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<!-- Quiet Toast -->
<div class="quiet-toast" id="quietToast" role="alert">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
    <span id="toastMsg">New form received</span>
</div>

<!-- Automation Settings Modal (B5) -->
<div class="modal-overlay" id="automationModal" onclick="if(event.target===this) closeAutomationModal()">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Interview Automation Settings</h3>
            <button type="button" class="modal-close-btn" onclick="closeAutomationModal()" aria-label="Close modal">&times;</button>
        </div>

        <form method="POST" action="<?= url('/admin/interview/settings') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <!-- 1. HR Alert on New Form -->
            <div class="setting-group">
                <label class="setting-label">
                    <input type="checkbox" name="interview_email_hr_new_form" value="1" <?= Setting::get('interview_email_hr_new_form', 1) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--brand);">
                    <span>Email HR team when a new form is submitted</span>
                </label>
                <p class="setting-desc">Sends candidate name, post applied, mobile and a direct link to the record.</p>
                <div style="margin-top: 8px;">
                    <label style="font-size: 12.5px; font-weight: 600; color: var(--muted); display: block; margin-bottom: 4px;">Recipients (comma separated):</label>
                    <input type="text" name="interview_email_hr_recipients" class="filter-input" value="<?= e(Setting::get('interview_email_hr_recipients', 'hr@realtysmartzpathshala.in')) ?>" placeholder="hr@realtysmartzpathshala.in, manager@realtysmartzpathshala.in">
                </div>
            </div>

            <!-- 2. Candidate Selected Email -->
            <div class="setting-group">
                <label class="setting-label">
                    <input type="checkbox" name="interview_email_candidate_selected" value="1" <?= Setting::get('interview_email_candidate_selected', 0) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--brand);">
                    <span>Email candidate when Selected</span>
                </label>
                <p class="setting-desc">Includes position offered and joining date (never the salary). 24h deduplicated.</p>
                <div style="margin-top: 8px;">
                    <label style="font-size: 12.5px; font-weight: 600; color: var(--muted); display: block; margin-bottom: 4px;">Email Subject:</label>
                    <input type="text" name="interview_email_selected_subject" class="filter-input" value="<?= e(Setting::get('interview_email_selected_subject', 'Offer of Employment | Realty Smartz Pathshala')) ?>">
                </div>
                <div style="margin-top: 8px;">
                    <label style="font-size: 12.5px; font-weight: 600; color: var(--muted); display: block; margin-bottom: 4px;">Template Body ({name}, {position}, {joining_date}):</label>
                    <textarea name="interview_email_selected_body" class="filter-input" style="height: 80px; padding: 8px 12px;"><?= e(Setting::get('interview_email_selected_body', "Dear {name},\n\nWe are pleased to inform you that you have been selected for the position of {position} at Realty Smartz Pathshala.\n\nDate of Joining: {joining_date}.")) ?></textarea>
                </div>
            </div>

            <!-- 3. Candidate Rejected Email -->
            <div class="setting-group">
                <label class="setting-label">
                    <input type="checkbox" name="interview_email_candidate_rejected" value="1" <?= Setting::get('interview_email_candidate_rejected', 0) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--brand);">
                    <span>Email candidate when Rejected</span>
                </label>
                <p class="setting-desc">Short, polite acknowledgement without rejection reasons. 24h deduplicated.</p>
                <div style="margin-top: 8px;">
                    <label style="font-size: 12.5px; font-weight: 600; color: var(--muted); display: block; margin-bottom: 4px;">Email Subject:</label>
                    <input type="text" name="interview_email_rejected_subject" class="filter-input" value="<?= e(Setting::get('interview_email_rejected_subject', 'Application Update | Realty Smartz Pathshala')) ?>">
                </div>
                <div style="margin-top: 8px;">
                    <label style="font-size: 12.5px; font-weight: 600; color: var(--muted); display: block; margin-bottom: 4px;">Template Body ({name}, {position}):</label>
                    <textarea name="interview_email_rejected_body" class="filter-input" style="height: 70px; padding: 8px 12px;"><?= e(Setting::get('interview_email_rejected_body', "Dear {name},\n\nThank you for attending the interview at Realty Smartz Pathshala. We appreciate your interest; however, we have chosen to proceed with other candidates at this time.")) ?></textarea>
                </div>
            </div>

            <!-- 4. Telegram Bot Group Alerts -->
            <div class="setting-group" style="background: rgba(36, 129, 204, 0.05); border: 1px solid rgba(36, 129, 204, 0.25); border-radius: var(--r-md); padding: 16px;">
                <label class="setting-label" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="telegram_notifications_enabled" value="1" <?= Setting::get('telegram_notifications_enabled', 1) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: #2481CC;">
                    <span style="font-weight: 700; color: #1B365D; display: flex; align-items: center; gap: 6px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#2481CC"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.19-.08-.05-.19-.02-.27 0-.12.03-1.99 1.27-5.62 3.72-.53.36-1.01.54-1.44.53-.47-.01-1.38-.27-2.05-.49-.83-.27-1.48-.42-1.42-.88.03-.24.37-.49 1.02-.75 3.98-1.73 6.64-2.87 7.97-3.44 3.79-1.63 4.58-1.91 5.1-1.92.11 0 .37.03.54.17.14.12.18.28.2.45-.01.07-.01.17-.02.24z"/></svg>
                        Telegram Bot Group Alerts (Real-Time Automation)
                    </span>
                </label>
                <p class="setting-desc" style="color: #4A5568; margin-top: 4px;">
                    Instantly sends complete candidate details (Name, Contact, Post, Segment, HR, Location, Experience) into your Telegram group when a form is submitted.
                </p>

                <div style="margin-top: 12px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--text); display: block; margin-bottom: 4px;">
                            Telegram Bot Token:
                        </label>
                        <input type="text" name="telegram_bot_token" id="telegramBotTokenInput" class="filter-input" value="<?= e(Setting::get('telegram_bot_token', '')) ?>" placeholder="e.g. 7845129631:AAHk..." style="background:#FFFFFF; font-family:monospace; font-size:12.5px;">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--text); display: block; margin-bottom: 4px;">
                            Group Chat ID:
                        </label>
                        <input type="text" name="telegram_chat_id" id="telegramChatIdInput" class="filter-input" value="<?= e(Setting::get('telegram_chat_id', '')) ?>" placeholder="e.g. -1002345678901" style="background:#FFFFFF; font-family:monospace; font-size:12.5px;">
                    </div>
                </div>

                <div style="margin-top: 10px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                    <div style="font-size: 11.5px; color: var(--muted); line-height: 1.4;">
                        💡 <em>Tip: Add <code>@Interviewnotifybot</code> to your group, send any message, then click Auto-Detect!</em>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="btn-action-outline" style="background:#FFFFFF; font-size:12px; height:32px; border-color:#6B7280; color:#374151; font-weight:600;" onclick="detectTelegramChatId()" title="Fetch Chat ID automatically from recent group message">
                            🔍 Auto-Detect Group ID
                        </button>
                        <button type="button" class="btn-action-outline" style="background:#FFFFFF; font-size:12px; height:32px; border-color:#2481CC; color:#2481CC; font-weight:600;" onclick="sendTestTelegramMessage()">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.19-.08-.05-.19-.02-.27 0-.12.03-1.99 1.27-5.62 3.72-.53.36-1.01.54-1.44.53-.47-.01-1.38-.27-2.05-.49-.83-.27-1.48-.42-1.42-.88.03-.24.37-.49 1.02-.75 3.98-1.73 6.64-2.87 7.97-3.44 3.79-1.63 4.58-1.91 5.1-1.92.11 0 .37.03.54.17.14.12.18.28.2.45-.01.07-.01.17-.02.24z"/></svg>
                            Test Telegram Bot
                        </button>
                    </div>
                </div>
                <div id="telegramStatus" style="font-size: 12px; margin-top: 8px; font-weight: 600; display: none;"></div>
            </div>

            <!-- Test Email Section -->
            <div style="background: var(--surface-2); padding: 14px; border-radius: var(--r-md); margin-bottom: 20px;">
                <label style="font-size: 13px; font-weight: 600; color: var(--text); display: block; margin-bottom: 6px;">Send a Test Email</label>
                <div style="display: flex; gap: 8px;">
                    <input type="email" id="testEmailInput" placeholder="test@realtysmartzpathshala.in" class="filter-input" style="background:#FFFFFF;">
                    <button type="button" class="btn-action-outline" style="background:#FFFFFF; white-space:nowrap;" onclick="sendTestAutomationEmail()">Send Test</button>
                </div>
                <span id="testEmailStatus" style="font-size: 12px; margin-top: 4px; display: block;"></span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-action-outline" onclick="closeAutomationModal()">Cancel</button>
                <button type="submit" class="btn-action-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<!-- Manage HR Names Modal -->
<div class="modal-overlay" id="hrNamesModal" onclick="if(event.target===this) closeHrNamesModal()">
    <div class="modal-dialog" style="max-width: 480px;">
        <div class="modal-header">
            <h3>Manage Interview HR Names</h3>
            <button type="button" class="modal-close-btn" onclick="closeHrNamesModal()" aria-label="Close modal">&times;</button>
        </div>

        <p style="font-size: 13px; color: var(--muted); margin: 0 0 14px 0;">
            Add or remove HR names shown in the public Interview Form dropdown and admin filters.
        </p>

        <form onsubmit="addHrNameSubmit(event)" style="display: flex; gap: 8px; margin-bottom: 14px;">
            <input type="text" id="newHrNameInput" class="filter-input" placeholder="Enter HR full name..." maxlength="80" required style="flex: 1;">
            <button type="submit" id="addHrNameBtn" class="btn-action-primary" style="height: 40px; white-space: nowrap;">+ Add HR</button>
        </form>

        <div id="hrNameFeedback" style="display: none; font-size: 12.5px; margin-bottom: 12px; padding: 8px 12px; border-radius: 8px;"></div>

        <div id="hrNamesListContainer" style="display: flex; flex-direction: column; gap: 8px; max-height: 300px; overflow-y: auto;">
            <?php foreach ($hrNames as $hn): ?>
                <div class="hr-name-row" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border: 1px solid var(--line); border-radius: 10px; background: var(--bg);">
                    <span style="font-size: 14px; font-weight: 500; color: var(--text);"><?= e($hn) ?></span>
                    <button type="button" onclick="deleteHrNameItem(<?= htmlspecialchars(json_encode($hn), ENT_QUOTES, 'UTF-8') ?>)" class="btn-action-outline" style="height: 30px; padding: 0 10px; font-size: 12px; color: #C0392B; border-color: rgba(192,57,43,0.3);">Delete</button>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
            <button type="button" class="btn-action-outline" onclick="closeHrNamesModal()">Done</button>
        </div>
    </div>
</div>

<script>
let lastCursor = '<?= date('Y-m-d H:i:s') ?>';
let lastRefreshTime = Date.now();
let pollInterval = 4000;
let pollTimer = null;
let queuedNewRows = [];
let isTabVisible = !document.hidden;

// Relative time "Updated just now / 2 min ago" ticker
setInterval(() => {
    const elapsedSec = Math.floor((Date.now() - lastRefreshTime) / 1000);
    const updatedEl = document.getElementById('updatedText');
    if (elapsedSec < 30) {
        updatedEl.textContent = 'Updated just now';
    } else if (elapsedSec < 90) {
        updatedEl.textContent = 'Updated 1 min ago';
    } else {
        const mins = Math.floor(elapsedSec / 60);
        updatedEl.textContent = `Updated ${mins} min ago`;
    }
}, 5000);

// Document visibility tracking
document.addEventListener('visibilitychange', () => {
    isTabVisible = !document.hidden;
    if (isTabVisible) {
        pollUpdates();
    }
});

// Polling loop (every 4s, backs off to 30s on failure)
function startPolling() {
    clearTimeout(pollTimer);
    pollTimer = setTimeout(async () => {
        if (isTabVisible) {
            await pollUpdates();
        }
        startPolling();
    }, pollInterval);
}

async function pollUpdates() {
    try {
        const res = await fetch(`<?= url('/api/interview/updates') ?>?since=${encodeURIComponent(lastCursor)}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) throw new Error('Poll failed');
        const json = await res.json();
        if (json.success && json.data) {
            pollInterval = 4000; // Reset backoff
            handleLiveUpdates(json.data);
            if (json.data.server_timestamp) {
                lastCursor = json.data.server_timestamp;
            }
        }
    } catch (e) {
        pollInterval = 60000; // Back off to 60s
    }
}

function handleLiveUpdates(data) {
    // 1. Update filter chips live counts
    if (data.counts) {
        document.getElementById('count_all').textContent = data.counts.all;
        document.getElementById('count_pending').textContent = data.counts.pending;
        document.getElementById('count_selected').textContent = data.counts.selected;
        document.getElementById('count_rejected').textContent = data.counts.rejected;
    }

    // 2. Update sidebar badge
    const badge = document.getElementById('interviewSidebarBadge');
    if (badge && data.unopened !== undefined) {
        if (data.unopened > 0) {
            badge.textContent = data.unopened;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }

    // 3. Process new or changed rows
    const rows = data.rows || [];
    if (rows.length === 0) return;

    // Check if user has scrolled down or applied search/filters
    const isScrolledDown = window.scrollY > 150;
    const hasFilter = Boolean('<?= !empty($filters['search']) || !empty($filters['hr_name']) || !empty($filters['experience_type']) ?>');

    if (isScrolledDown || hasFilter) {
        // Show floating "N new, show" pill
        queuedNewRows.push(...rows);
        const pill = document.getElementById('newPillBanner');
        document.getElementById('newPillText').textContent = `${queuedNewRows.length} new form${queuedNewRows.length > 1 ? 's' : ''}, show`;
        pill.style.display = 'block';
    } else {
        // Insert new submissions at top with animation
        renderNewRows(rows);
    }

    // Quiet toast
    const latest = rows[0];
    showToast(`New form: ${latest.full_name}`);
}

function renderNewRows(rows) {
    const tbody = document.getElementById('interviewTableBody');
    const emptyRow = document.getElementById('emptyRow');
    if (emptyRow) emptyRow.remove();

    rows.forEach(item => {
        // Check if row already exists in table
        const existing = tbody.querySelector(`tr[data-id="${item.id}"]`);
        if (existing) {
            existing.remove();
        }

        const tr = document.createElement('tr');
        tr.className = 'unopened-row new-highlight';
        tr.setAttribute('data-id', item.id);
        tr.onclick = () => window.location.href = `<?= url('/admin/interview-candidates/') ?>${item.id}`;

        const decPill = (item.decision === 'selected') ? '<span class="pill-decision pill-selected">Selected</span>' :
                        (item.decision === 'rejected') ? '<span class="pill-decision pill-rejected">Rejected</span>' :
                        '<span class="pill-decision pill-pending">Pending</span>';

        const fbFilled = Boolean(item.feedback_hr || item.feedback_final);
        const fbPill = fbFilled ? '<span class="pill-feedback feedback-filled">Filled</span>' : '<span class="pill-feedback feedback-pending">Pending</span>';

        const subDate = item.submitted_at ? new Date(item.submitted_at.replace(' ', 'T')) : new Date();
        const dateStr = !isNaN(subDate.getTime()) ? subDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : (item.submitted_at || '');
        const timeStr = !isNaN(subDate.getTime()) ? subDate.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true }) : '';

        tr.innerHTML = `
            <td data-label="Name" class="mobile-main-header candidate-name-cell">
                <span class="new-dot" title="New application"></span>
                ${escapeHtml(item.full_name)}
            </td>
            <td data-label="Post applied">${escapeHtml(item.post_applied)}</td>
            <td data-label="Mobile">${escapeHtml(item.mobile)}</td>
            <td data-label="HR name">${escapeHtml(item.hr_name)}</td>
            <td data-label="Experience / Fresher">${capitalize(item.experience_type)}</td>
            <td data-label="Submitted" title="${item.submitted_at || ''}">
                <div style="font-weight: 500;">${dateStr}</div>
                <div style="font-size: 11.5px; color: var(--muted);">${timeStr}</div>
            </td>
            <td data-label="Decision">${decPill}</td>
            <td data-label="Offered salary">${item.offered_salary ? '₹' + Number(item.offered_salary).toLocaleString('en-IN') : '-'}</td>
            <td data-label="Joining date">${item.joining_date ? item.joining_date : '-'}</td>
            <td data-label="Feedback">${fbPill}</td>
        `;
        tbody.prepend(tr);
    });
}

function showNewSubmissionsNow() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('newPillBanner').style.display = 'none';
    if (queuedNewRows.length > 0) {
        renderNewRows(queuedNewRows);
        queuedNewRows = [];
    } else {
        manualRefresh();
    }
}

function showToast(text) {
    const toast = document.getElementById('quietToast');
    document.getElementById('toastMsg').textContent = text;
    toast.style.display = 'inline-flex';
    setTimeout(() => { toast.style.display = 'none'; }, 4000);
}

function manualRefresh() {
    const icon = document.getElementById('refreshIcon');
    const label = document.getElementById('refreshLabel');
    icon.style.animation = 'spin 0.6s linear infinite';
    label.textContent = 'Loading...';

    window.location.reload();
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function capitalize(s) {
    if (!s) return '';
    return s.charAt(0).toUpperCase() + s.slice(1);
}

// Modal handling
function openAutomationModal() {
    document.getElementById('automationModal').style.display = 'flex';
}
function closeAutomationModal() {
    document.getElementById('automationModal').style.display = 'none';
}

async function sendTestAutomationEmail() {
    const em = document.getElementById('testEmailInput').value.trim();
    const st = document.getElementById('testEmailStatus');
    if (!em) {
        st.textContent = 'Enter an email first.';
        st.style.color = 'var(--danger)';
        return;
    }
    st.textContent = 'Sending...';
    st.style.color = 'var(--muted)';

    try {
        const fd = new FormData();
        fd.append('action', 'send_test_email');
        fd.append('test_email', em);
        fd.append('csrf_token', '<?= csrf_token() ?>');

        const res = await fetch('<?= url('/admin/interview/settings') ?>', {
            method: 'POST',
            body: fd
        });
        const json = await res.json();
        if (json.success) {
            st.textContent = json.message;
            st.style.color = '#226B35';
        } else {
            st.textContent = json.error || 'Failed to send.';
            st.style.color = 'var(--danger)';
        }
    } catch(e) {
        st.textContent = 'Error dispatching test email.';
        st.style.color = 'var(--danger)';
    }
}

async function sendTestTelegramMessage() {
    const token = document.getElementById('telegramBotTokenInput').value.trim();
    const chatId = document.getElementById('telegramChatIdInput').value.trim();
    const st = document.getElementById('telegramStatus');
    st.style.display = 'block';

    if (!token) {
        st.textContent = '⚠️ Please enter your Telegram Bot Token.';
        st.style.color = 'var(--danger)';
        return;
    }
    if (!chatId) {
        st.textContent = '⚠️ Please enter your Telegram Group Chat ID.';
        st.style.color = 'var(--danger)';
        return;
    }

    st.textContent = 'Testing connection with Telegram...';
    st.style.color = 'var(--muted)';

    try {
        const fd = new FormData();
        fd.append('action', 'send_test_telegram');
        fd.append('telegram_bot_token', token);
        fd.append('telegram_chat_id', chatId);
        fd.append('csrf_token', '<?= csrf_token() ?>');

        const res = await fetch('<?= url('/admin/interview/settings') ?>', {
            method: 'POST',
            body: fd
        });
        const json = await res.json();
        if (json.success) {
            st.innerHTML = '✅ <strong>Connected!</strong> ' + (json.message || 'Test message received in Telegram group.') + (json.bot_username ? ' (@' + json.bot_username + ')' : '');
            st.style.color = '#226B35';
        } else {
            st.innerHTML = '❌ ' + (json.error || 'Failed to connect to Telegram.');
            st.style.color = 'var(--danger)';
        }
    } catch(e) {
        st.textContent = 'Error connecting to server for Telegram test.';
        st.style.color = 'var(--danger)';
    }
}

async function detectTelegramChatId() {
    const token = document.getElementById('telegramBotTokenInput').value.trim();
    const st = document.getElementById('telegramStatus');
    st.style.display = 'block';

    if (!token) {
        st.textContent = '⚠️ Please enter your Telegram Bot Token first.';
        st.style.color = 'var(--danger)';
        return;
    }

    st.textContent = 'Checking Telegram for recent messages in groups where bot was added...';
    st.style.color = 'var(--muted)';

    try {
        const fd = new FormData();
        fd.append('action', 'detect_telegram_chats');
        fd.append('telegram_bot_token', token);
        fd.append('csrf_token', '<?= csrf_token() ?>');

        const res = await fetch('<?= url('/admin/interview/settings') ?>', {
            method: 'POST',
            body: fd
        });
        const json = await res.json();
        if (json.success && json.chats && json.chats.length > 0) {
            const chat = json.chats[0];
            document.getElementById('telegramChatIdInput').value = chat.id;
            st.innerHTML = '✅ Found Group: <strong>' + (chat.title || chat.id) + '</strong> (ID: <code>' + chat.id + '</code>). Automatically filled in!';
            st.style.color = '#226B35';
        } else {
            st.innerHTML = 'ℹ️ No recent messages found. Please <strong>1) Add @Interviewnotifybot to your group</strong>, and <strong>2) Send any message</strong> (e.g. "test") in that group, then click Auto-Detect again!';
            st.style.color = '#D97706';
        }
    } catch(e) {
        st.textContent = 'Error contacting server to detect Telegram chats.';
        st.style.color = 'var(--danger)';
    }
}

// Start polling on load
startPolling();

function openHrNamesModal() {
    document.getElementById('hrNamesModal').classList.add('open');
    setTimeout(() => document.getElementById('newHrNameInput')?.focus(), 100);
}
function closeHrNamesModal() {
    document.getElementById('hrNamesModal').classList.remove('open');
}

function showHrFeedback(msg, isError) {
    const fb = document.getElementById('hrNameFeedback');
    fb.textContent = msg;
    fb.style.display = 'block';
    fb.style.background = isError ? '#FEE2E2' : '#DCFCE7';
    fb.style.color = isError ? '#991B1B' : '#166534';
}

function renderHrNamesList(names) {
    const container = document.getElementById('hrNamesListContainer');
    container.innerHTML = '';
    names.forEach(name => {
        const row = document.createElement('div');
        row.className = 'hr-name-row';
        row.style.cssText = 'display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border: 1px solid var(--line); border-radius: 10px; background: var(--bg);';
        const span = document.createElement('span');
        span.style.cssText = 'font-size: 14px; font-weight: 500; color: var(--text);';
        span.textContent = name;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn-action-outline';
        btn.style.cssText = 'height: 30px; padding: 0 10px; font-size: 12px; color: #C0392B; border-color: rgba(192,57,43,0.3);';
        btn.textContent = 'Delete';
        btn.onclick = () => deleteHrNameItem(name);
        row.appendChild(span);
        row.appendChild(btn);
        container.appendChild(row);
    });

    // Sync filter dropdown
    const sel = document.getElementById('hrNameFilterSelect');
    if (sel) {
        const prev = sel.value;
        sel.innerHTML = '<option value="">All HR Names</option>';
        names.forEach(name => {
            const opt = document.createElement('option');
            opt.value = name;
            opt.textContent = name;
            if (name === prev) opt.selected = true;
            sel.appendChild(opt);
        });
    }
}

async function addHrNameSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('newHrNameInput');
    const btn = document.getElementById('addHrNameBtn');
    const name = input.value.trim();
    if (!name) return;

    btn.disabled = true;
    try {
        const fd = new FormData();
        fd.append('hr_name', name);
        fd.append('csrf_token', '<?= csrf_token() ?>');
        const res = await fetch('<?= url('/admin/interview/hr-names/add') ?>', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
            input.value = '';
            renderHrNamesList(json.hr_names);
            showHrFeedback('HR name added successfully!', false);
        } else {
            showHrFeedback(json.error || 'Could not add HR name.', true);
        }
    } catch (err) {
        showHrFeedback('Network error while adding HR name.', true);
    } finally {
        btn.disabled = false;
    }
}

async function deleteHrNameItem(name) {
    if (!confirm('Remove "' + name + '" from the HR names list?')) return;
    try {
        const fd = new FormData();
        fd.append('hr_name', name);
        fd.append('csrf_token', '<?= csrf_token() ?>');
        const res = await fetch('<?= url('/admin/interview/hr-names/delete') ?>', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
            renderHrNamesList(json.hr_names);
            showHrFeedback('HR name removed.', false);
        } else {
            showHrFeedback(json.error || 'Could not delete HR name.', true);
        }
    } catch (err) {
        showHrFeedback('Network error while deleting HR name.', true);
    }
}
</script>

<?php
$content = ob_get_clean();
require APP_PATH . '/views/layouts/admin.php';
?>
