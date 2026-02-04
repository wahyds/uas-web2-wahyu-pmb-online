<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Data Mahasiswa</h5>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
        <button onclick="tambahData()" class="btn btn-success btn-sm">+ Tambah Mahasiswa</button>
    </div>
</div>

<div class="card-body">

<table id="tabelMahasiswa" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>Prodi</th>
            <th>Dosen</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
</table>

</div>
</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalMahasiswa">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">Form Mahasiswa</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form id="formMahasiswa" enctype="multipart/form-data">
@csrf
<input type="hidden" id="id">

<div class="modal-body">

    <div class="mb-2">
        <label>NIM</label>
        <input type="text" id="nim" name="nim" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Nama</label>
        <input type="text" id="nama" name="nama" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Angkatan</label>
        <input type="number" id="angkatan" name="angkatan" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Prodi</label>
        <select id="prodi_id" name="prodi_id" class="form-control" required>
            <option value="">-- Pilih Prodi --</option>
            @foreach($prodis as $p)
                <option value="{{$p->id}}">{{$p->nama_prodi}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <label>Dosen</label>
        <select id="dosen_id" name="dosen_id" class="form-control" required>
            <option value="">-- Pilih Dosen --</option>
            @foreach($dosens as $d)
                <option value="{{$d->id}}">{{$d->nama_dosen}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-2">
        <label>Foto</label>
        <input type="file" id="foto" name="foto" class="form-control">
        <img id="preview" width="100" class="mt-2" style="display:none;">
    </div>

</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

</form>
</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let modal = new bootstrap.Modal(document.getElementById('modalMahasiswa'));

let table = $('#tabelMahasiswa').DataTable({
    processing: true,
    serverSide: true,
    ajax: '/mahasiswa',
    columns: [
        {data:'nim'},
        {data:'nama'},
        {data:'angkatan'},
        {data:'prodi', orderable:false, searchable:false},
        {data:'dosen', orderable:false, searchable:false},
        {data:'foto', orderable:false, searchable:false},
        {data:'aksi', orderable:false, searchable:false}
    ]
});

// TAMBAH DATA
function tambahData(){
    $('#formMahasiswa')[0].reset();
    $('#id').val('');
    $('#preview').hide();
    modal.show();
}

// EDIT DATA
function editData(id){
    $.get('/mahasiswa/'+id, function(data){
        $('#id').val(data.id);
        $('#nim').val(data.nim);
        $('#nama').val(data.nama);
        $('#angkatan').val(data.angkatan);
        $('#prodi_id').val(data.prodi_id);
        $('#dosen_id').val(data.dosen_id);

        if(data.foto){
            $('#preview').attr('src','/storage/'+data.foto).show();
        } else {
            $('#preview').hide();
        }

        modal.show();
    });
}

// PREVIEW FOTO
$('#foto').change(function(){
    let file = this.files[0];
    if(file){
        let reader = new FileReader();
        reader.onload = function(e){
            $('#preview').attr('src', e.target.result).show();
        }
        reader.readAsDataURL(file);
    }
});

// SUBMIT FORM
$('#formMahasiswa').submit(function(e){
    e.preventDefault();
    let id = $('#id').val();
    let url = id ? '/mahasiswa/'+id : '/mahasiswa';

    let formData = new FormData(this);
    if(id) formData.append('_method','PUT');

    let $btn = $(this).find('button[type=submit]');
    $btn.prop('disabled', true).text('Menyimpan...');

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(){
            Swal.fire('Berhasil','Data tersimpan','success');
            modal.hide();
            table.ajax.reload(null,false);
        },
        error: function(xhr){
            Swal.fire('Error','Terjadi kesalahan','error');
        },
        complete: function(){
            $btn.prop('disabled', false).text('Simpan');
        }
    });
});

// HAPUS DATA
function hapusData(id){
    Swal.fire({
        title: 'Yakin hapus?',
        icon: 'warning',
        showCancelButton: true
    }).then((result)=>{
        if(result.isConfirmed){
            $.ajax({
                url: '/mahasiswa/'+id,
                type: 'DELETE',
                data:{_token:'{{ csrf_token() }}'},
                success:function(){
                    Swal.fire('Terhapus','Data berhasil dihapus','success');
                    table.ajax.reload(null,false);
                }
            });
        }
    });
}
</script>

</body>
</html>
