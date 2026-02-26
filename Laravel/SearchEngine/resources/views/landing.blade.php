<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>SearchBook</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('js/custom.js') }}"></script>

    <style>
        /* Tambahan CSS agar gradiennya terlihat penuh */
        .navbar-brand {
            color: #004085 !important;
            font-weight: bold;
        }

        .input-group-append .btn {
            background-color: #6c757d;
            border: none;
        }

        .card-img-top {
            height: 200px;
            object-fit: contain;
            padding: 10px;
        }
    </style>

    <script>
        $(document).ready(function() {
            $("#search").click(function() {
                var cari = $("#cari").val();
                var rank = $("#rank").val();

                // Tampilkan pesan loading jika perlu
                $('#content').html('<div class="col-12 text-center"><p>Searching...</p></div>');

                $.ajax({
                    url: '/search?q=' + encodeURIComponent(cari) + '&rank=' + encodeURIComponent(rank),
                    dataType: "json",
                    success: function(data) {
                        // Kosongkan container sebelum mengisi hasil baru
                        $('#content').empty();

                        // Jika server mengembalikan error (tetap dalam 200), tampilkan pesan
                        if (data && data.error) {
                            // Jika server mengirimkan raw_b64, decode dan tampilkan
                            if (data.raw_b64) {
                                try {
                                    var decoded = atob(data.raw_b64);
                                    alert(decoded);
                                } catch (e) {
                                    alert(data.message || 'Terjadi kesalahan pada server. Cek log.');
                                }
                            } else {
                                alert(data.message || 'Terjadi kesalahan pada server. Cek log.');
                            }
                            return;
                        }

                        // Melakukan iterasi pada data JSON yang diterima dari SearchController
                        if (Array.isArray(data) && data.length > 0) {
                            $.each(data, function(key, value) {
                                $('#content').append(`
                                    <div class="col-md-4 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <img src="${value.image ? value.image : 'https://via.placeholder.com/200x200?text=No+Image'}" class="card-img-top" alt="${value.title}" onerror="this.onerror=null;this.src='https://via.placeholder.com/200x200?text=No+Image';">
                                            <div class="card-body">
                                                <h5 class="card-title" style="font-size: 0.9rem;">${value.title}</h5>
                                                <p class="text-primary font-weight-bold mb-1">Score: ${value.score}</p>
                                                <p class="text-muted small">${value.price}</p>
                                                <a href="${value.url}" target="_blank" class="btn btn-sm btn-outline-primary btn-block">View Detail</a>
                                            </div>
                                        </div>
                                    </div>
                                `);
                            });
                        } else {
                            $('#content').html('<div class="col-12 text-center"><p>No books found.</p></div>');
                        }
                    },
                    error: function(jqXHR) {
                        // Coba ambil pesan error dari response JSON jika ada
                        var msg = 'Terjadi kesalahan. Silakan coba lagi.';
                        try {
                            var resp = jqXHR.responseJSON;
                            if (resp && resp.raw_b64) {
                                var decoded = atob(resp.raw_b64);
                                msg = decoded;
                            } else if (resp && resp.message) {
                                msg = resp.message;
                            }
                        } catch (e) {}
                        alert(msg);
                    }
                });
            });
        });
    </script>
</head>

<body>

    <header>
        <nav style="background-image: linear-gradient( 111.4deg, rgba(122,192,233,1) 18.8%, rgba(4,161,255,1) 100.2% );"
            class="navbar navbar-expand-lg navbar-light shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="#">Book Searching</a>
            </div>
        </nav>
    </header>

    <main role="main" style="height:200px; background-image: linear-gradient( 111.4deg, rgba(122,192,233,1) 18.8%, rgba(4,161,255,1) 100.2% );">
        <div class="container pt-5">
            <form action="#" method="GET" onsubmit="return false">
                <div class="input-group shadow-sm">
                    <input type="text" class="form-control" placeholder="Search the Book" name="q" id="cari">

                    <div class="input-group-append">
                        <select class="form-control" name="rank" id="rank" style="border-radius: 0;">
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                        </select>
                    </div>

                    <div class="input-group-append">
                        <input class="btn btn-secondary" id="search" type="submit" value="Search">
                    </div>
                </div>
            </form>
        </div>
    </main>

    <div class="container">
        <div class="row m-4" id="content">
        </div>
    </div>

</body>

</html>