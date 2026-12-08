<header class="main-header">
    <div class="logo-header" data-background-color="blue">
        <a href="index.html" class="logo">
            <h3 class="navbar-brand text-white text-center">Fagetti Inventory </h3>
        </a>
        <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
                <i class="icon-menu"></i>
            </span>
        </button>
        <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
        <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
                <i class="icon-menu"></i>
            </button>
        </div>
    </div>
    <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
        <div class="container-fluid">
        </div>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="margin">
                    <form action="{{ route('logout') }}" method="POST">
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-sm btn-danger" onclick="if (!confirm('Anda ingin logout ?')) { return false }"><i class="fa fa-power-off"></i></button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- =============================================== -->
