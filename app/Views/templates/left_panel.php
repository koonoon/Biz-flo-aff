<!-- ########## START: LEFT PANEL ########## -->
<div class="br-logo"><a href="/"><span>[</span>Bizflo<span>]</span></a></div>
<div class="br-sideleft overflow-y-auto">
    <label class="sidebar-label pd-x-15 mg-t-20">Navigation</label>
    <div class="br-sideleft-menu">
        <a href="/" class="br-menu-link">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Dashboard</span>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <a href="#" class="br-menu-link">
            <div class="br-menu-item">
                <!--<i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>-->
                <span class="menu-item-label">계약 업체 관리</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column leftmen">
            <li class="nav-item">
                <a href="<?= site_url('company/reside'); ?>" class="nav-link">상주 업체 관리</a>
                <a href="<?= site_url('company/virtual'); ?>" class="nav-link">비상주 업체 관리</a>
                <a href="<?= site_url('company/extension'); ?>" class="nav-link">연장 업체 관리</a>
                <a href="<?= site_url('company/receivable'); ?>" class="nav-link">미수 업체 관리</a>
                <a href="<?= site_url('company/terminated'); ?>" class="nav-link">종료 업체 관리</a>
            </li>
        </ul>

    </div><!-- br-sideleft-menu -->
    <br>
</div><!-- br-sideleft -->
<!-- ########## END: LEFT PANEL ########## -->