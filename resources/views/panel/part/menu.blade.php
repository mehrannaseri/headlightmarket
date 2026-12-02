<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-right image">
                <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-right info">
                <p>{{Auth::guard('admin')->user()->name}}</p>
                <a href="#"><i class="fa fa-circle text-success"></i> آنلاین</a>
            </div>
        </div>
        <!-- search form -->
        <form action="#" method="get" class="sidebar-form">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="جستجو">
                <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
            </div>
        </form>
        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">منو</li>
            @if(auth()->guard('admin')->user()->hasFullAccess() || auth()->guard('admin')->user()->full_access === 3)
                <li>
                    <a href="{{asset('panel/new-products')}}">
                        <i class="fa fa-th"></i> <span>محصولات</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
            @endif
            @if(auth()->guard('admin')->user()->full_access !== 3 )
                <li>
                    <a href="{{asset('panel/dashboard')}}">
                        <i class="fa fa-th"></i> <span>داشبرد</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
                @if(auth()->guard('admin')->user()->hasFullAccess())
                    <li>
                        <a href="{{asset('panel/users')}}">
                            <i class="fa fa-users"></i> <span>مدیریت کاربران</span>
                            <span class="pull-left-container"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{asset('panel/orders')}}">
                            <i class="fa fa-users"></i> <span>مدیریت سفارشات</span>
                            <span class="pull-left-container">
                                @include('panel.part.pending-orders', ['variant' => 'badge'])
                            </span>
                        </a>
                    </li>
                @endif
                <li>
                    <a href="{{asset('panel/sales')}}">
                        <i class="fa fa-money"></i> <span>مدیریت فروش</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-bar-chart"></i>
                        <span>تنظیمات seo</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-external-link"></i>
                                <span>تنظیمات ریدایرکت</span>
                                <span class="pull-left-container">
                              <i class="fa fa-angle-right pull-left"></i>
                            </span>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="{{asset('panel/redirects')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                                <li><a href="{{asset('panel/redirects/add')}}"><i class="fa fa-circle-o"></i>افزودن </a></li>
                            </ul>
                        </li>
                        <li><a href="{{asset('panel/setting')}}"><i class="fa fa-circle-o"></i>تنظیمات سئو صفحه اصلی</a></li>
                        <li><a href="{{asset('panel/setting/sitemap')}}"><i class="fa fa-sitemap"></i>نقشه سایت</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{asset('panel/title')}}">
                        <i class="fa fa-th"></i> <span>عناوین مشخصات</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
                <li>
                    <a href="{{asset('panel/comments')}}">
                        <i class="fa fa-comment"></i> <span>مدیریت نظرات</span>
                        <span class="pull-left-container">
                        <small class="label pull-left bg-red">{{\App\Libraries\PanelHelper::newComment()}}</small>
                    </span>
                    </a>
                </li>
                <li class="{{ request()->is('panel/buyer-comments*') ? 'active' : '' }}">
                    <a href="{{ route('panel.buyer-comments.index') }}">
                        <i class="fa fa-comments"></i> <span>مدیریت نظرات خریداران</span>
                        <span class="pull-left-container">
                            @include('panel.part.pending-buyer-comments', ['variant' => 'badge'])
                        </span>
                    </a>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-support"></i>
                        <span>پشتیبانی</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/support')}}"><i class="fa fa-circle-o"></i>لیست پشتیبان ها</a></li>
                        <li><a href="{{asset('panel/support/add')}}"><i class="fa fa-circle-o"></i>فزودن پشتیبان</a></li>
                        <li><a href="{{asset('panel/support/contact')}}"><i class="fa fa-phone"></i>مدیریت آدرس</a></li>
                        <li><a href="{{asset('panel/support/social')}}"><i class="fa fa-phone"></i>شبکه های اجتماعی</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{asset('panel/files')}}">
                        <i class="fa fa-image"></i> <span>مدیریت فایل ها</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
                <li>
                    <a href="{{asset('panel/attributes')}}">
                        <i class="fa fa-th"></i> <span>ویژگی های محصولات</span>
                        <span class="pull-left-container"></span>
                    </a>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-car"></i>
                        <span>خودرو و نوع قطعه</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/vehicles')}}"><i class="fa fa-circle-o"></i>برند و مدل خودرو</a></li>
                        <li><a href="{{asset('panel/part-types')}}"><i class="fa fa-circle-o"></i>نوع قطعه</a></li>
                    </ul>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-tags"></i>
                        <span>مدیریت تگ ها</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/tags')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                        <li><a href="{{asset('panel/tags/new')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pie-chart"></i>
                        <span>دسته بندی ها</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/categories')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                        <li><a href="{{asset('panel/categories/add')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pie-chart"></i>
                        <span>محصولات</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/products')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                        <li><a href="{{asset('panel/products/add')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pie-chart"></i>
                        <span>بلاگ</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/blog')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                        <li><a href="{{asset('panel/blog/add')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pie-chart"></i>
                        <span>اسلایدر</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{asset('panel/banners')}}"><i class="fa fa-circle-o"></i>لیست</a></li>
                        <li><a href="{{asset('panel/banners/add')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pie-chart"></i>
                        <span>سکشن صفحه اصلی</span>
                        <span class="pull-left-container">
              <i class="fa fa-angle-right pull-left"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="{{route('home-section-list')}}"><i class="fa fa-circle-o"></i>لیست سکشن ها</a></li>
                        <li><a href="{{route('add-home-section')}}"><i class="fa fa-circle-o"></i>افزودن</a></li>
                    </ul>
                </li>
            @endif
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
