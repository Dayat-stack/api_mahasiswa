@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@push('styles')
<style>
    body {
        background: #f4f6f9;
        min-height: 100vh;
    }

    .main-content {
        padding: 35px 0;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    }

    .table th {
        background: #e9ecef;
    }

    .btn {
        border-radius: 7px;
    }

    .judul {
        font-weight: 700;
        color: #343a40;
    }
</style>
@endpush

@section('content')

<div class="container main-content">

    <!-- JUDUL HALAMAN -->
    <div class="mb-4">
        <h2 class="judul">Data Mahasiswa</h2>
        <p class="text-muted">
            Aplikasi CRUD Mahasiswa menggunakan Laravel RESTful API dan AJAX.
        </p>
    </div>

    <!-- FORM TAMBAH DAN EDIT -->
    <div class="card mb-4">
        <div class="card-body">

            <h5 class="mb-3" id="formTitle">
                Tambah Data Mahasiswa
            </h5>

            <form id="formMahasiswa">

                <input type="hidden" id="mahasiswa_id">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" id="nim" class="form-control"
                            placeholder="Masukkan NIM" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" id="nama" class="form-control"
                            placeholder="Masukkan nama mahasiswa" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" id="jurusan" class="form-control"
                            placeholder="Masukkan jurusan" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" class="form-control"
                            placeholder="Masukkan email" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary" id="btnSimpan">
                    Simpan Data
                </button>

                <button type="button" class="btn btn-secondary"
                    id="btnBatal" onclick="resetForm()" hidden>
                    Batal
                </button>

            </form>

        </div>
    </div>


    <!-- TABEL DATA MAHASISWA -->
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Daftar Mahasiswa</h5>

                <button class="btn btn-outline-primary btn-sm"
                    onclick="loadData()">
                    Refresh Data
                </button>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelMahasiswa">
                        <tr>
                            <td colspan="6" class="text-center">
                                Memuat data...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection


@push('scripts')

<script>

    const API_URL = '/api/mahasiswa';


    // =====================================
    // READ DATA (GET)
    // =====================================

    function loadData() {

        fetch(API_URL, {
            headers: {
                'Accept': 'application/json'
            }
        })

        .then(response => {

            if (!response.ok) {
                throw new Error('Gagal mengambil data mahasiswa!');
            }

            return response.json();

        })

        .then(result => {

            const tabel = document.getElementById('tabelMahasiswa');

            tabel.innerHTML = '';

            if (result.data.length === 0) {

                tabel.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data mahasiswa
                        </td>
                    </tr>
                `;

                return;
            }

            result.data.forEach((mhs, index) => {

                const row = document.createElement('tr');

                const values = [
                    index + 1,
                    mhs.nim,
                    mhs.nama,
                    mhs.jurusan,
                    mhs.email
                ];

                values.forEach(value => {

                    const cell = document.createElement('td');

                    cell.textContent = value ?? '';

                    row.appendChild(cell);

                });

                const aksi = document.createElement('td');

                aksi.innerHTML = `
                    <button class="btn btn-warning btn-sm me-1"
                        onclick="editData(${Number(mhs.id)})">
                        Edit
                    </button>

                    <button class="btn btn-danger btn-sm"
                        onclick="hapusData(${Number(mhs.id)})">
                        Hapus
                    </button>
                `;

                row.appendChild(aksi);

                tabel.appendChild(row);

            });

        })

        .catch(error => {

            Swal.fire('Error', error.message, 'error');

        });

    }


    // =====================================
    // CREATE DAN UPDATE (POST / PUT)
    // =====================================

    document.getElementById('formMahasiswa')
        .addEventListener('submit', function(e) {

        e.preventDefault();

        const id = document.getElementById('mahasiswa_id').value;

        const data = {
            nim: document.getElementById('nim').value.trim(),
            nama: document.getElementById('nama').value.trim(),
            jurusan: document.getElementById('jurusan').value.trim(),
            email: document.getElementById('email').value.trim()
        };

        const method = id ? 'PUT' : 'POST';

        const url = id ? `${API_URL}/${id}` : API_URL;

        fetch(url, {

            method: method,

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify(data)

        })

        .then(async response => {

            const result = await response.json();

            if (!response.ok) {
                throw result;
            }

            return result;

        })

        .then(result => {

            Swal.fire('Berhasil!', result.message, 'success');

            resetForm();

            loadData();

        })

        .catch(error => {

            let pesan = error.message || 'Terjadi kesalahan!';

            if (error.errors) {

                pesan = Object.values(error.errors)
                    .flat()
                    .join('<br>');

            }

            Swal.fire({
                title: 'Gagal!',
                html: pesan,
                icon: 'error'
            });

        });

    });


    // =====================================
    // EDIT DATA
    // =====================================

    function editData(id) {

        fetch(`${API_URL}/${id}`, {
            headers: {
                'Accept': 'application/json'
            }
        })

        .then(response => {

            if (!response.ok) {
                throw new Error('Data tidak ditemukan!');
            }

            return response.json();

        })

        .then(result => {

            const mhs = result.data;

            document.getElementById('mahasiswa_id').value = mhs.id;
            document.getElementById('nim').value = mhs.nim;
            document.getElementById('nama').value = mhs.nama;
            document.getElementById('jurusan').value = mhs.jurusan;
            document.getElementById('email').value = mhs.email;

            document.getElementById('formTitle').innerText =
                'Edit Data Mahasiswa';

            document.getElementById('btnSimpan').innerText =
                'Update Data';

            document.getElementById('btnBatal').hidden = false;

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        })

        .catch(error => {

            Swal.fire('Error', error.message, 'error');

        });

    }


    // =====================================
    // DELETE DATA
    // =====================================

    function hapusData(id) {

        Swal.fire({

            title: 'Apakah Anda yakin?',
            text: 'Data mahasiswa akan dihapus!',
            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'

        }).then(result => {

            if (result.isConfirmed) {

                fetch(`${API_URL}/${id}`, {

                    method: 'DELETE',

                    headers: {
                        'Accept': 'application/json'
                    }

                })

                .then(async response => {

                    const data = await response.json();

                    if (!response.ok) {
                        throw data;
                    }

                    return data;

                })

                .then(data => {

                    Swal.fire('Berhasil!', data.message, 'success');

                    loadData();

                })

                .catch(error => {

                    Swal.fire(
                        'Gagal!',
                        error.message || 'Data gagal dihapus',
                        'error'
                    );

                });

            }

        });

    }


   
    // RESET FORM
    

    function resetForm() {

        document.getElementById('formMahasiswa').reset();

        document.getElementById('mahasiswa_id').value = '';

        document.getElementById('formTitle').innerText =
            'Tambah Data Mahasiswa';

        document.getElementById('btnSimpan').innerText =
            'Simpan Data';

        document.getElementById('btnBatal').hidden = true;

    }


    
    // LOAD DATA SAAT HALAMAN DIBUKA
    

    document.addEventListener('DOMContentLoaded', function() {

        loadData();

    });

</script>

@endpush
