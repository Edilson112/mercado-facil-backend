<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Quiosque do Agente - Cobrança Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
        :root {
            --primary: #185FA5;
            --primary-dark: #0C447C;
            --primary-light: #E6F1FB;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F5;
            --gray-200: #E9ECEF;
            --gray-400: #ADB5BD;
            --gray-600: #6C757D;
            --gray-800: #343A40;
            --green-600: #1A7F4B;
            --green-50: #EAF7EF;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --border: 1px solid #E9ECEF;
        }
 
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--gray-100);
            min-height: 100vh;
            color: var(--gray-800);
        }
 
        /* ── Layout Dashboard ── */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
 
        /* ─── SIDEBAR (igual ao seu original mas estilizado) ─── */
        .iq-sidebar {
            width: 260px;
            background: #fff;
            border-right: var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
 
        .iq-sidebar-logo {
            padding: 20px;
            border-bottom: var(--border);
        }
 
        .iq-sidebar-logo a {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
 
        .logo-dot {
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
            display: inline-block;
        }
 
        .iq-sidebar-logo span {
            font-size: 18px;
            font-weight: 700;
            color: var(--gray-800);
        }
 
        .logo-sub {
            font-size: 11px;
            color: var(--gray-400);
            margin-top: 4px;
        }
 
        #sidebar-scrollbar {
            flex: 1;
            overflow-y: auto;
        }
 
        .iq-sidebar-menu {
            padding: 16px 0;
        }
 
        .iq-menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }
 
        .iq-menu li {
            margin: 2px 0;
        }
 
        .iq-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: var(--gray-600);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            font-size: 14px;
        }
 
        .iq-menu li a i {
            width: 20px;
            font-size: 16px;
        }
 
        .iq-menu li a:hover {
            background: var(--gray-50);
            color: var(--gray-800);
        }
 
        .iq-menu li.active a {
            background: var(--primary-light);
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 500;
        }
 
        .iq-submenu {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
 
        .iq-submenu li a {
            padding: 8px 20px 8px 52px;
            font-size: 13px;
        }
 
        .iq-menu-item {
            position: relative;
        }
 
        .iq-arrow-right {
            margin-left: auto;
            transition: transform 0.3s;
        }
 
        .iq-menu-item.active .iq-arrow-right {
            transform: rotate(90deg);
        }
 
        .iq-menu-item .iq-submenu {
            display: none;
        }
 
        .iq-menu-item.active .iq-submenu {
            display: block;
        }
 
        .sidebar-footer {
            padding: 16px 20px;
            border-top: var(--border);
            margin-top: auto;
        }
 
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }
 
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: 600;
        }
 
        .user-info .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-800);
        }
 
        .user-info .user-role {
            font-size: 12px;
            color: var(--gray-400);
        }
 
        /* ─── MAIN CONTENT ─── */
        .main-new {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
 
        /* ─── TOPBAR ─── */
        .topbar-new {
            background: #fff;
            padding: 14px 28px;
            border-bottom: var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
 
        .topbar-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-600);
        }
 
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }
 
        .topbar-date {
            font-size: 13px;
            color: var(--gray-600);
        }
 
        .topbar-help {
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
 
        .topbar-help:hover {
            text-decoration: underline;
        }
 
        /* ── Content Area ── */
        .content-new {
            padding: 28px 32px;
            overflow: auto;
        }
 
        .page-eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 6px;
        }
 
        .page-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }
 
        .page-desc {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 24px;
        }
 
        /* ── Panels ── */
        .panels-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
 
        .panel {
            background: #fff;
            border: var(--border);
            border-radius: var(--radius-lg);
            padding: 22px;
        }
 
        .panel-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
 
        .panel-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }
 
        .panel-num.done {
            background: var(--green-50);
            color: var(--green-600);
        }
 
        .panel-heading {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-800);
        }
 
        /* ── Tabs ── */
        .tab-row {
            display: flex;
            gap: 6px;
            margin-bottom: 14px;
        }
 
        .tab-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border: var(--border);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-600);
            background: #fff;
            cursor: pointer;
            transition: all 0.15s;
        }
 
        .tab-btn:hover {
            border-color: var(--primary-light);
            color: var(--primary);
        }
 
        .tab-btn.active {
            background: var(--primary-light);
            border-color: var(--primary-light);
            color: var(--primary);
        }
 
        /* ── Search ── */
        .search-wrap {
            position: relative;
        }
 
        .search-wrap .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 13px;
        }
 
        .search-input {
            width: 100%;
            padding: 9px 12px 9px 34px;
            border: var(--border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-family: inherit;
            transition: border-color 0.15s;
        }
 
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(24, 95, 165, 0.08);
        }
 
        .search-hint {
            font-size: 11px;
            color: var(--gray-400);
            margin-top: 6px;
        }
 
        .btn-search {
            width: 100%;
            margin-top: 16px;
            padding: 10px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
 
        .btn-search:hover {
            background: var(--primary-dark);
        }
 
        /* ── Vendor Card ── */
        .vendor-card {
            background: var(--gray-50);
            border: var(--border);
            border-radius: var(--radius-md);
            padding: 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
 
        .vendor-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
 
        .vendor-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-800);
        }
 
        .vendor-nui {
            font-size: 12px;
            color: var(--gray-400);
        }
 
        .vendor-meta {
            margin-left: auto;
            text-align: right;
        }
 
        .vendor-balance {
            font-size: 14px;
            font-weight: 600;
            color: var(--green-600);
        }
 
        .vendor-phone {
            font-size: 12px;
            color: var(--gray-400);
        }
 
        /* ── Fields ── */
        .field-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 6px;
        }
 
        .field-group {
            margin-bottom: 16px;
        }
 
        .amount-wrap {
            display: flex;
            align-items: center;
            border: var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }
 
        .amount-prefix {
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-600);
            background: var(--gray-50);
            border-right: var(--border);
        }
 
        .amount-input {
            flex: 1;
            padding: 9px 12px;
            border: none;
            outline: none;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
        }
 
        /* ── Chips ── */
        .chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
 
        .chip {
            padding: 6px 14px;
            border: var(--border);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-600);
            background: #fff;
            cursor: pointer;
            transition: all 0.15s;
        }
 
        .chip:hover {
            border-color: var(--primary-light);
            color: var(--primary);
        }
 
        .chip.active {
            background: var(--primary-light);
            border-color: var(--primary-light);
            color: var(--primary);
        }
 
        .period-row {
            display: flex;
            border: var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }
 
        .period-btn {
            flex: 1;
            padding: 7px 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-600);
            background: #fff;
            border: none;
            border-right: var(--border);
            cursor: pointer;
            transition: all 0.15s;
        }
 
        .period-btn:last-child {
            border-right: none;
        }
 
        .period-btn.active {
            background: var(--primary-light);
            color: var(--primary);
        }
 
        .form-select-custom {
            width: 100%;
            padding: 8px 10px;
            border: var(--border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-family: inherit;
        }
 
        .obs-area {
            width: 100%;
            padding: 9px 12px;
            border: var(--border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-family: inherit;
            resize: none;
        }
 
        .obs-area:focus {
            outline: none;
            border-color: var(--primary);
        }
 
        /* ── Actions ── */
        .action-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
        }
 
        .btn-clear {
            background: none;
            border: none;
            font-size: 13px;
            color: var(--gray-600);
            cursor: pointer;
            padding: 8px 0;
        }
 
        .btn-clear:hover {
            color: var(--gray-800);
        }
 
        .btn-register {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
 
        .btn-register:hover {
            background: var(--primary-dark);
        }
 
        .btn-back {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            background: #fff;
            border: var(--border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
        }
 
        .btn-back:hover {
            background: var(--gray-50);
        }
 
        /* ── Alerts ── */
        .alert-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            font-size: 13px;
            margin-bottom: 16px;
        }
 
        .alert-danger {
            background: #FFF0F0;
            border: 1px solid #FFCDD2;
            color: #C62828;
        }
 
        .alert-success {
            background: var(--green-50);
            border: 1px solid #A5D6A7;
            color: var(--green-600);
        }
 
        /* ── Confirmation ── */
        .confirm-wrap {
            text-align: center;
            padding: 10px 0;
        }
 
        .confirm-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--green-50);
            color: var(--green-600);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 16px;
        }
 
        .confirm-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }
 
        .confirm-sub {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 24px;
        }
 
        .receipt-card {
            background: var(--gray-50);
            border: var(--border);
            border-radius: var(--radius-md);
            padding: 16px;
            text-align: left;
            margin-bottom: 20px;
        }
 
        .receipt-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: var(--border);
            font-size: 13px;
        }
 
        .receipt-row:last-child {
            border-bottom: none;
        }
 
        .receipt-label {
            color: var(--gray-600);
        }
 
        .receipt-value {
            font-weight: 600;
            color: var(--gray-800);
        }
 
        .receipt-amount {
            font-size: 18px;
            font-weight: 700;
            color: var(--green-600);
        }
 
        .btn-novo {
            width: 100%;
            padding: 11px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
 
        .btn-novo:hover {
            background: var(--primary-dark);
        }
 
        .two-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
 
        /* ── Responsive ── */
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
 
            .iq-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: var(--border);
            }
 
            .panels-grid {
                grid-template-columns: 1fr;
            }
 
            .content-new {
                padding: 16px;
            }
 
            .topbar-new {
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-container">
 
  
 
    <!-- MAIN -->
    <div class="main-new">
 
        <!-- TOPBAR -->
        <header class="topbar-new">
            <div class="topbar-title">
                <i class="fas fa-qrcode"></i> Cobrança Digital · Painel operacional
            </div>
            <div class="topbar-right">
                <span class="topbar-date">{{ now()->isoFormat('dddd, DD [de] MMMM [de] YYYY') }}</span>
                <a href="#" class="topbar-help"><i class="fas fa-circle-question"></i> Ajuda</a>
            </div>
        </header>
 
        <!-- CONTEÚDO -->
        <main class="content-new">
 
            <div class="page-eyebrow">Quiosque</div>
            <div class="page-title">Registrar pagamento</div>
            <div class="page-desc">Identifique o vendedor, lance o valor e confirme. O recibo é gerado automaticamente.</div>
 
            @if (session()->has('error'))
                <div class="alert-custom alert-danger">
                    <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif
            @if (session()->has('success'))
                <div class="alert-custom alert-success">
                    <i class="fas fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
 
            {{-- PASSO 1 --}}
            @if($step == 1)
            <div class="panels-grid">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-num">1</div>
                        <span class="panel-heading">Identificar vendedor</span>
                    </div>
 
                    <div class="tab-row">
                        @foreach(['nui' => ['fa-id-card', 'NUI'], 'telefone' => ['fa-phone', 'Telefone'], 'nome' => ['fa-user', 'Nome']] as $tipo => [$icon, $label])
                        <button type="button"
                            wire:click="$set('searchType', '{{ $tipo }}')"
                            class="tab-btn {{ $searchType == $tipo ? 'active' : '' }}">
                            <i class="fas {{ $icon }}" style="font-size:11px"></i> {{ $label }}
                        </button>
                        @endforeach
                    </div>
 
                    <div class="search-wrap">
                        <i class="fas fa-magnifying-glass search-icon"></i>
                        <input type="text"
                            wire:model="searchValue"
                            wire:keydown.enter="buscarVendedor"
                            class="search-input"
                            placeholder="@if($searchType == 'nui') Ex.: MZ-00184 @elseif($searchType == 'telefone') Ex.: 841234567 @else Ex.: João Silva @endif"
                            autofocus>
                    </div>
                    <div class="search-hint">
                        <i class="fas fa-circle-info" style="font-size:10px"></i>
                        @if($searchType == 'nui') Formato: MZ-00000
                        @elseif($searchType == 'telefone') Formato: 84/85/86XXXXXXX
                        @else Nome completo ou parcial
                        @endif
                    </div>
 
                    <button wire:click="buscarVendedor"
                        wire:loading.attr="disabled"
                        class="btn-search">
                        <span wire:loading.remove><i class="fas fa-magnifying-glass"></i> Buscar vendedor</span>
                        <span wire:loading><i class="fas fa-spinner fa-spin"></i> Buscando...</span>
                    </button>
                </div>
 
                <div class="panel" style="display:flex; flex-direction:column; justify-content:center; align-items:center; gap:10px; min-height:200px;">
                    <i class="fas fa-user-circle" style="font-size:48px; color:var(--gray-200)"></i>
                    <span style="font-size:13px; color:var(--gray-400)">Aguardando identificação do vendedor</span>
                </div>
            </div>
            @endif
 
            {{-- PASSO 2 --}}
            @if($step == 2 && $vendor)
            <div class="panels-grid">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-num done"><i class="fas fa-check" style="font-size:10px"></i></div>
                        <span class="panel-heading">Vendedor identificado</span>
                    </div>
 
                    <div class="vendor-card">
                        <div class="vendor-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="vendor-name">{{ $vendor->full_name ?? $vendor->name }}</div>
                            <div class="vendor-nui"><i class="fas fa-id-card"></i> {{ $vendor->nui }}</div>
                        </div>
                        <div class="vendor-meta">
                            <div class="vendor-balance">{{ number_format($vendor->account->balance ?? 0, 2) }} MT</div>
                            <div class="vendor-phone"><i class="fas fa-phone"></i> {{ $vendor->phone_number }}</div>
                        </div>
                    </div>
 
                    <button type="button" wire:click="voltar" class="btn-back" style="width:100%; justify-content:center;">
                        <i class="fas fa-arrow-left"></i> Trocar vendedor
                    </button>
                </div>
 
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-num">2</div>
                        <span class="panel-heading">Detalhes do pagamento</span>
                    </div>
 
                    <form wire:submit.prevent="registrarPagamento">
                        <div class="field-group">
                            <div class="field-label">Valor recebido</div>
                            <div class="amount-wrap">
                                <span class="amount-prefix">MT</span>
                                <input type="number" step="0.01" wire:model="valor"
                                    class="amount-input" placeholder="0">
                            </div>
                            @error('valor') <span style="font-size:11px; color:#C62828"><i class="fas fa-triangle-exclamation"></i> {{ $message }}</span> @enderror
                        </div>
 
                        <div class="field-group">
                            <div class="field-label">Canal de pagamento</div>
                            <div class="chip-row">
                                @foreach(['Dinheiro', 'SMS', 'USSD', 'Transferência'] as $canal)
                                <button type="button"
                                    wire:click="$set('canal_pagamento', '{{ $canal }}')"
                                    class="chip {{ $canal_pagamento == $canal ? 'active' : '' }}">
                                    {{ $canal }}
                                </button>
                                @endforeach
                            </div>
                        </div>
 
                        <div class="two-fields">
                            <div class="field-group">
                                <div class="field-label">Período de referência</div>
                                <div class="period-row">
                                    @foreach(['Diário', 'Semanal', 'Mensal'] as $periodo)
                                    <button type="button"
                                        wire:click="$set('periodo_referencia', '{{ $periodo }}')"
                                        class="period-btn {{ $periodo_referencia == $periodo ? 'active' : '' }}">
                                        {{ $periodo }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="field-group">
                                <div class="field-label">Categoria</div>
                                <select wire:model="categoria" class="form-select-custom">
                                    <option>Taxa de banca</option>
                                    <option>Comissão</option>
                                    <option>Serviço</option>
                                    <option>Multa</option>
                                </select>
                            </div>
                        </div>
 
                        <div class="field-group">
                            <div class="field-label">Observação <span style="font-weight:400">(opcional)</span></div>
                            <textarea wire:model="observacao" class="obs-area" rows="2" placeholder="Notas adicionais para o recibo..."></textarea>
                        </div>
 
                        <div class="action-row">
                            <button type="button" wire:click="voltar" class="btn-clear">Limpar</button>
                            <button type="submit" wire:loading.attr="disabled" class="btn-register">
                                <span wire:loading.remove><i class="fas fa-check"></i> Registrar pagamento</span>
                                <span wire:loading><i class="fas fa-spinner fa-spin"></i> Processando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
 
            {{-- PASSO 3 --}}
            @if($step == 3)
            <div class="panels-grid">
                <div class="panel confirm-wrap" style="grid-column: 1 / -1; max-width: 480px; margin: 0 auto; width:100%">
                    <div class="confirm-icon"><i class="fas fa-check"></i></div>
                    <div class="confirm-title">Pagamento confirmado!</div>
                    <div class="confirm-sub">O pagamento foi registrado com sucesso.</div>
 
                    <div class="receipt-card">
                        <div style="font-size:13px; font-weight:600; margin-bottom:10px; display:flex; align-items:center; gap:6px">
                            <i class="fas fa-receipt"></i> Detalhes da transação
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Vendedor</span>
                            <span class="receipt-value">{{ $vendor_name }}</span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Valor</span>
                            <span class="receipt-amount">{{ number_format($transaction_amount, 2) }} MT</span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Transação</span>
                            <span class="receipt-value">#{{ $transaction_id }}</span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Data</span>
                            <span class="receipt-value">{{ now()->format('d/m/Y H:i:s') }}</span>
                        </div>
                    </div>
 
                    <button wire:click="novoPagamento" class="btn-novo">
                        <i class="fas fa-plus"></i> Novo pagamento
                    </button>
                </div>
            </div>
            @endif
 
        </main>
    </div>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@livewireScripts
 
<script>
    // Script para os submenus
    document.querySelectorAll('.iq-menu-item > a:first-child').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.iq-menu-item');
            if (parent) {
                parent.classList.toggle('active');
            }
        });
    });
</script>
</body>
</html>