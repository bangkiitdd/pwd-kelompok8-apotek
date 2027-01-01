// Validasi form login: username dan password tidak boleh kosong
function validasiLogin() {
  var username = document.getElementById("username").value.trim();
  var password = document.getElementById("password").value.trim();
  var pesan    = document.getElementById("pesan-js");

  if (username === "" || password === "") {
    pesan.style.display = "block";
    pesan.innerHTML = "Username dan password tidak boleh kosong!";
    return false; // batalkan pengiriman form
  }

  pesan.style.display = "none";
  return true; // lanjut kirim form
}