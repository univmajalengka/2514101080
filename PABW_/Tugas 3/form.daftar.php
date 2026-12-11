<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Formulir Pendaftaran Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>Formulir Pendaftaran Siswa Baru</h2>
        <p>Silakan isi data dengan benar.</p>
    </header>

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'sukses'): ?>
            <p style="color: green;">
                Pendaftaran berhasil disimpan!
            </p>
        <?php elseif ($_GET['status'] === 'gagal'): ?>
            <p style="color: red;">
                Pendaftaran gagal. Silakan coba kembali.
            </p>
        <?php endif; ?>
    <?php endif; ?>

    <form action="proses-pendaftaran-2.php"
          method="POST">

        <fieldset>
            <legend>Data Calon Siswa</legend>

            <p>
                <label for="nama">Nama Lengkap:</label><br>
                <input type="text"
                       id="nama"
                       name="nama"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100"
                       required>
            </p>

            <p>
                <label for="alamat">Alamat:</label><br>
                <textarea id="alamat"
                          name="alamat"
                          required></textarea>
            </p>

            <p>
                <label>Jenis Kelamin:</label><br>

                <input type="radio"
                       id="laki-laki"
                       name="jenis_kelamin"
                       value="laki-laki"
                       required>

                <label for="laki-laki">Laki-laki</label>

                <input type="radio"
                       id="perempuan"
                       name="jenis_kelamin"
                       value="perempuan">

                <label for="perempuan">Perempuan</label>
            </p>

            <p>
                <label for="agama">Agama:</label><br>

                <select id="agama"
                        name="agama"
                        required>

                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>

                </select>
            </p>

            <p>
                <label for="sekolah_asal">
                    Sekolah Asal:
                </label><br>

                <input type="text"
                       id="sekolah_asal"
                       name="sekolah_asal"
                       placeholder="Nama sekolah"
                       maxlength="100"
                       required>
            </p>

            <p>
                <button type="submit" name="daftar">
                    Daftar
                </button>
            </p>

        </fieldset>
    </form>

</body>
</html>