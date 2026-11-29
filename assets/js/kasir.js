// Logika halaman kasir: keranjang, voucher diskon, hitung total, kirim transaksi

let keranjang = [];     // isi: {id, nama, harga, jumlah}
let kategoriAktif = 0;  // 0 = semua kategori
let kodeAktif = '';     // kode diskon yang sedang dipakai
let diskon = 0;         // nominal diskon (dihitung oleh server)

// Ubah angka jadi format Rupiah
function rp(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

// Mengamankan teks supaya tidak dibaca sebagai HTML
function esc(teks) {
    const div = document.createElement('div');
    div.textContent = teks;
    return div.innerHTML;
}

// ----- Menampilkan daftar produk -----
function tampilProduk() {
    let html = '';
    produk.forEach(function (p) {
        if (kategoriAktif != 0 && p.id_kategori != kategoriAktif) return;

        const foto = p.foto_url
            ? '<img src="' + p.foto_url + '" alt="">'
            : '<div class="foto-kosong">' + esc(p.nama_barang.charAt(0)) + '</div>';
        const tombol = p.stok > 0
            ? '<button class="btn btn-biru btn-full" onclick="tambah(' + p.id_barang + ')">Tambah</button>'
            : '<button class="btn btn-full" disabled>Stok habis</button>';

        html += '<div class="produk-card">' + foto +
            '<h4>' + esc(p.nama_barang) + '</h4>' +
            '<p>Stok ' + p.stok + '</p>' +
            '<p class="harga">' + rp(p.harga) + '</p>' + tombol + '</div>';
    });
    document.getElementById('daftar-produk').innerHTML = html || '<p class="kosong">Belum ada barang.</p>';
}

function pilihKategori(id, tombol) {
    kategoriAktif = id;
    document.querySelectorAll('#tab-kategori button').forEach(function (b) { b.classList.remove('aktif'); });
    tombol.classList.add('aktif');
    tampilProduk();
}

// ----- Keranjang -----
function tambah(id) {
    const p = produk.find(function (x) { return x.id_barang == id; });
    const item = keranjang.find(function (x) { return x.id == id; });

    if (item) {
        if (item.jumlah >= p.stok) { alert('Stok ' + p.nama_barang + ' hanya ' + p.stok); return; }
        item.jumlah++;
    } else {
        keranjang.push({ id: p.id_barang, nama: p.nama_barang, harga: Number(p.harga), jumlah: 1 });
    }
    tampilKeranjang();
}

function ubahJumlah(id, perubahan) {
    const item = keranjang.find(function (x) { return x.id == id; });
    const p = produk.find(function (x) { return x.id_barang == id; });
    const baru = item.jumlah + perubahan;

    if (baru < 1) { hapusItem(id); return; }
    if (baru > p.stok) { alert('Stok ' + p.nama_barang + ' hanya ' + p.stok); return; }
    item.jumlah = baru;
    tampilKeranjang();
}

function hapusItem(id) {
    keranjang = keranjang.filter(function (x) { return x.id != id; });
    tampilKeranjang();
}

function tampilKeranjang() {
    let html = '';
    let ringkasan = '';
    let totalItem = 0;
    keranjang.forEach(function (i) {
        totalItem += i.jumlah;
        html += '<div class="item-keranjang"><div><b>' + esc(i.nama) + '</b>' +
            '<div class="jumlah"><button onclick="ubahJumlah(' + i.id + ', -1)">-</button>' + i.jumlah +
            '<button onclick="ubahJumlah(' + i.id + ', 1)">+</button>' +
            '<button class="hapus-item" onclick="hapusItem(' + i.id + ')">Hapus</button></div></div>' +
            '<b>' + rp(i.harga * i.jumlah) + '</b></div>';
        ringkasan += '<div class="rincian"><span>' + esc(i.nama) + ' ×' + i.jumlah + '</span><span>' + rp(i.harga * i.jumlah) + '</span></div>';
    });
    document.getElementById('isi-keranjang').innerHTML = html || '<p class="kosong">Keranjang masih kosong.</p>';
    document.getElementById('ringkasan-item').innerHTML = ringkasan;
    document.getElementById('jumlah-item').textContent = totalItem + ' item';

    // Isi keranjang berubah -> syarat diskon perlu dicek ulang ke server
    cekDiskon();
}

// ----- Voucher diskon -----
function setPesan(teks, berhasil) {
    const el = document.getElementById('pesan-diskon');
    el.textContent = teks;
    el.className = 'pesan-diskon ' + (teks == '' ? '' : (berhasil ? 'ok' : 'gagal'));
}

// Tanya ke server: kode ini bisa dipakai untuk isi keranjang sekarang? Berapa potongannya?
async function cekDiskon() {
    if (kodeAktif == '') { diskon = 0; hitung(); return; }
    if (keranjang.length == 0) {
        diskon = 0;
        setPesan('Tambahkan barang dulu untuk memakai diskon.', false);
        hitung();
        return;
    }
    try {
        const respon = await fetch('cek_diskon.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                kode: kodeAktif,
                items: keranjang.map(function (i) { return { id: i.id, jumlah: i.jumlah }; })
            })
        });
        const hasil = await respon.json();
        diskon = hasil.sukses ? hasil.diskon : 0;
        setPesan(hasil.pesan, hasil.sukses);
    } catch (err) {
        diskon = 0;
        setPesan('Gagal menghubungi server.', false);
    }
    hitung();
}

