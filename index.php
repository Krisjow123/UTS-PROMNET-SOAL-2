<?php
$produk = [
    [
        "nama" => "Jasa joki mandor",
        "harga" => 35000,
        "deskripsi" => "Jasa joki mandor , customer ikut dalam pertarungan serta dan hanya menunggu untuk menerima barang rampasan.(35000/1m)",
        "gambar" => "mandor.jpg"
    ],
    [
        "nama" => "Jasa joki value",
        "harga" => 40000,
        "deskripsi" => "jasa joki ini akan dikerjakan oleh worker sepenuhnya dan customer hanya tinggal memberi id/password akunnya.(40000/1m)",
        "gambar" => "value.jpg"
    ],
    [
        "nama" => "Jasa joki koen",
        "harga" => 50000,
        "deskripsi" => "jasa joki koen disini akun akan dikerjakan oleh worker sepenuhnya dan untuk jasa joki koen sendiri akan menerima koen sepenuhnya bukan asset, customer hanya tinggal memberi akunnya.(50000/1m)",
        "gambar" => "koen.jpg"
    ],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="stylesheet" href="style.css">
<title>Jasa Joki Arena Breakout Lengkap</title>

<style>

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
    border: 3px solid #007bff; 
}


.keranjang-section {
    padding: 20px;
    background-color: #f9f9f9;
    margin: 20px 0;
}

.keranjang-list {
    list-style: none;
    padding: 0;
}

.keranjang-list li {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.total-biaya {
    font-weight: bold;
    font-size: 18px;
    margin-top: 10px;
}

</style>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header>
    <div>Joki Arena Breakout Pro</div>
    <nav>
        
        <a href="#produk">Produk</a>
        <a href="#keranjang">Keranjang</a>
        <a href="#form">Pesan</a>
    </nav>
</header>

<section id="profile" class="profile-section">
    <img src="joee.png" alt="Foto Profil">
    <h2>Jasa Joki Arena Breakout Profesional</h2>
    <p>Kami menyediakan jasa joki Arena Breakout dengan aman, cepat, dan terpercaya. Layanan terbaik untuk kamu yang ingin naik rank tanpa ribet.</p>
</section>

<section class="description-section">
    <div>
        <p>Dengan pengalaman bertahun-tahun, tim joki Arena Breakout Pro mengerti seluk-beluk permainan Arena Breakout, sehingga kamu dapat menikmati kemenangan tanpa stres.</p>
    </div>
    <div>
        <p>Keamanan akun menjadi prioritas utama kami. Semua pesanan joki dijamin privasi dan hasil kerja profesional agar kamu puas dan kembali lagi.</p>
    </div>
</section>

<section id="produk" class="produk-section">
    <h3>Produk Jasa Joki Kami</h3>
    <div class="produk-list">
    <?php foreach($produk as $item): ?>
        <div class="card">
            <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
            <h4><?= $item['nama'] ?></h4>
            <p><?= $item['deskripsi'] ?></p>
            <p class="harga">Rp <?= number_format($item['harga'],0,',','.') ?></p>
            <button class="btn-tambah" data-nama="<?= $item['nama'] ?>" data-harga="<?= $item['harga'] ?>">Tambah ke Keranjang</button>
            <button class="btn-batalkan" data-nama="<?= $item['nama'] ?>" data-harga="<?= $item['harga'] ?>">Batalkan</button>
        </div>
    <?php endforeach; ?>
    </div>
</section>

<section id="keranjang" class="keranjang-section">
    <h3>Keranjang Belanja</h3>
    <ul class="keranjang-list" id="keranjang-list">
        <!-- Isi keranjang akan diisi oleh JavaScript -->
    </ul>
    <div class="total-biaya">Total Biaya: Rp <span id="total-biaya">0</span></div>
</section>

<section id="form" class="form-section">
    <h3>Pesan Jasa Joki Sekarang</h3>
    <form id="formPemesanan">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required />
        
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required />
        
        <label for="pesan">Pesan / Detail Joki</label>
        <textarea id="pesan" name="pesan" placeholder="Contoh: Joki rank Bronze, 10 match" required></textarea>
        
        <button type="submit">Kirim Pesanan</button>
    </form>
</section>

<footer>
    &copy; <?= date("Y") ?> Joki Arena Breakout Pro. All rights reserved.
</footer>

<!-- JavaScript untuk Keranjang dan Total Biaya -->
<script>
// Keranjang produk sebagai array objek {nama, harga}
let keranjang = [];
let totalBiaya = 0;

// Fungsi update tampilan keranjang
function updateKeranjang() {
    const list = document.getElementById('keranjang-list');
    list.innerHTML = '';
    keranjang.forEach(item => {
        const li = document.createElement('li');
        li.innerHTML = `<span>${item.nama}</span><span>Rp ${item.harga.toLocaleString('id-ID')}</span>`;
        list.appendChild(li);
    });
    document.getElementById('total-biaya').textContent = totalBiaya.toLocaleString('id-ID');
}

// Tombol tambah ke keranjang
document.querySelectorAll('.btn-tambah').forEach(btn => {
    btn.addEventListener('click', () => {
        const produk = btn.getAttribute('data-nama');
        const harga = parseInt(btn.getAttribute('data-harga'));
        const existing = keranjang.find(item => item.nama === produk);
        if(existing) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: `Produk "${produk}" sudah ada di keranjang.`
            });
        } else {
            keranjang.push({nama: produk, harga: harga});
            totalBiaya += harga;
            updateKeranjang();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: `Produk "${produk}" berhasil ditambahkan ke keranjang!`
            });
        }
    });
});

