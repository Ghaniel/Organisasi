@extends('templates.sidebar')

@section('content')
    <div class="w-75 d-block mx-auto my-5">
        <form action="{{ route('admin.tickets.store') }}" method="POST" enctype="multipart/form-data" class="justify-content-center">
            @csrf
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title" class="form-label">Judul Event</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="poster" class="form-label">Poster Event</label>
                    <input type="file" name="poster" id="poster"
                        class="form-control @error('poster') is-invalid @enderror">
                    @error('poster')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="category" class="form-label">Kategori Tiket Event</label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror"
                        aria-label="Default select example">
                        <option selected disabled>Pilih kategori</option>
                        <option value="reguler" {{ old('category') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="vip" {{ old('category') == 'VIP' ? 'selected' : '' }}>VIP</option>
                        <option value="vvip" {{ old('category') == 'VVIP' ? 'selected' : '' }}>VVIP</option>
                    </select>
                    @error('category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="price" class="form-label">Harga :</label>
                    <input type="number" name="price" id="price"
                        class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="justify-content-center d-flex"><button type="submit" class="btn btn-primary">Tambahkan</button></div>
        </form>
    </div>
@endsection
