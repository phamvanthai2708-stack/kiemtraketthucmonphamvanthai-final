<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">AD</div>
        <div class="brand-text">
            <h4>Hệ Thống Quản Trị</h4>
            <p>Admin Panel</p>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Menu chính</div>
        <ul>
            <li class="{{ Request::is('admin/dashboard*') ? 'active' : '' }}">
                <a href="#"><i class="fa fa-th-large"></i> Dashboard</a>
            </li>
        </ul>

        <div class="menu-label">Quản trị</div>
        <ul>
            <li class="{{ Request::is('admin/user*') ? 'active' : '' }}">
                <a href="#"><i class="fa fa-user-circle"></i> Quản lý tài khoản <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
        </ul>

        <div class="menu-label">Quản lý nội dung</div>
        <ul>
            <li class="{{ Request::is('admin/category*') ? 'active' : '' }}">
                <a href="{{ route('admin.getCateList') }}"><i class="fa fa-tags"></i> Danh mục sản phẩm <i class="fa fa-chevron-up pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
                <ul class="nav nav-second-level">
                    <li><a href="{{ route('admin.getCateList') }}">• Danh sách danh mục</a></li>
                    <li><a href="{{ route('admin.getCateAdd') }}">• Thêm mới danh mục</a></li>
                </ul>
            </li>
            <li class="{{ Request::is('admin/product*') ? 'active' : '' }}">
                <a href="{{ route('admin.getProductList') }}"><i class="fa fa-cube"></i> Sản phẩm <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
            <li class="{{ Request::is('admin/user*') ? 'active' : '' }}">
                <a href="{{ route('admin.getUserList') }}"><i class="fa fa-users"></i> Thành viên <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
            <li class="{{ Request::is('admin/bill*') ? 'active' : '' }}">
                <a href="{{ route('admin.getBillList') }}"><i class="fa fa-file-text"></i> Đơn hàng <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
            <li class="{{ Request::is('admin/slide*') ? 'active' : '' }}">
                <a href="{{ route('admin.slide.list') }}"><i class="fa fa-image"></i> Slide Banner <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
            <li class="{{ Request::is('admin/contact*') ? 'active' : '' }}">
                <a href="{{ route('admin.contact.list') }}"><i class="fa fa-envelope"></i> Slide Liên Hệ <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
            <li>
                <a href="{{ route('trangchu') }}" target="_blank"><i class="fa fa-external-link"></i> Xem Trang Chủ <i class="fa fa-external-link pull-right" style="font-size: 10px; margin-top: 5px;"></i></a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="user-avatar"><i class="fa fa-user"></i></div>
        <div class="user-info">
            <div style="font-weight: 600; font-size: 14px;">Admin</div>
            <div style="font-size: 12px; color: rgba(255,255,255,0.6);">Quản trị viên</div>
        </div>
        <i class="fa fa-chevron-down pull-right" style="font-size: 10px; margin-left: auto;"></i>
    </div>
</aside>
