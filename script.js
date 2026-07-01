/* ======================================
   HOUSINGWEB JAVASCRIPT
====================================== */

/* ===========================
   VALIDASI FORM TAMBAH
=========================== */

function validasiForm(){

    let nama = document.forms["formRumah"]["nama_rumah"].value.trim();
    let harga = document.forms["formRumah"]["harga"].value;
    let lokasi = document.forms["formRumah"]["lokasi"].value.trim();
    let tipe = document.forms["formRumah"]["tipe"].value.trim();
    let luas = document.forms["formRumah"]["luas_tanah"].value;

    if(nama==""){

        alert("Nama rumah wajib diisi.");
        return false;

    }

    if(harga=="" || harga<=0){

        alert("Harga rumah tidak valid.");
        return false;

    }

    if(lokasi==""){

        alert("Lokasi rumah wajib diisi.");
        return false;

    }

    if(tipe==""){

        alert("Tipe rumah wajib diisi.");
        return false;

    }

    if(luas=="" || luas<=0){

        alert("Luas tanah tidak valid.");
        return false;

    }

    return true;

}

/* ===========================
   KONFIRMASI HAPUS
=========================== */

function konfirmasiHapus(){

    return confirm("Yakin ingin menghapus data rumah ini?");

}

/* ===========================
   SEARCH OTOMATIS
=========================== */

const searchInput = document.querySelector("input[name='cari']");

if(searchInput){

    searchInput.addEventListener("keyup",function(e){

        if(e.key==="Enter"){

            this.form.submit();

        }

    });

}

/* ===========================
   LOADING
=========================== */

window.onload = function(){

    console.log("HousingWeb berhasil dijalankan.");

}