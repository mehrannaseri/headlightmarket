<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>داشبرد | کنترل پنل مدیریت</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{asset('dist/css/bootstrap-theme.css')}}">
  <!-- Bootstrap rtl -->
  <link rel="stylesheet" href="{{asset('dist/css/rtl.css')}}">
  <!-- persian Date Picker -->
  <link rel="stylesheet" href="{{asset('css/panel-jdate.css')}}?v=2">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('bower_components/font-awesome/css/font-awesome.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('bower_components/Ionicons/css/ionicons.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/AdminLTE.css')}}">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{asset('dist/css/skins/_all-skins.min.css')}}">
  <!-- Morris chart -->
  <link rel="stylesheet" href="{{asset('bower_components/morris.js/morris.css')}}">
  <!-- jvectormap -->
  <link rel="stylesheet" href="{{asset('bower_components/jvectormap/jquery-jvectormap.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="{{asset('bower_components/select2/css/select2.css')}}">
    <!-- Panel 2026 redesign (presentation layer) -->
    <link rel="stylesheet" href="{{asset('dist/css/panel-2026.css')}}?v=2">
    <style>
        .select2-selection__choice{
            color: #1c2d3f !important;
        }
    </style>
    @yield('css')
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="#" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini">پنل</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>کنترل پنل مدیریت</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>



      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
{{--          <li class="dropdown messages-menu">--}}
{{--            <a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
{{--              <i class="fa fa-envelope-o"></i>--}}
{{--              <span class="label label-success">4</span>--}}
{{--            </a>--}}
{{--            <ul class="dropdown-menu">--}}
{{--              <li class="header">۴ پیام خوانده نشده</li>--}}
{{--              <li>--}}
{{--                <!-- inner menu: contains the actual data -->--}}
{{--                <ul class="menu">--}}
{{--                  <li><!-- start message -->--}}
{{--                    <a href="#">--}}
{{--                      <div class="pull-right">--}}
{{--                        <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">--}}
{{--                      </div>--}}
{{--                      <h4>--}}
{{--                        علیرضا--}}
{{--                        <small><i class="fa fa-clock-o"></i> ۵ دقیقه پیش</small>--}}
{{--                      </h4>--}}
{{--                      <p>متن پیام</p>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <!-- end message -->--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <div class="pull-right">--}}
{{--                        <img src="dist/img/user3-128x128.jpg" class="img-circle" alt="User Image">--}}
{{--                      </div>--}}
{{--                      <h4>--}}
{{--                        نگین--}}
{{--                        <small><i class="fa fa-clock-o"></i> ۲ ساعت پیش</small>--}}
{{--                      </h4>--}}
{{--                      <p>متن پیام</p>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <div class="pull-right">--}}
{{--                        <img src="dist/img/user4-128x128.jpg" class="img-circle" alt="User Image">--}}
{{--                      </div>--}}
{{--                      <h4>--}}
{{--                        نسترن--}}
{{--                        <small><i class="fa fa-clock-o"></i> امروز</small>--}}
{{--                      </h4>--}}
{{--                      <p>متن پیام</p>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <div class="pull-right">--}}
{{--                        <img src="dist/img/user3-128x128.jpg" class="img-circle" alt="User Image">--}}
{{--                      </div>--}}
{{--                      <h4>--}}
{{--                        نگین--}}
{{--                        <small><i class="fa fa-clock-o"></i> دیروز</small>--}}
{{--                      </h4>--}}
{{--                      <p>متن پیام</p>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <div class="pull-right">--}}
{{--                        <img src="dist/img/user4-128x128.jpg" class="img-circle" alt="User Image">--}}
{{--                      </div>--}}
{{--                      <h4>--}}
{{--                        نسترن--}}
{{--                        <small><i class="fa fa-clock-o"></i> ۲ روز پیش</small>--}}
{{--                      </h4>--}}
{{--                      <p>متن پیام</p>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                </ul>--}}
{{--              </li>--}}
{{--              <li class="footer"><a href="#">نمایش تمام پیام ها</a></li>--}}
{{--            </ul>--}}
{{--          </li>--}}
{{--          <!-- Notifications: style can be found in dropdown.less -->--}}
{{--          <li class="dropdown notifications-menu">--}}
{{--            <a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
{{--              <i class="fa fa-bell-o"></i>--}}
{{--              <span class="label label-warning">۱۰</span>--}}
{{--            </a>--}}
{{--            <ul class="dropdown-menu">--}}
{{--              <li class="header">۱۰ اعلان جدید</li>--}}
{{--              <li>--}}
{{--                <!-- inner menu: contains the actual data -->--}}
{{--                <ul class="menu">--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <i class="fa fa-users text-aqua"></i> ۵ کاربر جدید ثبت نام کردند--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <i class="fa fa-warning text-yellow"></i> اخطار دقت کنید--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <i class="fa fa-users text-red"></i> ۴ کاربر جدید ثبت نام کردند--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <i class="fa fa-shopping-cart text-green"></i> ۲۵ سفارش جدید--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <li>--}}
{{--                    <a href="#">--}}
{{--                      <i class="fa fa-user text-red"></i> نام کاربریتان را تغییر دادید--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                </ul>--}}
{{--              </li>--}}
{{--              <li class="footer"><a href="#">نمایش همه</a></li>--}}
{{--            </ul>--}}
{{--          </li>--}}
{{--          <!-- Tasks: style can be found in dropdown.less -->--}}
{{--          <li class="dropdown tasks-menu">--}}
{{--            <a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
{{--              <i class="fa fa-flag-o"></i>--}}
{{--              <span class="label label-danger">۹</span>--}}
{{--            </a>--}}
{{--            <ul class="dropdown-menu">--}}
{{--              <li class="header">۹ کار برای انجام دارید</li>--}}
{{--              <li>--}}
{{--                <!-- inner menu: contains the actual data -->--}}
{{--                <ul class="menu">--}}
{{--                  <li><!-- Task item -->--}}
{{--                    <a href="#">--}}
{{--                      <h3>--}}
{{--                        ساخت دکمه--}}
{{--                        <small class="pull-left">20%</small>--}}
{{--                      </h3>--}}
{{--                      <div class="progress xs">--}}
{{--                        <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progressbar"--}}
{{--                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">--}}
{{--                          <span class="sr-only">20% تکمیل شده</span>--}}
{{--                        </div>--}}
{{--                      </div>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <!-- end task item -->--}}
{{--                  <li><!-- Task item -->--}}
{{--                    <a href="#">--}}
{{--                      <h3>--}}
{{--                        ساخت قالب جدید--}}
{{--                        <small class="pull-left">40%</small>--}}
{{--                      </h3>--}}
{{--                      <div class="progress xs">--}}
{{--                        <div class="progress-bar progress-bar-green" style="width: 40%" role="progressbar"--}}
{{--                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">--}}
{{--                          <span class="sr-only">40% تکمیل شده</span>--}}
{{--                        </div>--}}
{{--                      </div>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <!-- end task item -->--}}
{{--                  <li><!-- Task item -->--}}
{{--                    <a href="#">--}}
{{--                      <h3>--}}
{{--                        تبلیغات--}}
{{--                        <small class="pull-left">60%</small>--}}
{{--                      </h3>--}}
{{--                      <div class="progress xs">--}}
{{--                        <div class="progress-bar progress-bar-red" style="width: 60%" role="progressbar"--}}
{{--                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">--}}
{{--                          <span class="sr-only">60% تکمیل شده</span>--}}
{{--                        </div>--}}
{{--                      </div>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <!-- end task item -->--}}
{{--                  <li><!-- Task item -->--}}
{{--                    <a href="#">--}}
{{--                      <h3>--}}
{{--                        ساخت صفحه فرود--}}
{{--                        <small class="pull-left">80%</small>--}}
{{--                      </h3>--}}
{{--                      <div class="progress xs">--}}
{{--                        <div class="progress-bar progress-bar-yellow" style="width: 80%" role="progressbar"--}}
{{--                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">--}}
{{--                          <span class="sr-only">80% تکمیل شده</span>--}}
{{--                        </div>--}}
{{--                      </div>--}}
{{--                    </a>--}}
{{--                  </li>--}}
{{--                  <!-- end task item -->--}}
{{--                </ul>--}}
{{--              </li>--}}
{{--              <li class="footer">--}}
{{--                <a href="#">نمایش همه</a>--}}
{{--              </li>--}}
{{--            </ul>--}}
{{--          </li>--}}
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="user-image" alt="User Image">
              <span class="hidden-xs">{{Auth::guard('admin')->user()->name}}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">

                <p>
                    {{Auth::guard('admin')->user()->name}}
                  <small>مدیریت کل سایت</small>
                </p>
              </li>
              <!-- Menu Body -->
{{--              <li class="user-body">--}}
{{--                <div class="row">--}}
{{--                  <div class="col-xs-4 text-center">--}}
{{--                    <a href="#">صفحه من</a>--}}
{{--                  </div>--}}
{{--                  <div class="col-xs-4 text-center">--}}
{{--                    <a href="#">فروش</a>--}}
{{--                  </div>--}}
{{--                  <div class="col-xs-4 text-center">--}}
{{--                    <a href="#">دوستان</a>--}}
{{--                  </div>--}}
{{--                </div>--}}
{{--                <!-- /.row -->--}}
{{--              </li>--}}
              <!-- Menu Footer-->
              <li class="user-footer">
{{--                <div class="pull-right">--}}
{{--                  <a href="#" class="btn btn-default btn-flat">پروفایل</a>--}}
{{--                </div>--}}
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">خروج</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
    @include('panel.part.menu')
    <div class="content-wrapper">
        @include('panel.part.message')
     @yield('content')
    </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer text-left">
    <strong>Copyright &copy; 2014-2020</strong>
  </footer>
</div>
<!-- ./wrapper -->
<script src="{{asset('bower_components/jquery/dist/jquery.min.js')}}"></script>
<script src="{{asset('bower_components/jquery-ui/jquery-ui.min.js')}}"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="{{asset('bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<script src="{{asset('bower_components/raphael/raphael.min.js')}}"></script>
<script src="{{asset('bower_components/morris.js/morris.min.js')}}"></script>
<script src="{{asset('bower_components/jquery-sparkline/dist/jquery.sparkline.min.js')}}"></script>
<script src="{{asset('plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')}}"></script>
<script src="{{asset('plugins/jvectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
<script src="{{asset('bower_components/jquery-knob/dist/jquery.knob.min.js')}}"></script>
<script src="{{asset('bower_components/moment/min/moment.min.js')}}"></script>
<script src="{{asset('bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
<script src="{{asset('bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('bower_components/select2/js/select2.js')}}"></script>
<script src="{{asset('bower_components/ckeditor/ckeditor.js')}}"></script>
{{--<script src="https://cdn.ckeditor.com/ckeditor5/37.1.0/super-build/ckeditor.js"></script>--}}
{{--<script src="https://cdn.ckeditor.com/4.21.0/standard-all/ckeditor.js"></script>--}}
<script src="{{asset('bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>
<script src="{{asset('bower_components/fastclick/lib/fastclick.js')}}"></script>
<script src="{{asset('bower_components/chartjs/chart.js')}}"></script>
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
<script src="{{asset('dist/js/pages/dashboard.js')}}"></script>
<script src="{{asset('dist/js/demo.js')}}"></script>
<script src="{{asset('js/notify.min.js')}}" defer></script>
<script src="{{asset('js/panel-jdate.js')}}?v=1" defer></script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    /*CKEDITOR.ClassicEditor.create(document.getElementById("editor1"), {
        language: 'fa',
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'findAndReplace', 'selectAll', '|',
                'heading', '|',
                'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                'bulletedList', 'numberedList', 'todoList', '|',
                'outdent', 'indent', '|',
                'undo', 'redo',
                '-',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                'alignment', '|',
                'link', 'insertImage', 'html5video', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                'textPartLanguage', '|',
                'sourceEditing',
            ],
            shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true,
                startIndex: true,
                reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/editor-placeholder.html#using-the-editor-configuration
        placeholder: 'Write what you want',
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default',
                'Arial, Helvetica, sans-serif',
                'Courier New, Courier, monospace',
                'Georgia, serif',
                'Lucida Sans Unicode, Lucida Grande, sans-serif',
                'Tahoma, Geneva, sans-serif',
                'Times New Roman, Times, serif',
                'Trebuchet MS, Helvetica, sans-serif',
                'Verdana, Geneva, sans-serif'
            ],
            supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [ 10, 12, 14, 'default', 18, 20, 22 ],
            supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [
                {
                    name: /.*!/,
                    attributes: true,
                    classes: true,
                    styles: true
                }
            ]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true,
                defaultProtocol: 'https://',
                toggleDownloadable: {
                    mode: 'manual',
                    label: 'Downloadable',
                    attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            'ExportPdf',
            'ExportWord',
            'CKBox',
            'CKFinder',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments',
            'RealTimeCollaborativeTrackChanges',
            'RealTimeCollaborativeRevisionHistory',
            'PresenceList',
            'Comments',
            'TrackChanges',
            'TrackChangesData',
            'RevisionHistory',
            'Pagination',
            'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand',
            'Template',
            'DocumentOutline',
            'FormatPainter',
            'TableOfContents'
        ],
    });*/
    /*CKEDITOR.replace("editor1", {
        language: 'fa',
        extraPlugins: 'image2,uploadimage',
        toolbar: [
            {
                name: 'clipboard',
                items: ['Undo', 'Redo']
            },
            {
                name: 'styles',
                items: ['Styles', 'Format']
            },
            {
                name: 'basicstyles',
                items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
            },
            {
                name: 'paragraph',
                items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote']
            },
            {
                name: 'links',
                items: ['Link', 'Unlink']
            },
            {
                name: 'insert',
                items: ['Image', 'Table']
            },
            {
                name: 'tools',
                items: ['Maximize']
            },
            {
                name: 'editing',
                items: ['Scayt']
            },
        ],

        // Configure your file manager integration. This example uses CKFinder 3 for PHP.
        filebrowserBrowseUrl: '/apps/ckfinder/3.4.5/ckfinder.html',
        filebrowserImageBrowseUrl: '/apps/ckfinder/3.4.5/ckfinder.html?type=Images',
        filebrowserUploadUrl: '/apps/ckfinder/3.4.5/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '/apps/ckfinder/3.4.5/core/connector/php/connector.php?command=QuickUpload&type=Images',

        // Upload dropped or pasted images to the CKFinder connector (note that the response type is set to JSON).
        uploadUrl: '/apps/ckfinder/3.4.5/core/connector/php/connector.php?command=QuickUpload&type=Files&responseType=json',

        // Reduce the list of block elements listed in the Format drop-down to the most commonly used.
        format_tags: 'p;h1;h2;h3;pre',
        // Simplify the Image and Link dialog windows. The "Advanced" tab is not needed in most cases.
        removeButtons: 'PasteFromWord'
    });*/
</script>
<script>
    /* Iranian money format: 1,250,000 — inputs with .js-money are formatted while typing.
       moneyRaw() gives the plain number string for ajax calls; normal form posts are cleaned on submit. */
    (function () {
        var fa = '۰۱۲۳۴۵۶۷۸۹', ar = '٠١٢٣٤٥٦٧٨٩';
        // text such as «تماس بگیرید» is allowed as a price, so only numeric input is touched
        function numeric(v) { return /^[0-9۰-۹٠-٩,،\s]*$/.test(String(v == null ? '' : v)); }
        function digits(v) {
            if (!numeric(v)) return String(v).trim();
            return String(v == null ? '' : v).replace(/[۰-۹٠-٩]/g, function (d) {
                var i = fa.indexOf(d);
                return i > -1 ? i : ar.indexOf(d);
            }).replace(/[^0-9]/g, '');
        }
        function format(v) {
            if (!numeric(v)) return String(v);
            v = digits(v).replace(/^0+(?=\d)/, '');
            return v.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        window.moneyRaw = digits;
        window.moneyFormat = format;
        function apply(el) {
            var before = el.value, pos = el.selectionStart, digitsBefore = digits(before.slice(0, pos)).length;
            var out = format(before);
            if (out === before) return;
            el.value = out;
            var p = 0, seen = 0;
            while (p < out.length && seen < digitsBefore) { if (/\d/.test(out[p])) seen++; p++; }
            try { el.setSelectionRange(p, p); } catch (e) {}
        }
        $(document).on('input', '.js-money', function () { apply(this); });
        $(document).on('submit', 'form', function () {
            $(this).find('.js-money').each(function () { this.value = digits(this.value); });
        });
        function init() { $('.js-money').each(function () { if (this.value) this.value = format(this.value); }); }
        $(init);
        $(document).on('shown.bs.modal', init);
    })();
</script>
@yield('js')
</body>
</html>
