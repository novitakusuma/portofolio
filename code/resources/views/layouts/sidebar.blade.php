<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="avatar-sm float-left mr-2">
                    <img src="{{ asset('assets/img/profile-icon-png.png') }}" alt="..." class="avatar-img rounded-circle">
                </div>
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span>
                            {{ auth()->user()->name }}
                        </span>
                    </a>
                    <div class="clearfix">
                    </div>
                    <div class="collapse in" id="collapseExample">
                    </div>
                </div> 
            </div>
            <ul class="nav nav-primary">
				<li class="nav-item active">
                    @if(Auth::user()->akses != "PN" && Auth::user()->role == null) 
                        <a data-toggle="collapse" href="#stok_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-tag"></i>
                            <p>Stok Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="stok_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('jenis_barang.index') !!}">
                                        <span class="sub-item">Tabel Jenis Barang</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('satuan.index') !!}">
                                        <span class="sub-item">Tabel Satuan Barang</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('departemen.index') !!}">
                                        <span class="sub-item">Tabel Departemen</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('barang.index') !!}">
                                        <span class="sub-item">Tabel Stok Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#permintaan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-indent"></i>
                            <p>Permintaan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="permintaan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('permintaan.index') !!}">
                                        <span class="sub-item">Tabel Permintaan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_inbound') !!}">
                                        <span class="sub-item">Inbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#pengambilan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-outdent"></i>
                            <p>Pengambilan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="pengambilan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('pengambilan.index') !!}">
                                        <span class="sub-item">Tabel Pengambilan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_outbound') !!}">
                                        <span class="sub-item">Outbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! url('history_in_out') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-history"></i>
                            <p>History In dan Out</p>
                        </a>
                        <a href="{!! route('pengguna.edit', Auth::user()->id) !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Ubah Password</p>
                        </a>
                    @elseif(Auth::user()->akses != "PN" && Auth::user()->role == "user")
                        <a data-toggle="collapse" href="#stok_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-tag"></i>
                            <p>Stok Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="stok_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('jenis_barang.index') !!}">
                                        <span class="sub-item">Tabel Jenis Barang</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('satuan.index') !!}">
                                        <span class="sub-item">Tabel Satuan Barang</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('barang.index') !!}">
                                        <span class="sub-item">Tabel Stok Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#pengambilan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-outdent"></i>
                            <p>Pengambilan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="pengambilan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('pengambilan.index') !!}">
                                        <span class="sub-item">Tabel Pengambilan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_outbound') !!}">
                                        <span class="sub-item">Outbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! route('pengguna.edit', Auth::user()->id) !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Ubah Password</p>
                        </a>
                    @elseif(Auth::user()->akses == "P" && Auth::user()->role == "admin")
                        <a data-toggle="collapse" href="#master" class="collapsed" aria-expanded="false">
                            <i class="fas fa-tag"></i>
                            <p>Master</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="master">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('divisions.index') !!}">
                                        <span class="sub-item">Tabel Divisi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('ppic.index') !!}">
                                        <span class="sub-item">Tabel PIC</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('masa_pakai.index') !!}">
                                        <span class="sub-item">Tabel Masa Pakai</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('klasifikasi.index') !!}">
                                        <span class="sub-item">Tabel Klasifikasi Items</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('satuan_barang.index') !!}">
                                        <span class="sub-item">Tabel Satuan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('lines.index') !!}">
                                        <span class="sub-item">Tabel Lines</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! route('barang.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-database"></i>
                            <p>Stok Barang</p>
                        </a>
                        <a href="{!! route('permintaan.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-file"></i>
                            <p>Permintaan Barang</p>
                        </a>
                        <!-- <a href="{!! route('data_inbound_new') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-sign-in-alt"></i>
                            <p>Inbound Barang</p>
                        </a> -->
                        <a href="{!! route('scan_inbound') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-sign-in-alt"></i>
                            <p>Inbound Barang</p>
                        </a>
                        <a href="{!! route('scan_pengambilan') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-sign-out-alt"></i>
                            <p>Outbound Barang</p>
                        </a>
                        <a href="{!! route('pergantian_new.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-recycle"></i>
                            <p>Pergantian Barang</p>
                        </a>
                        
                        <!-- <a data-toggle="collapse" href="#permintaan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-indent"></i>
                            <p>Permintaan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="permintaan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('permintaan.index') !!}">
                                        <span class="sub-item">Tabel Permintaan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_inbound_new') !!}">
                                        <span class="sub-item">Inbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div> -->
                        <!-- <a data-toggle="collapse" href="#pengambilan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-outdent"></i>
                            <p>Pengambilan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="pengambilan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('pengambilan_new.index') !!}">
                                        <span class="sub-item">Tabel Pengambilan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_outbound_new') !!}">
                                        <span class="sub-item">Outbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div> -->
                        <!-- <a data-toggle="collapse" href="#pergantian_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-outdent"></i>
                            <p>Pergantian Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="pergantian_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('pergantian_new.index') !!}">
                                        <span class="sub-item">Tabel Pergantian</span>
                                    </a>
                                </li>
                            </ul>
                        </div> -->
                        <a href="{!! route('sku.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-database"></i>
                            <p>SKU</p>
                        </a>
                        <br><br>
                        <a data-toggle="collapse" href="#history_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-history"></i>
                            <p>History Barang</p>
                        </a>
                        <a data-toggle="collapse" href="#laporan" class="collapsed" aria-expanded="false">
                            <i class="fas fa-book"></i>
                            <p>Laporan</p>
                            <span class="caret"></span>
                        </a>
                        <a href="{!! route('pengguna.edit', Auth::user()->id) !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Ubah Password</p>
                        </a>
                    @elseif(Auth::user()->akses == "HO" && Auth::user()->role == "admin")
                        <a data-toggle="collapse" href="#stok_asset" class="collapsed" aria-expanded="false">
                            <i class="fas fa-boxes"></i>
                            <p>Stok Asset</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="stok_asset">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('stok_asset') !!}">
                                        <span class="sub-item">Tabel Stok Asset</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="sub-item">Inbound Asset</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! route('pengajuan_asset.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Pengajuan Asset</p>
                        </a>
                        <a data-toggle="collapse" href="#serah_terima" class="collapsed" aria-expanded="false">
                            <i class="fas fa-file-signature"></i>
                            <p>Serah Terima Asset</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="serah_terima">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('penyerahan_asset') !!}">
                                        <span class="sub-item">Penyerahan Asset</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="sub-item">Pengembalian Asset</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#upgrade_asset" class="collapsed" aria-expanded="false">
                            <i class="fas fa-sort-amount-up"></i>
                            <p>Upgrade Asset</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="upgrade_asset">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="#">
                                        <span class="sub-item">Upgrade Asset</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#service_asset" class="collapsed" aria-expanded="false">
                            <i class="fas fa-gavel"></i>
                            <p>Service Asset</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="service_asset">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="#">
                                        <span class="sub-item">Service Asset</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="sub-item">Pajak Asset</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! route('pengguna.edit', Auth::user()->id) !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Ubah Password</p>
                        </a>
                    @else
                        <a data-toggle="collapse" href="#kamus" class="collapsed" aria-expanded="false">
                            <i class="fas fa-book"></i>
                            <p>Kamus</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="kamus">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('stok.index') !!}">
                                        <span class="sub-item">Tabel Items</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('klasifikasi.index') !!}">
                                        <span class="sub-item">Tabel Klasifikasi Items</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('satuan_barang.index') !!}">
                                        <span class="sub-item">Tabel Satuan</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a data-toggle="collapse" href="#pengambilan_barang" class="collapsed" aria-expanded="false">
                            <i class="fas fa-outdent"></i>
                            <p>Pengambilan Barang</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="pengambilan_barang">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{!! route('pengambilan_new.index') !!}">
                                        <span class="sub-item">Tabel Pengambilan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{!! route('data_outbound_new') !!}">
                                        <span class="sub-item">Outbound Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{!! route('sku.index') !!}" class="collapsed" aria-expanded="false">
                            <i class="fas fa-database"></i>
                            <p>SKU</p>
                        </a>
                        <a href="{!! route('pengguna.edit', Auth::user()->id) !!}" class="collapsed" aria-expanded="false">
                            <i class="fa fa-user"></i>
                            <p>Ubah Password</p>
                        </a>
                    @endif
				</li>
			</ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->