// Tombol batalkan produk dari keranjang
document.querySelectorAll('.btn-batalkan').forEach(btn => {
    btn.addEventListener('click', () => {
        const produk = btn.getAttribute('data-nama');
        const harga = parseInt(btn.getAttribute('data-harga'));
        const existing = keranjang.find(item => item.nama === produk);
        if(!existing) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: `Produk "${produk}" tidak ada di keranjang.`
            });
        } else {
            Swal.fire({
                title: `Apakah kamu ingin menghapus produk "${produk}" dari keranjang?`,
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if(result.isConfirmed) {
                    keranjang = keranjang.filter(item => item.nama !== produk);
                    totalBiaya -= harga;
                    updateKeranjang();
                    Swal.fire(
                        'Terhapus!',
                        `Produk "${produk}" telah dihapus dari keranjang.`,
                        'success'
                    );
                }
            });
        }
    });
});

// Submit form pemesanan
document.getElementById('formPemesanan').addEventListener('submit', function(e){
    e.preventDefault();
    const nama = this.nama.value.trim();
    const email = this.email.value.trim();
    const pesan = this.pesan.value.trim();

    if(keranjang.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang Kosong',
            text: 'Silakan pilih produk terlebih dahulu sebelum memesan.'
        });
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Pesanan',
        html: `<p><b>Nama:</b> ${nama}</p>
               <p><b>Email:</b> ${email}</p>
               <p><b>Pesan:</b> ${pesan}</p>
               <p><b>Produk:</b> ${keranjang.map(item => item.nama).join(", ")}</p>
               <p><b>Total Biaya:</b> Rp ${totalBiaya.toLocaleString('id-ID')}</p>
               <p>Apakah kamu yakin ingin mengirim pesanan?</p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, kirim',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            // Disini proses kirim data (fetch/ajax, PHP, dll)
            // Untuk demo hanya menampilkan pesan sukses
            return true;
        }
    }).then((result) => {
        if(result.isConfirmed) {
            Swal.fire(
                'Terkirim!',
                'Pesanan kamu berhasil dikirim. Kami akan menghubungi melalui email.',
                'success'
            );
            // Reset form dan keranjang
            this.reset();
            keranjang = [];
            totalBiaya = 0;
            updateKeranjang();
        }
    });
});
</script>

</body>
</html>