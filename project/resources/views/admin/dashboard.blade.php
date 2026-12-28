@extends('layouts.admin')

@section('styles')
<style>
/* Override admin theme conflicts */
.content-area.admin-dashboard {
    --dash-bg: #f1f5f9;
    --dash-card: #ffffff;
    --dash-text: #0f172a;
    --dash-muted: #64748b;
    --dash-border: #e2e8f0;
    --dash-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.06);
    width: 100% !important;
    max-width: 100% !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    padding: 24px !important;
    box-sizing: border-box !important;
    background: var(--dash-bg) !important;
    min-height: calc(100vh - 70px);
}

.admin-dashboard *,
.admin-dashboard *::before,
.admin-dashboard *::after {
    box-sizing: border-box;
}

.admin-dashboard p {
    margin-bottom: 0;
}

/* Hero */
.admin-dashboard .dash-hero {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 45%, #7c3aed 100%);
    border-radius: 16px;
    color: #fff !important;
    padding: 26px 30px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    box-shadow: 0 12px 40px rgba(37, 99, 235, 0.22);
    position: relative;
    overflow: hidden;
}
.admin-dashboard .dash-hero h1,
.admin-dashboard .dash-hero p,
.admin-dashboard .dash-hero strong,
.admin-dashboard .dash-hero span {
    color: #fff !important;
}
.admin-dashboard .dash-hero::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    pointer-events: none;
}
.admin-dashboard .dash-hero__title {
    font-size: 1.55rem;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.02em;
    line-height: 1.25;
    color: #fff !important;
}
.admin-dashboard .dash-hero__sub {
    margin: 0;
    opacity: 0.92;
    font-size: 0.92rem;
    line-height: 1.45;
    color: #fff !important;
}
.admin-dashboard .dash-hero__meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
}
.admin-dashboard .dash-hero__avatar {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.35);
}
.admin-dashboard .dash-hero__badge {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.8rem;
    line-height: 1.35;
    color: #fff !important;
}
.admin-dashboard .dash-hero__badge strong {
    display: block;
    font-size: 0.92rem;
    margin-bottom: 2px;
    color: #fff !important;
}

/* Alerts */
.admin-dashboard .dash-alerts {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}
.admin-dashboard .dash-alert {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 14px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    min-height: 44px;
    transition: transform 0.15s ease;
}
.admin-dashboard .dash-alert:hover {
    transform: translateY(-1px);
    text-decoration: none;
}
.admin-dashboard .dash-alert--danger  { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.admin-dashboard .dash-alert--warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.admin-dashboard .dash-alert--info    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

/* Traffic sources */
.admin-dashboard .dash-traffic {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 16px;
    box-shadow: var(--dash-shadow);
    padding: 18px 22px;
    margin-bottom: 20px;
}
.admin-dashboard .dash-traffic__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.admin-dashboard .dash-traffic__title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--dash-text);
}
.admin-dashboard .dash-traffic__sub {
    margin: 2px 0 0;
    font-size: 0.8rem;
    color: var(--dash-muted);
}
.admin-dashboard .dash-traffic__btn {
    border: none;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: #fff !important;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 9px 16px;
    border-radius: 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.admin-dashboard .dash-traffic__grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 12px;
}
.admin-dashboard .dash-traffic-card {
    background: #f8fafc;
    border: 1px solid var(--dash-border);
    border-radius: 12px;
    padding: 14px;
}
.admin-dashboard .dash-traffic-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
}
.admin-dashboard .dash-traffic-card__brand {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}
.admin-dashboard .dash-traffic-card__icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.9rem;
}
.admin-dashboard .dash-traffic-card__label {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--dash-text);
}
.admin-dashboard .dash-traffic-card__count {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--dash-text);
}
.admin-dashboard .dash-traffic-card__bar {
    height: 5px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 6px;
}
.admin-dashboard .dash-traffic-card__bar span {
    display: block;
    height: 100%;
    border-radius: 999px;
}
.admin-dashboard .dash-traffic-card__pct {
    font-size: 0.72rem;
    color: var(--dash-muted);
    font-weight: 600;
}
.admin-dashboard .dash-traffic-empty {
    text-align: center;
    padding: 24px;
    color: var(--dash-muted);
    font-size: 0.88rem;
}

