<?php
session_start();
require 'Mahasiswa.php';
require 'DataMahasiswa.php';

$repo = new DataMahasiswa($_SESSION['mahasiswa'] ?? []);
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
            throw new InvalidArgumentException('Token tidak valid.');
        }

        $id = (int) ($_POST['id'] ?? 0);

        if (($_POST['aksi'] ?? '') === 'hapus') {
            $repo->hapus($id);
        } else {
            $m = buatMahasiswa($_POST);
            if ($id > 0) {
                $repo->ubah($id, $m);
            } else {
                $repo->tambah($m);
            }
        }

        $_SESSION['mahasiswa'] = $repo->semua();
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $ex) {
        $error = $ex->getMessage();
    }
}

$edit = $repo->cari((int) ($_GET['edit'] ?? 0)) ?? [];
$opsiJenis = [
    'reguler'  => 'Reguler',
    'beasiswa' => 'Beasiswa',
    'prestasi' => 'Prestasi',
];
$selectedJenis = isset($edit['jenis'], $opsiJenis[$edit['jenis']]) ? $edit['jenis'] : 'reguler';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
</head>
<body>
    <div class="beams-bg" aria-hidden="true">
        <svg viewBox="0 0 696 316" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="beamGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#18CCFC" stop-opacity="0" />
                    <stop offset="30%" stop-color="#18CCFC" />
                    <stop offset="65%" stop-color="#000000ff" />
                    <stop offset="100%" stop-color="#18CCFC" stop-opacity="0" />
                </linearGradient>
            </defs>
            <?php for ($i = 0; $i < 16; $i++): $offset = $i * 22; ?>
                <path
                    class="beam-line"
                    d="M<?= -380 + $offset ?> <?= -189 - $offset ?>C<?= -380 + $offset ?> <?= -189 - $offset ?> <?= -312 + $offset ?> <?= 216 - $offset ?> <?= 152 + $offset ?> <?= 343 - $offset ?>C<?= 616 + $offset ?> <?= 470 - $offset ?> <?= 684 + $offset ?> <?= 875 - $offset ?> <?= 684 + $offset ?> <?= 875 - $offset ?>"
                    stroke="url(#beamGrad)"
                    stroke-opacity="0.45"
                    stroke-width="0.7"
                />
            <?php endfor; ?>
        </svg>
    </div>

    <main class="container">
        <span class="border-beam-ring" aria-hidden="true"></span>
        <h1>Data Mahasiswa</h1>

        <?php if ($error !== ''): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <form class="crud-form" method="post">
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">

            <input name="nim" placeholder="NIM" required maxlength="20" value="<?= e($edit['nim'] ?? '') ?>">
            <input name="nama" placeholder="Nama" required maxlength="100" value="<?= e($edit['nama'] ?? '') ?>">
            <input name="prodi" placeholder="Prodi" required maxlength="100" value="<?= e($edit['prodi'] ?? '') ?>">

            <div class="custom-select" data-select>
                <input type="hidden" name="jenis" value="<?= e($selectedJenis) ?>">
                <button type="button" class="select-trigger" aria-haspopup="listbox" aria-expanded="false">
                    <span class="select-value"><?= e($opsiJenis[$selectedJenis]) ?></span>
                    <svg class="select-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
                <div class="select-content" role="listbox">
                    <?php foreach ($opsiJenis as $val => $label): ?>
                        <?php $isSelected = $selectedJenis === $val; ?>
                        <div class="select-item<?= $isSelected ? ' is-selected' : '' ?>" role="option" data-value="<?= e($val) ?>" aria-selected="<?= $isSelected ? 'true' : 'false' ?>">
                            <span class="select-check" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                            </span>
                            <span><?= e($label) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit">Simpan</button>
            <a class="btn-link" href="index.php">Batal</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Jenis</th>
                    <th>UKT</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($repo->semua() as $row): ?>
                    <?php
                    $m = buatMahasiswa($row);
                    [$nimTampil, $namaTampil, $prodiTampil] = array_pad(explode(' - ', $m->tampil('lengkap'), 3), 3, '');
                    ?>
                    <tr>
                        <td><?= e($nimTampil) ?></td>
                        <td><?= e($namaTampil) ?></td>
                        <td><?= e($prodiTampil) ?></td>
                        <td><?= e($m->jenis()) ?></td>
                        <td><?= e(tampilUKT($m)) ?></td>
                        <td>
                            <a href="?edit=<?= (int) $row['id'] ?>">Ubah</a>
                            <form class="inline" method="post" onsubmit="return confirm('Hapus data?')">
                                <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="btn-hapus" type="submit" name="aksi" value="hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
    <script>
        document.querySelectorAll('[data-select]').forEach((root) => {
            const hidden = root.querySelector('input[type="hidden"]');
            const trigger = root.querySelector('.select-trigger');
            const valueEl = root.querySelector('.select-value');
            const items = root.querySelectorAll('.select-item');

            const close = () => {
                root.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            };

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const open = root.classList.toggle('is-open');
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            items.forEach((item) => {
                item.addEventListener('click', () => {
                    hidden.value = item.dataset.value;
                    valueEl.textContent = item.textContent.trim();
                    items.forEach((el) => {
                        el.classList.remove('is-selected');
                        el.setAttribute('aria-selected', 'false');
                    });
                    item.classList.add('is-selected');
                    item.setAttribute('aria-selected', 'true');
                    close();
                });
            });

            document.addEventListener('click', (e) => {
                if (!root.contains(e.target)) close();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') close();
            });
        });
    </script>
</body>
</html>
