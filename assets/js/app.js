/**
 * SIPALAT - skrip antarmuka.
 *
 * Berisi interaksi kecil yang dipakai lintas halaman: konfirmasi hapus,
 * baris dinamis pada form peminjaman, dan simulasi denda.
 */
(function () {
    'use strict';

    /**
     * Meminta konfirmasi sebelum form dengan atribut data-konfirmasi dikirim.
     */
    function pasangKonfirmasi() {
        document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.dataset.konfirmasi)) {
                    event.preventDefault();
                }
            });
        });
    }

    /**
     * Form pengajuan: menambah dan menghapus baris alat secara dinamis.
     */
    function pasangBarisAlat() {
        var wadah = document.getElementById('baris-alat');
        var tombol = document.getElementById('tambah-baris');

        if (!wadah || !tombol) {
            return;
        }

        tombol.addEventListener('click', function () {
            var contoh = wadah.querySelector('.baris-alat');
            if (!contoh) {
                return;
            }

            var baru = contoh.cloneNode(true);
            baru.querySelectorAll('select, input').forEach(function (el) {
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else if (el.type === 'number') {
                    el.value = '1';
                }
            });

            wadah.appendChild(baru);
            perbaruiTombolHapus();
        });

        wadah.addEventListener('click', function (event) {
            var tombolHapus = event.target.closest('.hapus-baris');
            if (!tombolHapus) {
                return;
            }

            if (wadah.querySelectorAll('.baris-alat').length > 1) {
                tombolHapus.closest('.baris-alat').remove();
                perbaruiTombolHapus();
            }
        });

        /** Tombol hapus dinonaktifkan bila hanya tersisa satu baris. */
        function perbaruiTombolHapus() {
            var baris = wadah.querySelectorAll('.baris-alat');
            baris.forEach(function (el) {
                var tombolHapus = el.querySelector('.hapus-baris');
                if (tombolHapus) {
                    tombolHapus.disabled = baris.length === 1;
                }
            });
        }

        perbaruiTombolHapus();
    }

    /**
     * Form pengembalian: menghitung ulang denda saat tanggal diubah.
     * Perhitungan final tetap dilakukan di basis data (fn_hitung_denda).
     */
    function pasangSimulasiDenda() {
        var input = document.getElementById('tgl_kembali');
        var papan = document.getElementById('papan-denda');

        if (!input || !papan) {
            return;
        }

        var jatuhTempo = papan.dataset.jatuhTempo;
        var tarif = parseInt(papan.dataset.tarif, 10) || 0;

        function hitung() {
            var selisih = Math.floor(
                (new Date(input.value) - new Date(jatuhTempo)) / 86400000
            );

            if (isNaN(selisih) || selisih < 0) {
                selisih = 0;
            }

            var denda = selisih * tarif;

            papan.querySelector('.nilai-telat').textContent = selisih + ' hari';
            papan.querySelector('.nilai-denda').textContent =
                'Rp ' + denda.toLocaleString('id-ID');

            papan.classList.toggle('alert-danger', denda > 0);
            papan.classList.toggle('alert-success', denda === 0);
        }

        input.addEventListener('change', hitung);
        hitung();
    }

    document.addEventListener('DOMContentLoaded', function () {
        pasangKonfirmasi();
        pasangBarisAlat();
        pasangSimulasiDenda();
    });
})();
