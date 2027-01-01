// ====================================================
// transaksi.js - logika form transaksi multi-item
// (variabel daftarObat & barisLama dikirim dari transaksi.php)
// ====================================================

// ----- Fungsi bantu -----
function formatRupiah(angka) {
  return "Rp " + Number(angka).toLocaleString("id-ID");
}

function cariObat(id) {
  for (var i = 0; i < daftarObat.length; i++) {
    if (String(daftarObat[i].id_obat) === String(id)) {
      return daftarObat[i];
    }
  }
  return null;
}

// ----- Langkah 4: tambah & hapus baris item -----
function isiOpsi(select, idTerpilih) {
  var kosong = document.createElement("option");
  kosong.value = "";
  kosong.textContent = "-- Pilih obat --";
  select.appendChild(kosong);

  daftarObat.forEach(function (o) {
    var opt = document.createElement("option");
    opt.value = o.id_obat;
    opt.textContent = o.kode_obat + " - " + o.nama_obat + " (" + o.satuan + ")";
    if (Number(o.stok) === 0) {
      opt.disabled = true;
      opt.textContent += " - STOK HABIS";
    }
    if (String(o.id_obat) === String(idTerpilih)) {
      opt.selected = true;
    }
    select.appendChild(opt);
  });
}

function tambahBaris(idObat, jumlah) {
  var tr = document.createElement("tr");
  tr.innerHTML =
    '<td><select name="id_obat[]" class="pilih-obat" onchange="hitungTotal()"></select></td>' +
    '<td class="harga">Rp 0</td>' +
    '<td class="stok">-</td>' +
    '<td><input type="number" name="jumlah[]" class="input-jumlah" min="1" value="' + (jumlah || 1) + '" oninput="hitungTotal()"></td>' +
    '<td class="subtotal">Rp 0</td>' +
    '<td><button type="button" class="btn btn-bahaya" onclick="hapusBaris(this)">Hapus</button></td>';

  isiOpsi(tr.querySelector(".pilih-obat"), idObat);
  document.getElementById("body-item").appendChild(tr);
  hitungTotal();
}

function hapusBaris(tombol) {
  var tr = tombol.parentNode.parentNode;
  tr.parentNode.removeChild(tr);
  hitungTotal();
}

// ----- Langkah 5: hitung subtotal & total otomatis -----
function hitungTotal() {
  var baris = document.querySelectorAll("#body-item tr");
  var total = 0;

  baris.forEach(function (tr) {
    var id     = tr.querySelector(".pilih-obat").value;
    var jumlah = parseInt(tr.querySelector(".input-jumlah").value) || 0;
    var obat   = cariObat(id);

    var harga    = obat ? Number(obat.harga_jual) : 0;
    var subtotal = harga * jumlah;

    tr.querySelector(".harga").textContent    = formatRupiah(harga);
    tr.querySelector(".stok").textContent     = obat ? obat.stok : "-";
    tr.querySelector(".subtotal").textContent = formatRupiah(subtotal);

    total += subtotal;
  });

  document.getElementById("total-tampil").textContent = formatRupiah(total);
}

// ----- Langkah 6: validasi sebelum form dikirim -----
function tampilPesan(teks) {
  var pesan = document.getElementById("pesan-js");
  pesan.style.display = "block";
  pesan.textContent = teks;
  window.scrollTo(0, 0);
  return false;
}

function validasiTransaksi() {
  var baris = document.querySelectorAll("#body-item tr");

  if (baris.length === 0) {
    return tampilPesan("Tambahkan minimal 1 item obat!");
  }

  for (var i = 0; i < baris.length; i++) {
    var id     = baris[i].querySelector(".pilih-obat").value;
    var jumlah = parseInt(baris[i].querySelector(".input-jumlah").value);
    var nomor  = i + 1;

    if (id === "") {
      return tampilPesan("Baris " + nomor + ": pilih obat terlebih dahulu!");
    }
    if (isNaN(jumlah) || jumlah <= 0) {
      return tampilPesan("Baris " + nomor + ": jumlah harus diisi dan lebih dari 0!");
    }
    if (jumlah > Number(cariObat(id).stok)) {
      return tampilPesan("Baris " + nomor + ": jumlah melebihi stok yang tersedia!");
    }
  }

  document.getElementById("pesan-js").style.display = "none";
  return true;
}


// ----- Saat halaman dibuka: tampilkan 1 baris kosong (atau isi ulang input lama) -----
window.onload = function () {
  if (barisLama.length > 0) {
    barisLama.forEach(function (b) {
      tambahBaris(b.id_obat, b.jumlah);
    });
  } else {
    tambahBaris();
  }
};