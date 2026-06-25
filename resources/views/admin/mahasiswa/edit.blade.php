@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>EDIT DATA MAHASISWA</h4>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Form Edit Data Mahasiswa</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="pd-20 card-box mb-30">

        <!-- ✅ NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ ERROR VALIDASI -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Form Edit Mahasiswa</h4>
                <p class="mb-30">Silahkan diisi</p>
            </div>
        </div>

        <!-- ⚠️ PERBAIKAN FORM -->
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data" >
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-md-2">NIM</label>
                <div class="col-md-10">
                    <input name="nim"
                     type="text"
                     class="form-control"
                     value="{{ old('nim', $mahasiswa->nim) }}" 
                     maxlength='10'>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Nama Lengkap</label>
                <div class="col-md-10">
                    <input name="nama_lengkap" class="form-control" 
                    value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Jenis Kelamin</label>
                <div class="col-md-10">
                    <select name="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin)=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Tempat Lahir</label>
                <div class="col-md-10">
                    <input name="tempat_lahir" class="form-control" 
                    value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Tanggal Lahir</label>
                <div class="col-md-10">
                    <input name="tgl_lahir" class="form-control"
                     value="{{ old('tgl_lahir', $mahasiswa->tgl_lahir ? \Carbon\Carbon::parse($mahasiswa->tgl_lahir)->format('Y-m-d') : '') }}" type="date">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Alamat</label>
                <div class="col-md-10">
                    <input name="alamat" class="form-control" 
                    value="{{ old('alamat', $mahasiswa->alamat) }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">No HP</label>
                <div class="col-md-10">
                    <input name="no_hp" class="form-control"
                     value="{{ old('no_hp', $mahasiswa->no_hp) }}" type="text">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-2">Email</label>
                <div class="col-md-10">
                    <input name="email" class="form-control"
                     value="{{ old('email', $mahasiswa->email) }}" type="email">
                </div>
            </div>

            <div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Jurusan</label>
							<div class="col-sm-12 col-md-10">
								 <select id="jurusan" name="jurusan_id" class="form-control"> 
                                    <option value="">-- Pilih Jurusan --</option> 
                        
                                    @foreach ($jurusan as $item) 
                                        <option value="{{ $item->id }}" 
                                            {{ old('jurusan_id', $mahasiswa->jurusan_id) == $item->id ? 'selected' : '' }}> 
                                            {{ $item->nama_jurusan }} 
                                        </option> 
                                    @endforeach 
                                </select>
							</div>
						</div>
						
			<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Prodi</label>
							<div class="col-sm-12 col-md-10">
								 <select id="prodi" name="prodi_id" class="form-control"> 
                                    <option value="">-- Pilih Prodi --</option> 
                        
                                    @foreach ($prodi as $item) 
                                        <option value="{{ $item->id }}" 
                                            {{ old('prodi_id', $mahasiswa->prodi_id) == $item->id ? 'selected' : '' }}> 
                                            {{ $item->nama_prodi }} 
                                        </option> 
                                    @endforeach 
                                </select> 
							</div>
						</div>

            <div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Foto Mahasiswa</label>
				<div class="col-sm-12 col-md-10">
				    {{-- Preview Foto Lama --}}
                    @if($mahasiswa->foto)
                        <div class="mb-3">
                                <img src="{{ asset('storage/' . $mahasiswa->foto) }}"
                                    alt="Foto Mahasiswa"
                                    width="120"
                                    height="120"
                                    style="object-fit: cover; border-radius: 10px; border:1px solid #ddd;">
                        </div>
                    @endif

                    {{-- Upload Foto Baru --}}
                    <input type="file"
                        name="foto"
                        class="form-control">
                    <small class="text-muted">
                        Upload foto baru jika ingin mengganti foto lama
                    </small>
				</div>
			</div>
			
            <div class="text-left mt-3">
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> 
 
<script> 
$(document).ready(function () { 
 
    $('#jurusan').change(function () { 
 
        let jurusanId = $(this).val(); 
 
        $('#prodi').html('<option value="">Loading...</option>'); 
 
        if (jurusanId == '') { 
            $('#prodi').html('<option value="">-- Pilih Prodi --</option>'); 
            return; 
        } 
 
        $.ajax({ 
            url: '/get-prodi/' + jurusanId, 
            type: 'GET', 
            success: function (data) { 
 
                let html = '<option value="">-- Pilih Prodi --</option>'; 
 
                $.each(data, function (i, item) { 
                    html += `<option value="${item.id}"> 
                                ${item.nama_prodi} 
                             </option>`; 
                }); 
 
                $('#prodi').html(html); 
            } 
        }); 
 
    }); 
 
}); 
</script> 
@endsection