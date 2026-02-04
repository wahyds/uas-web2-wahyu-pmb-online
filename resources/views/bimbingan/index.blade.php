<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bimbingan Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
body { background-color:#121212; color:#e0e0e0; }
.card, .modal-content { background-color:#1e1e1e; color:#e0e0e0; }
.table thead { background-color:#2c2c2c; color:#fff; }
.progress-bar { background-color:#0d6efd; }
.btn-close { filter: invert(1); }
</style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Bimbingan Online</h2>
        <button class="btn btn-success btn-sm" onclick="tambahBimbingan()">+ Buat Tiket</button>
    </div>

    <table id="tabelBimbingan" class="table table-striped table-hover table-bordered">
        <thead>
            <tr>
                <th>Mahasiswa (NIM)</th>
                <th>Dosen</th>
                <th>Status</th>
                <th>Progress</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalBimbingan">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Tiket Bimbingan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formBimbingan">
                @csrf
                <input type="hidden" id="bimbingan_id" name="bimbingan_id">

                <div class="modal-body">
                    <div class="mb-2">
                        <label>Mahasiswa</label>
                        <select id="mahasiswa_id" name="mahasiswa_id" class="form-select" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswas as $m)
                            <option value="{{ $m->id }}">{{ $m->nim }} - {{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Dosen</label>
                        <select id="dosen_id" name="dosen_id" class="form-select" required>
                            <option value="">-- Pilih Dosen --</option>
                            @foreach($dosens as $d)
                            <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="Pending">Pending</option>
                            <option value="On Progress">On Progress</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Progress (%)</label>
                        <input type="number" id="progress" name="progress" class="form-control" min="0" max="100" value="0">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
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
let modal = new bootstrap.Modal(document.getElementById('modalBimbingan'));

let table = $('#tabelBimbingan').DataTable({
    processing:true,
    serverSide:true,
    ajax:"{{ route('bimbingan.index') }}",
    columns:[
        {data:'mahasiswa', render:(d,row)=>d.nim + ' - ' + d.nama},
        {data:'dosen'},
        {data:'status'},
        {data:'progress', render:d=>`<div class="progress"><div class="progress-bar" role="progressbar" style="width:${d}%" aria-valuenow="${d}" aria-valuemin="0" aria-valuemax="100">${d}%</div></div>`},
        {data:'aksi', orderable:false, searchable:false}
    ]
});

function tambahBimbingan(){
    $('#formBimbingan')[0].reset();
    $('#bimbingan_id').val('');
    $('#progress').val(0);
    modal.show();
}

function editBimbingan(id){
    $.get('/bimbingan/'+id,function(data){
        $('#bimbingan_id').val(data.id);
        $('#mahasiswa_id').val(data.mahasiswa_id);
        $('#dosen_id').val(data.dosen_id);
        $('#status').val(data.status);
        $('#progress').val(data.progress);
        modal.show();
    });
}

$('#formBimbingan').submit(function(e){
    e.preventDefault();
    let id = $('#bimbingan_id').val();
    let url = id ? '/bimbingan/'+id : '/bimbingan';
    let data = $(this).serialize();
    if(id) data += '&_method=PUT';

    $.post(url, data, function(res){
        Swal.fire({icon:'success', title:'Berhasil', text:'Data tersimpan'}).then(()=> table.ajax.reload());
        modal.hide();
    }).fail(function(err){
        console.log(err.responseJSON);
        Swal.fire('Gagal','Periksa data input','error');
    });
});

function hapusBimbingan(id){
    Swal.fire({
        title:'Yakin hapus?',
        icon:'warning',
        showCancelButton:true
    }).then((result)=>{
        if(result.isConfirmed){
            $.ajax({
                url:'/bimbingan/'+id,
                type:'DELETE',
                data:{_token:'{{ csrf_token() }}'},
                success:function(){ 
                    Swal.fire('Terhapus','Data berhasil dihapus','success').then(()=> table.ajax.reload());
                }
            });
        }
    });
}
</script>

</body>
</html>
