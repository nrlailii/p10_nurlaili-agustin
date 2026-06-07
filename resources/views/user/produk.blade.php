<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Herbal</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>

@include('components.navbar')

<div class="container py-5">

    <h1 class="text-center text-success mb-5">
        Produk Herbal Kami
    </h1>

    <div class="row">

        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://picsum.photos/400/250?1" class="card-img-top">
                <div class="card-body">
                    <h5>Madu Herbal</h5>
                    <p>Meningkatkan daya tahan tubuh.</p>
                    <button class="btn btn-success">Beli</button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://picsum.photos/400/250?2" class="card-img-top">
                <div class="card-body">
                    <h5>Jahe Instan</h5>
                    <p>Minuman herbal sehat.</p>
                    <button class="btn btn-success">Beli</button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://picsum.photos/400/250?3" class="card-img-top">
                <div class="card-body">
                    <h5>Teh Rosella</h5>
                    <p>Kaya antioksidan alami.</p>
                    <button class="btn btn-success">Beli</button>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>