/* Traffic Source Modal — standalone (modal renders outside .admin-dashboard) */
.traffic-modal {
    --tm-bg: #f8fafc;
    --tm-card: #ffffff;
    --tm-text: #0f172a;
    --tm-muted: #64748b;
    --tm-border: #e2e8f0;
}
.traffic-modal .modal-dialog {
    max-width: 720px;
}
.traffic-modal .modal-content {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);
    background: var(--tm-bg);
}
.traffic-modal__hero {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #7c3aed 100%);
    padding: 24px 28px 22px;
    position: relative;
    overflow: hidden;
}
.traffic-modal__hero::before {
    content: '';
    position: absolute;
    right: -30px;
    top: -30px;
    width: 140px;
    height: 140px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    pointer-events: none;
}
.traffic-modal__hero-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    position: relative;
    z-index: 1;
}
.traffic-modal__hero-title {
    margin: 0 0 4px;
    font-size: 1.15rem;
    font-weight: 800;
    color: #fff !important;
    letter-spacing: -0.02em;
}
.traffic-modal__hero-sub {
    margin: 0;
    font-size: 0.82rem;
    color: rgba(255,255,255,0.85) !important;
}
.traffic-modal__close {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff !important;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1.1rem;
    line-height: 1;
    flex-shrink: 0;
    transition: background 0.2s;
}
.traffic-modal__close:hover { background: rgba(255,255,255,0.25); }
.traffic-modal__summary {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 18px;
    position: relative;
    z-index: 1;
}
.traffic-modal__summary-item {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 12px;
    padding: 12px 14px;
}
.traffic-modal__summary-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: rgba(255,255,255,0.75) !important;
    margin-bottom: 4px;
    font-weight: 600;
}
.traffic-modal__summary-value {
    font-size: 1.35rem;
    font-weight: 800;
    color: #fff !important;
    line-height: 1.2;
}
.traffic-modal .modal-body {
    padding: 0;
}
.traffic-modal__tabs {
    display: flex;
    gap: 8px;
    padding: 16px 20px 0;
    background: var(--tm-bg);
}
.traffic-modal__tab {
    flex: 1;
    border: 1px solid var(--tm-border);
    background: var(--tm-card);
    color: var(--tm-muted);
    font-size: 0.82rem;
    font-weight: 600;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.traffic-modal__tab i { font-size: 0.85rem; }
.traffic-modal__tab:hover {
    border-color: #93c5fd;
    color: #2563eb;
}
.traffic-modal__tab.is-active {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    border-color: transparent;
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
}
.traffic-modal__panels {
    padding: 16px 20px 20px;
}
.traffic-modal__panel { display: none; }
.traffic-modal__panel.is-active { display: block; }
.traffic-modal__layout {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 16px;
    align-items: start;
}
.traffic-modal__chart-box {
    background: var(--tm-card);
    border: 1px solid var(--tm-border);
    border-radius: 14px;
    padding: 14px;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
.traffic-modal__chart-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
}
.traffic-modal__chart-wrap canvas {
    width: 100% !important;
    height: 100% !important;
}
.traffic-modal__chart-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.traffic-modal__chart-total {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--tm-text);
    line-height: 1.2;
}
.traffic-modal__chart-label {
    font-size: 0.68rem;
    color: var(--tm-muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.traffic-modal__list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.traffic-modal__item {
    background: var(--tm-card);
    border: 1px solid var(--tm-border);
    border-radius: 12px;
    padding: 12px 14px;
    display: grid;
    grid-template-columns: 40px 1fr auto;
    align-items: center;
    gap: 12px;
    transition: box-shadow 0.2s, border-color 0.2s;
}
.traffic-modal__item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15,23,42,0.06);
}
.traffic-modal__item-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.95rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}
.traffic-modal__item-body { min-width: 0; }
.traffic-modal__item-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--tm-text);
    margin-bottom: 6px;
}
.traffic-modal__item-bar {
    height: 6px;
    background: #f1f5f9;
    border-radius: 999px;
    overflow: hidden;
}
.traffic-modal__item-bar span {
    display: block;
    height: 100%;
    border-radius: 999px;
    transition: width 0.6s ease;
}
.traffic-modal__item-stats {
    text-align: right;
    min-width: 56px;
}
.traffic-modal__item-count {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--tm-text);
    line-height: 1.2;
}
.traffic-modal__item-pct {
    font-size: 0.72rem;
    color: var(--tm-muted);
    font-weight: 600;
}
.traffic-modal__empty {
    text-align: center;
    padding: 40px 24px;
    background: var(--tm-card);
    border: 1px dashed var(--tm-border);
    border-radius: 14px;
}
.traffic-modal__empty-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 14px;
    background: #eff6ff;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2563eb;
    font-size: 1.4rem;
}
.traffic-modal__empty-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--tm-text);
    margin-bottom: 6px;
}
.traffic-modal__empty-text {
    font-size: 0.82rem;
    color: var(--tm-muted);
    margin: 0;
}
@media (max-width: 640px) {
    .traffic-modal__layout {
        grid-template-columns: 1fr;
    }
    .traffic-modal__chart-box {
        max-width: 220px;
        margin: 0 auto;
    }
    .traffic-modal__summary {
        grid-template-columns: 1fr;
    }
}

