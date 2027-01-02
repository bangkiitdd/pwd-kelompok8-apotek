// ==================================================== 
// obat.js - JavaScript untuk fitur Master Obat 
// ==================================================== 

// ----- Validasi form tambah & edit obat ----- 
function tampilPesan(teks, idKolom) { 
  var pesan = document.getElementById("pesan-js"); 
  pesan.style.display = "block"; 
  pesan.textContent = teks; 
  if (idKolom) { 
    document.getElementById(idKolom).focus(); 
  } 
  return false;
} 

function validasiFormObat() { 
  var kolom = [ 
    ["kode_obat", "Kode obat"], 
    ["nama_obat", "Nama obat"], 
    ["kategori", "Kategori"], 
    ["satuan", "Satuan"], 
    ["harga_jual", "Harga"], 
    ["stok", "Stok"] 
  ];

// 1. Semua kolom wajib diisi 
for (var i = 0; i < kolom.length; i++) { 
  var nilai = document.getElementById(kolom[i][0]).value.trim(); 
  if (nilai === "") { 
    return tampilPesan(kolom[i][1] + " wajib diisi!", kolom[i][0]); 
  } 
}

// 2. Harga tidak boleh negatif dan harus bilangan bulat 
var harga = document.getElementById("harga_jual").value.trim(); 
if (!/^\d+$/.test(harga)) { 
  return tampilPesan("Harga harus berupa angka bulat dan tidak boleh negatif!", "harga_jual");
} 

// 3. Stok tidak boleh negatif dan harus bilangan bulat 
var stok = document.getElementById("stok").value.trim(); 
if (!/^\d+$/.test(stok)) { 
  return tampilPesan("Stok harus berupa bilangan bulat dan tidak boleh negatif!", "stok"); 
}

  document.getElementById("pesan-js").style.display = "none"; 
  return true;
}

// ----- Konfirmasi sebelum menghapus obat ----- 
function konfirmasiHapus(form) { 
    var nama = form.getAttribute("data-nama"); 
    return confirm('Yakin ingin menghapus obat "' + nama + '"?\nData yang sudah dihapus tidak dapat dikembalikan.'); 
}