function pakaiDiskon() {
    const kode = document.getElementById('kode-diskon').value.trim().toUpperCase();
    if (kode == '') { alert('Masukkan kode diskon dulu.'); return; }
    kodeAktif = kode;
    cekDiskon();
}

function hapusDiskon() {
    kodeAktif = '';
    diskon = 0;
    document.getElementById('kode-diskon').value = '';
    setPesan('', true);
    hitung();
}

// ----- Hitung subtotal, total, kembalian -----
function ambilAngka() {
    const subtotal = keranjang.reduce(function (s, i) { return s + i.harga * i.jumlah; }, 0);
    const potongan = diskon > subtotal ? subtotal : diskon;
    const total = subtotal - potongan;
    const bayar = Number(document.getElementById('bayar').value) || 0;
    return { subtotal: subtotal, potongan: potongan, total: total, bayar: bayar };
}

function hitung() {
    const a = ambilAngka();
    document.getElementById('subtotal').textContent = rp(a.subtotal);
    document.getElementById('diskon-tampil').textContent = '- ' + rp(a.potongan);
    document.getElementById('total-keranjang').textContent = rp(a.total);
    document.getElementById('total').textContent = rp(a.total);
    document.getElementById('kembalian').textContent = rp(a.bayar > a.total ? a.bayar - a.total : 0);
}

// ----- Kirim transaksi ke server -----
async function prosesBayar() {
    const a = ambilAngka();
    if (keranjang.length == 0) { alert('Keranjang masih kosong.'); return; }
    if (a.bayar < a.total) { alert('Jumlah bayar kurang dari total.'); return; }

    const data = {
        items: keranjang.map(function (i) { return { id: i.id, jumlah: i.jumlah }; }),
        kode: kodeAktif,      // yang dikirim KODE-nya, nominal dihitung ulang oleh server
        bayar: a.bayar
    };

    try {
        const respon = await fetch('proses_transaksi.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const hasil = await respon.json();

        if (!hasil.sukses) { alert(hasil.pesan); return; }

        // Kurangi stok di tampilan supaya sesuai database
        keranjang.forEach(function (i) {
            const p = produk.find(function (x) { return x.id_barang == i.id; });
            p.stok = p.stok - i.jumlah;
        });

        document.getElementById('info-sukses').textContent =
            hasil.kode + ' · Kembalian ' + rp(a.bayar - a.total);
        document.getElementById('link-struk').href = 'struk.php?id=' + hasil.id;
        document.getElementById('modal-sukses').classList.add('tampil');
    } catch (err) {
        alert('Gagal menghubungi server. Coba lagi.');
    }
}

function tutupModal() {
    document.getElementById('modal-sukses').classList.remove('tampil');
    keranjang = [];
    document.getElementById('bayar').value = '';
    hapusDiskon();
    tampilProduk();
    tampilKeranjang();
}

// Jalankan saat halaman dibuka
tampilProduk();
tampilKeranjang();
