function cariData() {
  let input = document.getElementById("cariHewan").value.toUpperCase();
  let tabel = document.getElementById("tabelHewan");
  let baris = tabel.getElementsByTagName("tr");

  for (let i = 1; i < baris.length; i++) {
    let kolomNama = baris[i].getElementsByTagName("td")[1];
    if (kolomNama) {
      let teks = kolomNama.textContent || kolomNama.innerText;
      baris[i].style.display =
        teks.toUpperCase().indexOf(input) > -1 ? "" : "none";
    }
  }
}