/* Stats — fixed 4 columns */
.admin-dashboard .dash-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}
.admin-dashboard .dash-stat {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 14px;
    box-shadow: var(--dash-shadow);
    padding: 18px 18px 16px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) 44px;
    align-items: center;
    gap: 10px;
    min-height: 96px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.admin-dashboard .dash-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
}
.admin-dashboard .dash-stat__label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--dash-muted);
    margin-bottom: 8px;
    line-height: 1.3;
}
.admin-dashboard .dash-stat__value {
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--dash-text);
    line-height: 1;
}
.admin-dashboard .dash-stat__icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.05rem;
}
.admin-dashboard .dash-stat--blue   .dash-stat__icon { background: #eff6ff; color: #2563eb; }
.admin-dashboard .dash-stat--green  .dash-stat__icon { background: #ecfdf5; color: #059669; }
.admin-dashboard .dash-stat--purple .dash-stat__icon { background: #f5f3ff; color: #7c3aed; }
.admin-dashboard .dash-stat--orange .dash-stat__icon { background: #fff7ed; color: #ea580c; }
.admin-dashboard .dash-stat--red    .dash-stat__icon { background: #fef2f2; color: #dc2626; }
.admin-dashboard .dash-stat--teal   .dash-stat__icon { background: #ecfeff; color: #0891b2; }
.admin-dashboard .dash-stat--indigo .dash-stat__icon { background: #eef2ff; color: #4f46e5; }
.admin-dashboard .dash-stat--slate  .dash-stat__icon { background: #f1f5f9; color: #475569; }

/* All options — single grid */
.admin-dashboard .dash-all-grid {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 16px;
    box-shadow: var(--dash-shadow);
    padding: 20px 22px 22px;
    margin-bottom: 20px;
}
.admin-dashboard .dash-all-grid__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f5f9;
}
.admin-dashboard .dash-all-grid__title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: var(--dash-text);
}
.admin-dashboard .dash-all-grid__count {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--dash-muted);
    background: #f1f5f9;
    padding: 5px 12px;
    border-radius: 999px;
}

/* Quick links — fixed 4 columns, equal height */
.admin-dashboard .dash-links {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}
.admin-dashboard .dash-link {
    position: relative;
    background: #f8fafc;
    border: 1px solid var(--dash-border);
    border-radius: 12px;
    padding: 14px 34px 14px 14px;
    display: grid;
    grid-template-columns: 40px minmax(0, 1fr);
    gap: 12px;
    align-items: center;
    min-height: 76px;
    text-decoration: none;
    color: var(--dash-text);
    transition: all 0.2s ease;
}
.admin-dashboard .dash-link:hover {
    border-color: #93c5fd;
    background: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.1);
    text-decoration: none;
    color: var(--dash-text);
}
.admin-dashboard .dash-link__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid var(--dash-border);
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
}
.admin-dashboard .dash-link:hover .dash-link__icon {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #2563eb;
}
.admin-dashboard .dash-link__text {
    min-width: 0;
}
.admin-dashboard .dash-link__title {
    font-size: 0.86rem;
    font-weight: 600;
    margin: 0 0 3px;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.admin-dashboard .dash-link__meta {
    font-size: 0.74rem;
    color: var(--dash-muted);
    margin: 0;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.admin-dashboard .dash-link__badge {
    position: absolute;
    top: 8px;
    right: 26px;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 999px;
    line-height: 1.4;
}
.admin-dashboard .dash-link__badge--danger  { background: #fef2f2; color: #dc2626; }
.admin-dashboard .dash-link__badge--warning { background: #fffbeb; color: #d97706; }
.admin-dashboard .dash-link__badge--success { background: #ecfdf5; color: #059669; }
.admin-dashboard .dash-link__arrow {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #cbd5e1;
    font-size: 0.72rem;
}
.admin-dashboard .dash-link:hover .dash-link__arrow { color: #2563eb; }

/* Panels / tables */
.admin-dashboard .dash-panel-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-top: 4px;
}
.admin-dashboard .dash-panel {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 14px;
    box-shadow: var(--dash-shadow);
    overflow: hidden;
}
.admin-dashboard .dash-panel__head {
    padding: 16px 20px;
    border-bottom: 1px solid var(--dash-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.admin-dashboard .dash-panel__title {
    margin: 0;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--dash-text);
}
.admin-dashboard .dash-panel__badge {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
}
.admin-dashboard .dash-table-wrap {
    overflow-x: auto;
}
.admin-dashboard .dash-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.admin-dashboard .dash-table thead th {
    background: #f8fafc;
    color: var(--dash-muted);
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 11px 20px;
    border-bottom: 1px solid var(--dash-border);
    white-space: nowrap;
}
.admin-dashboard .dash-table tbody td {
    padding: 12px 20px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.84rem;
    color: var(--dash-text);
    vertical-align: middle;
}
.admin-dashboard .dash-table tbody tr:last-child td { border-bottom: none; }
.admin-dashboard .dash-table tbody tr:hover { background: #fafbfc; }
.admin-dashboard .dash-empty {
    padding: 32px 20px;
    text-align: center;
    color: var(--dash-muted);
    font-size: 0.88rem;
}
.admin-dashboard .dash-empty i {
    display: block;
    font-size: 1.4rem;
    margin-bottom: 8px;
    opacity: 0.4;
}

.admin-dashboard .dash-panel--income {
    overflow: hidden;
    position: relative;
}
.admin-dashboard .dash-panel--income::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563eb, #7c3aed);
}
.admin-dashboard .dash-panel--income .dash-panel__head {
    padding: 20px 24px 12px;
    border-bottom: none;
}
.admin-dashboard .dash-panel--income .dash-panel__title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}
.admin-dashboard .dash-panel--income .dash-panel__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #eff6ff, #f5f3ff);
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}
.admin-dashboard .dash-panel--income .dash-panel__subtitle {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: var(--dash-muted);
    font-weight: 500;
}
.admin-dashboard .dash-panel--income .dash-panel__total {
    text-align: right;
}
.admin-dashboard .dash-panel--income .dash-panel__total-label {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--dash-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.admin-dashboard .dash-panel--income .dash-panel__total-value {
    font-size: 1.35rem;
    font-weight: 800;
    color: #2563eb;
    line-height: 1.2;
    margin-top: 2px;
}
.admin-dashboard .dash-chart-wrap {
    padding: 0 20px 20px 24px;
    height: 360px;
    position: relative;
}
.admin-dashboard .dash-chart-wrap canvas {
    width: 100% !important;
    height: 100% !important;
    display: block;
}

@media (max-width: 1400px) {
    .admin-dashboard .dash-stat-grid,
    .admin-dashboard .dash-links,
    .admin-dashboard .dash-alerts {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 1100px) {
    .admin-dashboard .dash-stat-grid,
    .admin-dashboard .dash-links,
    .admin-dashboard .dash-alerts {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .admin-dashboard .dash-panel-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767px) {
    .content-area.admin-dashboard { padding: 16px !important; }
    .admin-dashboard .dash-hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px 18px;
    }
    .admin-dashboard .dash-hero__meta { width: 100%; justify-content: space-between; }
    .admin-dashboard .dash-stat-grid,
    .admin-dashboard .dash-links,
    .admin-dashboard .dash-alerts {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('content')
@php
    $user = Auth::guard('admin')->user();
    $s = $stats;
@endphp

<div class="content-area admin-dashboard">

    {{-- Hero --}}
    <div class="dash-hero">
        <div>
            <h1 class="dash-hero__title">{{ __('Welcome back') }}, {{ $user->name }}!</h1>
            <p class="dash-hero__sub">{{ __('Manage your entire platform from one control center.') }}</p>
        </div>
        <div class="dash-hero__meta">
            <img class="dash-hero__avatar"
                 src="{{ $user->photo ? asset_image('assets/images/admin/'.$user->photo) : asset_image('assets/images/noimage.png') }}"
                 alt="{{ $user->name }}">
            <div class="dash-hero__badge">
                <strong>{{ now()->format('d M Y') }}</strong>
                {{ now()->format('h:i A') }}
                &middot; {{ $isSuper ? __('Super Admin') : __('Admin') }}
            </div>
        </div>
    </div>

    {{-- Alerts + Total Views --}}
    <div class="dash-alerts">
        @if($s['pending_tickets'] > 0)
            <a href="{{ route('admin.tickets.index') }}" class="dash-alert dash-alert--danger">
                <i class="fas fa-headset"></i> {{ $s['pending_tickets'] }} {{ __('Pending Tickets') }}
            </a>
        @endif
        @if($s['pending_payments'] > 0)
            <a href="{{ route('admin.payments.index') }}" class="dash-alert dash-alert--warning">
                <i class="fas fa-money-check-alt"></i> {{ $s['pending_payments'] }} {{ __('Pending Payments') }}
            </a>
        @endif
        <div class="dash-alert dash-alert--info">
            <i class="fas fa-eye"></i> {{ number_format($traffic['total_views']) }} {{ __('Total Website Views') }}
        </div>
    </div>

    {{-- Traffic Sources --}}
    <div class="dash-traffic">
        <div class="dash-traffic__head">
            <div>
                <h2 class="dash-traffic__title">{{ __('Traffic Sources') }}</h2>
                <p class="dash-traffic__sub">
                    {{ __('Product page views') }}: <strong>{{ number_format($traffic['product_views']) }}</strong>
                </p>
            </div>
            <button type="button" class="dash-traffic__btn" data-toggle="modal" data-target="#trafficSourceModal">
                <i class="fas fa-chart-pie"></i> {{ __('Traffic Source') }}
            </button>
        </div>
        @if(count($traffic['sources']))
            <div class="dash-traffic__grid">
                @foreach(array_slice($traffic['sources'], 0, 6) as $source)
                    <div class="dash-traffic-card">
                        <div class="dash-traffic-card__top">
                            <div class="dash-traffic-card__brand">
                                <span class="dash-traffic-card__icon" style="background:{{ $source['color'] }}">
                                    <i class="{{ $source['icon'] }}"></i>
                                </span>
                                <span class="dash-traffic-card__label">{{ $source['label'] }}</span>
                            </div>
                            <span class="dash-traffic-card__count">{{ number_format($source['count']) }}</span>
                        </div>
                        <div class="dash-traffic-card__bar">
                            <span style="width:{{ min($source['percent'], 100) }}%;background:{{ $source['color'] }}"></span>
                        </div>
                        <div class="dash-traffic-card__pct">{{ $source['percent'] }}%</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="dash-traffic-empty">
                <i class="fas fa-chart-line"></i>
                {{ __('No traffic data yet. Views will appear when visitors browse your website.') }}
            </div>
        @endif
    </div>

    {{-- Key stats --}}
    <div class="dash-stat-grid">
        <div class="dash-stat dash-stat--blue">
            <div>
                <div class="dash-stat__label">{{ __('Total Users') }}</div>
                <div class="dash-stat__value">{{ number_format($total_users) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-users"></i></div>
        </div>
        <div class="dash-stat dash-stat--green">
            <div>
                <div class="dash-stat__label">{{ __('New (30 Days)') }}</div>
                <div class="dash-stat__value">{{ number_format($new_users_30) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-user-plus"></i></div>
        </div>
        <div class="dash-stat dash-stat--purple">
            <div>
                <div class="dash-stat__label">{{ __('Products') }}</div>
                <div class="dash-stat__value">{{ number_format($s['products']) }}</div>
                @if($traffic['product_views'] > 0)
                    <div style="font-size:0.72rem;color:#64748b;margin-top:4px;font-weight:600">
                        <i class="fas fa-eye"></i> {{ number_format($traffic['product_views']) }} {{ __('views') }}
                    </div>
                @endif
            </div>
            <div class="dash-stat__icon"><i class="fas fa-box-open"></i></div>
        </div>
        <div class="dash-stat dash-stat--orange">
            <div>
                <div class="dash-stat__label">{{ __('Subscriptions') }}</div>
                <div class="dash-stat__value">{{ number_format($s['licenses']) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-key"></i></div>
        </div>
        <div class="dash-stat dash-stat--teal">
            <div>
                <div class="dash-stat__label">{{ __('Customers') }}</div>
                <div class="dash-stat__value">{{ number_format($s['customers']) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-user-friends"></i></div>
        </div>
        <div class="dash-stat dash-stat--indigo">
            <div>
                <div class="dash-stat__label">{{ __('Subscribers') }}</div>
                <div class="dash-stat__value">{{ number_format($subscribers_count) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-envelope-open-text"></i></div>
        </div>
        <div class="dash-stat dash-stat--slate">
            <div>
                <div class="dash-stat__label">{{ __('Admins') }}</div>
                <div class="dash-stat__value">{{ number_format($total_admins) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-user-shield"></i></div>
        </div>
        <div class="dash-stat dash-stat--red">
            <div>
                <div class="dash-stat__label">{{ __('Pending Actions') }}</div>
                <div class="dash-stat__value">{{ number_format($pending_total) }}</div>
            </div>
            <div class="dash-stat__icon"><i class="fas fa-bell"></i></div>
        </div>
    </div>

    {{-- All options — single grid --}}
    <div class="dash-all-grid">
        <div class="dash-all-grid__head">
            <h2 class="dash-all-grid__title">{{ __('All Options') }}</h2>
            <span class="dash-all-grid__count">{{ count($quickLinks) }} {{ __('modules') }}</span>
        </div>
        <div class="dash-links">
            @foreach($quickLinks as $link)
                <a href="{{ route($link['route']) }}" class="dash-link">
                    <div class="dash-link__icon"><i class="{{ $link['icon'] }}"></i></div>
                    <div class="dash-link__text">
                        <p class="dash-link__title">{{ $link['title'] }}</p>
                        @if(!empty($link['meta']))
                            <p class="dash-link__meta">{{ $link['meta'] }}</p>
                        @endif
                    </div>
                    @if(!empty($link['badge']))
                        <span class="dash-link__badge dash-link__badge--{{ $link['badgeType'] ?? 'warning' }}">{{ $link['badge'] }}</span>
                    @endif
                    <i class="fas fa-chevron-right dash-link__arrow"></i>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Recent activity --}}
    @if($isSuper)
    <div class="dash-panel-grid">
        <div class="dash-panel">
            <div class="dash-panel__head">
                <h2 class="dash-panel__title">{{ __('Recent Users') }}</h2>
                <span class="dash-panel__badge">{{ __('Last 10') }}</span>
            </div>
            @if($recent_users->count())
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Joined') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_users as $recentUser)
                                <tr>
                                    <td>{{ $recentUser->name ?? '—' }}</td>
                                    <td>{{ $recentUser->email }}</td>
                                    <td>{{ $recentUser->created_at?->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="dash-empty">
                    <i class="fas fa-users"></i>
                    {{ __('No users found yet.') }}
                </div>
            @endif
        </div>

        <div class="dash-panel dash-panel--income">
            <div class="dash-panel__head">
                <div class="dash-panel__title-wrap">
                    <div class="dash-panel__icon"><i class="fas fa-chart-area"></i></div>
                    <div>
                        <h2 class="dash-panel__title">{{ __('Income Overview') }}</h2>
                        <p class="dash-panel__subtitle">{{ __('Daily earnings — last 30 days') }}</p>
                    </div>
                </div>
                <div class="dash-panel__total">
                    <div class="dash-panel__total-label">{{ __('Total Income') }}</div>
                    <div class="dash-panel__total-value">৳{{ number_format($incomeChart['total'], 2) }}</div>
                </div>
            </div>
            <div class="dash-chart-wrap">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- Traffic Source Modal --}}
<div class="modal fade traffic-modal" id="trafficSourceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="traffic-modal__hero">
                <div class="traffic-modal__hero-top">
                    <div>
                        <h5 class="traffic-modal__hero-title"><i class="fas fa-chart-pie mr-2"></i>{{ __('Traffic Source Analytics') }}</h5>
                        <p class="traffic-modal__hero-sub">{{ __('See where your visitors come from') }}</p>
                    </div>
                    <button type="button" class="traffic-modal__close" data-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                <div class="traffic-modal__summary">
                    <div class="traffic-modal__summary-item">
                        <div class="traffic-modal__summary-label">{{ __('Total Views') }}</div>
                        <div class="traffic-modal__summary-value">{{ number_format($traffic['total_views']) }}</div>
                    </div>
                    <div class="traffic-modal__summary-item">
                        <div class="traffic-modal__summary-label">{{ __('Product Views') }}</div>
                        <div class="traffic-modal__summary-value">{{ number_format($traffic['product_views']) }}</div>
                    </div>
                </div>
            </div>

            <div class="modal-body">
                <div class="traffic-modal__tabs">
                    <button type="button" class="traffic-modal__tab is-active" data-tab="all">
                        <i class="fas fa-globe"></i> {{ __('All Website') }}
                    </button>
                    <button type="button" class="traffic-modal__tab" data-tab="product">
                        <i class="fas fa-box-open"></i> {{ __('Product Pages') }}
                    </button>
                </div>

                <div class="traffic-modal__panels">
                    {{-- All Traffic --}}
                    <div class="traffic-modal__panel is-active" data-panel="all">
                        @if(count($traffic['sources']))
                            <div class="traffic-modal__layout">
                                <div class="traffic-modal__chart-box">
                                    <div class="traffic-modal__chart-wrap">
                                        <canvas id="trafficChartAll"></canvas>
                                        <div class="traffic-modal__chart-center">
                                            <div class="traffic-modal__chart-total">{{ number_format($traffic['total_views']) }}</div>
                                            <div class="traffic-modal__chart-label">{{ __('Views') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="traffic-modal__list">
                                    @foreach($traffic['sources'] as $source)
                                        <div class="traffic-modal__item">
                                            <div class="traffic-modal__item-icon" style="background:{{ $source['color'] }}">
                                                <i class="{{ $source['icon'] }}"></i>
                                            </div>
                                            <div class="traffic-modal__item-body">
                                                <div class="traffic-modal__item-name">{{ $source['label'] }}</div>
                                                <div class="traffic-modal__item-bar">
                                                    <span style="width:{{ min($source['percent'], 100) }}%;background:{{ $source['color'] }}"></span>
                                                </div>
                                            </div>
                                            <div class="traffic-modal__item-stats">
                                                <div class="traffic-modal__item-count">{{ number_format($source['count']) }}</div>
                                                <div class="traffic-modal__item-pct">{{ $source['percent'] }}%</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="traffic-modal__empty">
                                <div class="traffic-modal__empty-icon"><i class="fas fa-chart-line"></i></div>
                                <div class="traffic-modal__empty-title">{{ __('No traffic data yet') }}</div>
                                <p class="traffic-modal__empty-text">{{ __('Views will appear when visitors browse your website.') }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Product Traffic --}}
                    <div class="traffic-modal__panel" data-panel="product">
                        @if(count($traffic['product_sources']))
                            <div class="traffic-modal__layout">
                                <div class="traffic-modal__chart-box">
                                    <div class="traffic-modal__chart-wrap">
                                        <canvas id="trafficChartProduct"></canvas>
                                        <div class="traffic-modal__chart-center">
                                            <div class="traffic-modal__chart-total">{{ number_format($traffic['product_views']) }}</div>
                                            <div class="traffic-modal__chart-label">{{ __('Product') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="traffic-modal__list">
                                    @foreach($traffic['product_sources'] as $source)
                                        <div class="traffic-modal__item">
                                            <div class="traffic-modal__item-icon" style="background:{{ $source['color'] }}">
                                                <i class="{{ $source['icon'] }}"></i>
                                            </div>
                                            <div class="traffic-modal__item-body">
                                                <div class="traffic-modal__item-name">{{ $source['label'] }}</div>
                                                <div class="traffic-modal__item-bar">
                                                    <span style="width:{{ min($source['percent'], 100) }}%;background:{{ $source['color'] }}"></span>
                                                </div>
                                            </div>
                                            <div class="traffic-modal__item-stats">
                                                <div class="traffic-modal__item-count">{{ number_format($source['count']) }}</div>
                                                <div class="traffic-modal__item-pct">{{ $source['percent'] }}%</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="traffic-modal__empty">
                                <div class="traffic-modal__empty-icon"><i class="fas fa-box-open"></i></div>
                                <div class="traffic-modal__empty-title">{{ __('No product traffic yet') }}</div>
                                <p class="traffic-modal__empty-text">{{ __('Product page views from social media will show here.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ── Income Chart ── */
    var incomeCanvas = document.getElementById('incomeChart');
    if (incomeCanvas && typeof Chart !== 'undefined') {
        var labels = @json($incomeChart['labels']);
        var values = @json($incomeChart['values']);
        var ctx = incomeCanvas.getContext('2d');

        var gradient = ctx.createLinearGradient(0, 0, 0, 360);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        gradient.addColorStop(0.6, 'rgba(124, 58, 237, 0.08)');
        gradient.addColorStop(1, 'rgba(124, 58, 237, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: '{{ __("Income") }}',
                    data: values,
                    backgroundColor: gradient,
                    borderColor: '#2563eb',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                    pointRadius: values.map(function (v) { return v > 0 ? 4 : 0; }),
                    pointHoverRadius: 6,
                    pointHitRadius: 12,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function (ctx) {
                                return '৳' + Number(ctx.parsed.y).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 11, weight: '500' },
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 8
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false, dash: [4, 4] },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.15)',
                            drawTicks: false
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 11, weight: '500' },
                            padding: 10,
                            maxTicksLimit: 6,
                            callback: function (value) {
                                if (value >= 1000) return '৳' + (value / 1000).toFixed(0) + 'k';
                                return '৳' + value;
                            }
                        }
                    }
                }
            }
        });
    }

    /* ── Traffic Source Modal ── */
    var trafficModal = document.getElementById('trafficSourceModal');
    if (!trafficModal || typeof Chart === 'undefined') return;

    var trafficAll     = @json($traffic['sources']);
    var trafficProduct = @json($traffic['product_sources']);
    var chartInstances = { all: null, product: null };

    function buildDonutChart(canvasId, sources, key) {
        var el = document.getElementById(canvasId);
        if (!el || !sources.length) return;

        if (chartInstances[key]) {
            chartInstances[key].destroy();
        }

        chartInstances[key] = new Chart(el, {
            type: 'doughnut',
            data: {
                labels: sources.map(function (s) { return s.label; }),
                datasets: [{
                    data: sources.map(function (s) { return s.count; }),
                    backgroundColor: sources.map(function (s) { return s.color; }),
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                return ctx.parsed.toLocaleString() + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    function initTrafficCharts() {
        buildDonutChart('trafficChartAll', trafficAll, 'all');
        buildDonutChart('trafficChartProduct', trafficProduct, 'product');
    }

    /* Tabs */
    trafficModal.querySelectorAll('.traffic-modal__tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.getAttribute('data-tab');
            trafficModal.querySelectorAll('.traffic-modal__tab').forEach(function (t) {
                t.classList.toggle('is-active', t === tab);
            });
            trafficModal.querySelectorAll('.traffic-modal__panel').forEach(function (p) {
                p.classList.toggle('is-active', p.getAttribute('data-panel') === target);
            });
        });
    });

    /* Init charts when modal opens */
    if (typeof jQuery !== 'undefined') {
        jQuery(trafficModal).on('shown.bs.modal', initTrafficCharts);
    } else {
        trafficModal.addEventListener('shown.bs.modal', initTrafficCharts);
    }
});
</script>
@endsection
