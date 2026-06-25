@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
		<div class="page-header">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="title">
						<h4>Form Input Data Mahasiswa</h4>
					</div>
					<nav aria-label="breadcrumb" role="navigation">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
							<li class="breadcrumb-item active" aria-current="page">Form Input Data Mahasiswa</li>
						</ol>
					</nav>
				</div>
				<div class="col-md-6 col-sm-12 text-right">
					<div class="dropdown">
						<a class="btn btn-primary dropdown-toggle" href="{{ url('/admin/mahasiswa') }}">
                        	Kembali Ke Data Mahasiswa
						</a>
						<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="#">Export List</a>
									<a class="dropdown-item" href="#">Policies</a>
									<a class="dropdown-item" href="#">View Assets</a>
						</div>
					</div>
				</div>
			</div>
		</div>
			<!-- Default Basic Forms Start -->
			<div class="pd-20 card-box mb-30">

			{{-- Notifikasi sukses --}}
			@if (session('succes'))
				<div class="alert alert-success">
					{{ session('success') }}

				</div>
			@endif

			 <!-- ERROR VALIDASI -->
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
							<h4 class="text-blue h4">Form Input Data Mahasiswa</h4>
							<p class="mb-30">Input Data Pada Form Berikut</p>
						</div>
					</div>
					<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
						@csrf
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">NIM</label>
							<div class="col-sm-12 col-md-10">
								<input type="text" name="nim" class="form-control" value="{{ old('nim') }}"  placeholder="Masukkan NIM">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Nama Lengkap</label>
							<div class="col-sm-12 col-md-10">
								<input  name="nama_lengkap" class="form-control"  value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap " type="Text">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Jenis Kelamin</label>
							<div class="col-sm-12 col-md-10">
								<select name="jenis_kelamin" class="custom-select col-12">
									<option selected="">Pilih Jenis Kelamin</option>
									<option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
									<option value="Perempuan"{{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Tempat Lahir</label>
							<div class="col-sm-12 col-md-10">
								<input  name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" placeholder="Masukkan Tempat Lahir" type="Text">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Tanggal Lahir</label>
							<div class="col-sm-12 col-md-10">
								<input name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir') }}" type="date">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Alamat Lengkap</label>
							<div class="col-sm-12 col-md-10">
								<input name="alamat" class="form-control" value="{{ old('alamat') }}" placeholder="Masukkan Alamat" type="Text">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Nomor HP</label>
							<div class="col-sm-12 col-md-10">
								<input name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="Masukkan Nomor HP" type="Text">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Email</label>
							<div class="col-sm-12 col-md-10">
								<input name="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan Email" type="email">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Jurusan</label>
							<div class="col-sm-12 col-md-10">
								<select id="jurusan" name="jurusan_id" class="form-control"> 
									<option value="">-- Pilih Jurusan --</option> 
								
									@foreach ($jurusan as $item) 
										<option value="{{ $item->id }}"> 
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
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Foto Mahasiswa</label>
							<div class="col-sm-12 col-md-10">
								<input  type="file" name="foto" class="form-control" value="{{ old('foto') }}">
							</div>
						</div>

						<button type="submit" class="btn btn-primary">
							Simpan Data
						</button>
					</form>
					<div class="collapse collapse-box" id="basic-form1" >
						<div class="code-box">
							<div class="clearfix">
								<a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
								<a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
							</div>
							<pre><code class="xml copy-pre" id="copy-pre">
								<form>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Text</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" type="text" placeholder="Johnny Brown">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Search</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" placeholder="Search Here" type="search">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Email</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="bootstrap@example.com" type="email">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">URL</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="https://getbootstrap.com" type="url">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Telephone</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="1-(111)-111-1111" type="tel">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Password</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="password" type="password">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Number</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="100" type="number">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-datetime-local-input" class="col-sm-12 col-md-2 col-form-label">Date and time</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control datetimepicker" placeholder="Choose Date anf time" type="text">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Date</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control date-picker" placeholder="Select Date" type="text">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Month</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control month-picker" placeholder="Select Month" type="text">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Time</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control time-picker" placeholder="Select time" type="text">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Select</label>
										<div class="col-sm-12 col-md-10">
											<select class="custom-select col-12">
												<option selected="">Choose...</option>
												<option value="1">One</option>
												<option value="2">Two</option>
												<option value="3">Three</option>
											</select>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Color</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="#563d7c" type="color">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">Input Range</label>
										<div class="col-sm-12 col-md-10">
											<input class="form-control" value="50" type="range">
										</div>
									</div>
								</form>
							</code></pre>
						</div>
					</div>
			</div>
			<!-- Default Basic Forms End -->
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> 
 
<script> 
$(document).ready(function () { 
 
    $('#jurusan').on('change', function () { 
 
        let jurusanId = $(this).val(); 
 
        // Reset dropdown prodi 
        $('#prodi').html('<option value="">Loading...</option>'); 
 
        // Jika jurusan belum dipilih 
        if (jurusanId == '') { 
            $('#prodi').html('<option value="">-- Pilih Prodi --</option>'); 
            return; 
        } 
 
        $.ajax({ 
            url: '/get-prodi/' + jurusanId, 
            type: 'GET', 
            dataType: 'json', 
            success: function (data) { 
 
                let option = '<option value="">-- Pilih Prodi --</option>'; 
 
                $.each(data, function (index, item) { 
                    option += ` 
                        <option value="${item.id}"> 
                            ${item.nama_prodi} 
                        </option> 
                    `; 
                }); 
 
                $('#prodi').html(option); 
            }, 
            error: function () { 
                alert('Gagal mengambil data prodi.'); 
                $('#prodi').html('<option value="">-- Pilih Prodi --</option>'); 
            } 
        }); 
 
    }); 
 
}); 
</script> 
@endsection