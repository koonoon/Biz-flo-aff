<?php helper('url'); ?>
<!-- 상단 로고 -->
<div class="br-logo"><a href="<?= site_url('dashboard') ?>"><span>[</span>Bizflo<span>]</span></a></div>

<div class="br-sideleft overflow-y-auto">
  <label class="sidebar-label pd-x-15 mg-t-20">Navigation</label>
  <div class="br-sideleft-menu">

    <!-- Dashboard -->
    <a href="<?= site_url('dashboard') ?>" class="br-menu-link <?= url_is('dashboard') ? 'active' : '' ?>">
      <div class="br-menu-item">
        <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
        <span class="menu-item-label">Dashboard</span>
      </div>
    </a>

    <!-- 계약 업체 관리 (그룹 토글 링크) -->
    <?php $contractsOpen = true; ?>
    <a href="#" class="br-menu-link with-sub <?= $contractsOpen ? 'show-sub' : '' ?>">
      <div class="br-menu-item">
        <i class="fa fa-th-list"></i>
        <span class="menu-item-label">계약 업체 관리</span>
        <i class="menu-item-arrow fa fa-angle-down"></i>
      </div>
    </a>

    <!-- 하위 메뉴 -->
    <ul class="br-menu-sub nav flex-column">
      <li class="nav-item"><a href="<?= site_url('company/reside') ?>" class="nav-link <?= url_is('company/reside*')      ? 'active' : '' ?>">상주 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/virtual') ?>" class="nav-link <?= url_is('company/virtual*')     ? 'active' : '' ?>">비상주 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/monthcont') ?>" class="nav-link <?= url_is('company/monthcont*')     ? 'active' : '' ?>">당월 신규 업체</a></li>
      <li class="nav-item"><a href="<?= site_url('company/extension') ?>" class="nav-link <?= url_is('company/extension*')   ? 'active' : '' ?>">연장 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/receivable') ?>" class="nav-link <?= url_is('company/receivable*')  ? 'active' : '' ?>">미수 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/terminated') ?>" class="nav-link <?= url_is('company/terminated*')  ? 'active' : '' ?>">종료 업체 관리</a></li>
    </ul>

    <!-- 운영 관리 (그룹 토글 링크) -->
    <?php $contractsOpen = true; ?>
    <a href="#" class="br-menu-link with-sub <?= $contractsOpen ? 'show-sub' : '' ?>">
      <div class="br-menu-item">
        <i class="fa fa-edit"></i>
        <span class="menu-item-label">운영 관리</span>
        <i class="menu-item-arrow fa fa-angle-down"></i>
      </div>
    </a>

    <!-- 하위 메뉴 -->
    <ul class="br-menu-sub nav flex-column">
      <li class="nav-item"><a href="<?= site_url('ops/supply') ?>" class="nav-link <?= url_is('ops/supply*')      ? 'active' : '' ?>">공급가액 명세서</a></li>
    </ul>
  </div>
</div>