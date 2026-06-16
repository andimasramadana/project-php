<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OJOL PIRAKA — Sistem Perhitungan Ojek Online</title>
    <meta name="description" content="Sistem perhitungan tarif ojek online modern dengan tampilan graffiti street art">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<canvas id="particleCanvas"></canvas>

<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="loader-logo">
            <i class="fas fa-motorcycle"></i>
        </div>
        <div class="loader-bars">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
        <p class="loader-text">LOADING...</p>
    </div>
</div>

<div id="toast" role="alert"></div>

<div class="super-container" id="mainContent">

    <div class="header-bar">
        <div class="user-greeting">
            <div class="avatar-wrapper" id="avatarWrap" onclick="document.getElementById('avatarInput').click()" title="Klik untuk ganti foto">
                <img id="avatarImage" src="ojek.png" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'" alt="Foto Profil">
                <div class="avatar-overlay"><i class="fas fa-camera"></i></div>
                <div class="avatar-ring"></div>
                <input type="file" id="avatarInput" accept="image/*" style="display:none;" onchange="loadAvatar(event)">
            </div>
            <div class="greeting-text">
                <div class="greeting-badge"><i class="fas fa-circle-check"></i> ONLINE</div>
                <h2 id="greetText">Selamat Datang!</h2>
                <p><i class="fas fa-bolt"></i> OJOL PIRAKA &mdash; SUPER APP V3.0</p>
            </div>
        </div>
        <div class="tools">
            <div class="digital-clock" id="clock">
                <i class="fas fa-satellite-dish blink-icon"></i>
                <span id="clockTime">00:00</span>
                <span class="clock-wib">WIB</span>
            </div>
            <button class="theme-toggle" id="themeBtn" onclick="toggleTheme()" title="Ganti Tema">
                <i class="fas fa-sun"></i>
            </button>
            <button class="sound-toggle" id="soundBtn" onclick="toggleSound()" title="Suara">
                <i class="fas fa-volume-up"></i>
            </button>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-item">
            <i class="fas fa-motorcycle"></i>
            <div>
                <span class="stat-num" data-target="1247">0</span>
                <span class="stat-label">Trip Hari Ini</span>
            </div>
        </div>
        <div class="stat-item">
            <i class="fas fa-star"></i>
            <div>
                <span class="stat-num" data-target="498" data-decimal="true">0</span>
                <span class="stat-label">Rating</span>
            </div>
        </div>
        <div class="stat-item">
            <i class="fas fa-users"></i>
            <div>
                <span class="stat-num" data-target="8830">0</span>
                <span class="stat-label">Pengguna Aktif</span>
            </div>
        </div>
        <div class="stat-item">
            <i class="fas fa-shield-halved"></i>
            <div>
                <span class="stat-num" data-target="100">0</span>
                <span class="stat-label">% Aman</span>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">

        <div class="panel form-panel">
            <div class="panel-glow"></div>
            <h3 class="panel-title">
                <span class="title-icon"><i class="fas fa-map-location-dot"></i></span>
                Detail Perjalanan
                <span class="title-badge">LIVE</span>
            </h3>

            <div class="map-preview">
                <div class="map-dots">
                    <span class="map-dot origin" title="Titik Awal"><i class="fas fa-circle-dot"></i></span>
                    <span class="map-dot destination" title="Tujuan"><i class="fas fa-location-dot"></i></span>
                    <div class="map-route-line"></div>
                    <div class="map-bike-anim"><i class="fas fa-motorcycle"></i></div>
                </div>
                <div class="map-label-row">
                    <span>Titik Jemput</span>
                    <span>Tujuan</span>
                </div>
            </div>

            <form id="ojolForm" action="" method="POST" onsubmit="handleFormSubmit(event)" novalidate>
                <div class="form-group">
                    <label for="nama"><i class="fas fa-user"></i> Nama Pelanggan</label>
                    <div class="input-wrapper">
                        <input type="text" id="nama" name="Nama_Pelanggan" placeholder="Ketik nama Anda..." required autocomplete="name">
                        <span class="input-highlight"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP</label>
                    <div class="input-wrapper">
                        <input type="number" id="no_hp" name="No_HP" placeholder="08xxxxxxxxxx" required>
                        <span class="input-highlight"></span>
                        <div class="gps-tracker"><div class="gps-dot"></div></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jarak"><i class="fas fa-route"></i> Jarak Tempuh (KM)</label>
                    <div class="input-wrapper">
                        <input type="number" id="jarak" name="Jarak_Tempuh" step="0.1" min="0.1" placeholder="Contoh: 5.5" required oninput="estimatePrice()">
                        <span class="input-highlight"></span>
                    </div>
                    <div class="distance-slider-track" id="distanceTrack">
                        <div class="distance-slider-fill" id="distanceFill"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="voucher"><i class="fas fa-ticket"></i> Kode Voucher <small>(Opsional)</small></label>
                    <div class="input-wrapper voucher-wrap">
                        <input type="text" id="voucher" name="Kode_Voucher" placeholder="HEMAT10 / HEMAT20 / HEMAT30" style="text-transform:uppercase;">
                        <button type="button" class="voucher-check-btn" onclick="checkVoucher()"><i class="fas fa-tag"></i></button>
                        <span class="input-highlight"></span>
                    </div>
                    <div class="voucher-badge" id="voucherBadge"></div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label><i class="fas fa-motorcycle"></i> Layanan</label>
                        <div class="input-wrapper">
                            <select name="Jenis_Layanan" id="layanan" onchange="estimatePrice()">
                                <option value="Goride Reguler">🏍️ Goride Reguler</option>
                                <option value="Goride Prioritas">⚡ Goride Prioritas</option>
                                <option value="Gocar">🚗 Gocar</option>
                                <option value="Gocar XL">🚙 Gocar XL</option>
                                <option value="Gofood">🍔 Gofood</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-wallet"></i> Pembayaran</label>
                        <div class="input-wrapper">
                            <select name="Metode_Pembayaran">
                                <option value="cash">💵 Uang Tunai</option>
                                <option value="ewallet">📱 GoPay / E-Wallet</option>
                                <option value="transfer_bank">🏦 Transfer Bank</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="price-estimate" id="priceEstimate">
                    <div class="est-label"><i class="fas fa-calculator"></i> Estimasi Biaya</div>
                    <div class="est-amount" id="estAmount">— Isi jarak dulu —</div>
                </div>

                <input type="hidden" name="hitung" value="1">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-bg"></span>
                    <span class="btn-content">
                        <i class="fas fa-rocket"></i>
                        <span>Hitung &amp; Pesan Sekarang</span>
                    </span>
                    <span class="btn-particles"></span>
                </button>
            </form>
        </div>

        <div class="panel result-panel">
            <div class="panel-glow glow-blue"></div>
            <h3 class="panel-title">
                <span class="title-icon"><i class="fas fa-receipt"></i></span>
                Tiket &amp; Tagihan
                <span class="title-badge blue">STRUK</span>
            </h3>

            <?php

            require_once 'classes.php';

            if (isset($_POST['hitung']) && strlen($_POST['No_HP']) >= 10 && strlen($_POST['No_HP']) <= 12) {
                $tarifLayanan = 0;
                if ($_POST['Jenis_Layanan'] == "Goride Reguler"){ $tarifLayanan = 2500; }
                if ($_POST['Jenis_Layanan'] == "Goride Prioritas"){ $tarifLayanan = 3000; }
                if ($_POST['Jenis_Layanan'] == "Gocar"){ $tarifLayanan = 4500; }
                if ($_POST['Jenis_Layanan'] == "Gocar XL"){ $tarifLayanan = 6000; }
                if ($_POST['Jenis_Layanan'] == "Gofood"){ $tarifLayanan = 2000; }

                $objPelanggan = new Pelanggan($_POST['Nama_Pelanggan'], $_POST['No_HP'], 0);
                $objLayanan   = new Layanan($_POST['Jenis_Layanan'], $tarifLayanan, "Unit 1");
                $objVoucher   = new Voucher($_POST['Kode_Voucher']);
                $objPembayaran = new Pembayaran1(1000, 2500, 0, $_POST['Metode_Pembayaran']);
                $hasil = new Transaksi($objPelanggan, $objLayanan, $objPembayaran, $objVoucher, $_POST['Jarak_Tempuh']);

                $trxNo   = rand(10000,99999);
                $barcode = str_pad(rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            ?>
                <div class="receipt-card" id="receiptCard">
                    <div class="receipt-shine"></div>
                    <div class="r-header">
                        <div class="r-logo"><i class="fas fa-motorcycle"></i></div>
                        <h3>OJOL PIRAKA</h3>
                        <p>JL. RAYA TAJUR NO. 2026</p>
                        <p>JAKARTA — INDONESIA</p>
                        <p>NPWP: 01.234.567.8-999.000</p>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-row"><span>BON#</span><span class="highlight-val">TRX-<?php echo $trxNo; ?></span></div>
                    <div class="r-row"><span>TGL</span><span><?php echo date('d-m-y'); ?></span></div>
                    <div class="r-row"><span>JAM</span><span><?php echo date('H:i:s'); ?></span></div>
                    <div class="r-row"><span>KASIR</span><span>DIMAS.R</span></div>

                    <div class="r-divider"></div>

                    <div class="r-row"><span>PELANGGAN</span><span><?php echo strtoupper($hasil->pelanggan->getNama()); ?></span></div>
                    <div class="r-row"><span>LAYANAN</span><span><?php echo strtoupper($hasil->layanan->getJenis()); ?></span></div>
                    <div class="r-row"><span>BAYAR</span><span><?php echo strtoupper($hasil->pembayaran->getmetode()); ?></span></div>

                    <div class="r-divider"></div>

                    <div class="r-row">
                        <span>TARIF (<?php echo $hasil->jarakTempuh; ?> KM)</span>
                        <span>Rp<?php echo number_format($hasil->hitungSubtotal(), 0, ',', '.'); ?></span>
                    </div>
                    <div class="r-row">
                        <span>BIAYA ADMIN</span>
                        <span>Rp<?php echo number_format($hasil->pembayaran->getBiayaAdmin(), 0, ',', '.'); ?></span>
                    </div>

                    <?php if($hasil->hitungDiskonMember() > 0): ?>
                    <div class="r-row discount-row">
                        <span>DISC JARAK 5%</span>
                        <span>-Rp<?php echo number_format($hasil->hitungDiskonMember(), 0, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if($hasil->hitungDiskonVoucher() > 0): ?>
                    <div class="r-row discount-row">
                        <span>PROMO <?php echo strtoupper($_POST['Kode_Voucher']); ?></span>
                        <span>-Rp<?php echo number_format($hasil->hitungDiskonVoucher(), 0, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="r-divider"></div>

                    <div class="r-row total">
                        <span>TOTAL BAYAR</span>
                        <span>Rp<?php echo number_format($hasil->hitungTotal(), 0, ',', '.'); ?></span>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-row reward-row">
                        <span><i class="fas fa-gem"></i> REWARD POIN</span>
                        <span class="poin-val">+<?php echo $hasil->pelanggan->tambahpoin($hasil->hitungTotal()); ?> POIN</span>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-footer">
                        <p>LAYANAN KONSUMEN: 1500280</p>
                        <p>SMS/WA: 08123456789</p>
                        <p class="thank-you">✦ TERIMA KASIH ✦</p>
                        <p>SELAMAT MENIKMATI PERJALANAN!</p>
                    </div>

                    <div class="barcode">
                        <div class="bar b1"></div><div class="bar b3"></div><div class="bar b2"></div><div class="bar b4"></div>
                        <div class="bar b1"></div><div class="bar b4"></div><div class="bar b2"></div><div class="bar b1"></div>
                        <div class="bar b3"></div><div class="bar b4"></div><div class="bar b1"></div><div class="bar b2"></div>
                        <div class="bar b3"></div><div class="bar b1"></div><div class="bar b4"></div><div class="bar b2"></div>
                        <div class="bar b3"></div><div class="bar b1"></div><div class="bar b2"></div><div class="bar b4"></div>
                        <div class="bar b1"></div><div class="bar b3"></div>
                    </div>
                    <div class="barcode-num"><?php echo $barcode; ?></div>
                </div>

                <div class="receipt-actions">
                    <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Cetak Struk</button>
                    <button class="btn-share" onclick="shareReceipt()"><i class="fas fa-share-nodes"></i> Bagikan</button>
                </div>

            <?php
            } else {
                if(isset($_POST['hitung'])) {
                    echo "<script>document.addEventListener('DOMContentLoaded', function() { showToast('error', 'Gagal! No HP harus 10-12 digit.'); });</script>";
                }
            ?>
                <div class="empty-state">
                    <div class="empty-icon-wrap">
                        <i class="fas fa-motorcycle"></i>
                        <div class="empty-pulse"></div>
                    </div>
                    <h4>Belum Ada Tagihan</h4>
                    <p>Isi formulir perjalanan di sebelah kiri dan klik <strong>"Hitung &amp; Pesan"</strong> untuk melihat struk Anda.</p>
                    <div class="tips-box">
                        <p><i class="fas fa-lightbulb"></i> <strong>Tips:</strong> Gunakan voucher <span class="code-chip">HEMAT10</span>, <span class="code-chip">HEMAT20</span>, atau <span class="code-chip">HEMAT30</span> untuk diskon!</p>
                    </div>
                </div>
            <?php } ?>

            <?php if(isset($hasil)) { ?>
                <div class="transaksi-count">
                    <i class="fas fa-database"></i>
                    TOTAL TRANSAKSI SERVER:
                    <strong><?php echo Transaksi::gettotaltransaksi(); ?></strong>
                </div>
            <?php } ?>
        </div>

    </div>

    <footer class="site-footer">
        <p><i class="fas fa-bolt"></i> OJOL PIRAKA &copy; 2026 — Built with <i class="fas fa-heart" style="color:var(--pink)"></i> &amp; Street Art Vibes</p>
    </footer>

</div>

<script src="script.js"></script>
</body>
</html>
