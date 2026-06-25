@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
		<div class="page-header">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="title">
						<h4>Form Input Data Jurusan</h4>
					</div>
					<nav aria-label="breadcrumb" role="navigation">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
							<li class="breadcrumb-item active" aria-current="page">Form Input Data Jurusan</li>
						</ol>
					</nav>
				</div>
				<div class="col-md-6 col-sm-12 text-right">
					<div class="dropdown">
						<a class="btn btn-primary dropdown-toggle" href="{{ url('/admin/jurusan') }}">
                        	Kembali Ke Data Jurusan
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
							<h4 class="text-blue h4">Form Input Data Jurusan</h4>
							<p class="mb-30">Input Data Pada Form Berikut</p>
						</div>
					</div>
					<form action="{{ route('jurusan.store') }}" method="POST">
						@csrf
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Nama Jurusan</label>
							<div class="col-sm-12 col-md-10">
								<input  name="nama_jurusan" class="form-control"  value="{{ old('nama_jurusan') }}" placeholder="Masukkan Nama jurusan " type="Text">
							</div>
						</div>
						
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label"></label>
							<div class="col-sm-12 col-md-10">
								<button type="submit" class="btn btn-primary">
								Simpan Data
							</button>
							</div>
						</div>
					</form>
					<div class="collapse collapse-box" id="basic-form1" >
						<div class="code-box">
							<div class="clearfix">
								<a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
								<a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
							</div>
							<pre><code class="xml copy-pre" id="copy-pre">
							</code></pre>
						</div>
					</div>
			</div>
			<!-- Default Basic Forms End -->
</div>
@endsection