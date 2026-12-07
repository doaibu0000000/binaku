<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Shell: sidebar + topbar + scrim + main terbuka.
 * Butuh variabel: $menu, $user, $judul, $subjudul (diteruskan oleh sidebar_*.php)
 */
if ( ! isset($user) || ! $user) $user = current_user();
$aktif_str = ($this->uri->segment(1, '') . '/' . $this->uri->segment(2, ''));
?>
<aside class="side" id="side">
  <div class="brand">
    <div class="logo"><img src="<?= asset_v('assets/img/logo.png') ?>" alt="Logo <?= html_escape(nama_sekolah()) ?>"></div>
    <div><?= html_escape(nama_sekolah()) ?><small><?php
      if ($user['role'] === 'admin') echo 'Panel Admin';
      elseif ($user['role'] === 'orangtua') echo 'Portal Orang Tua';
      else {
        $g_shell = guru_profil_current();
        $is_pend = $g_shell ? (empty($g_shell->kelas_id) && ! empty($g_shell->kelas_pendamping_id)) : (($user['guru_peran'] ?? NULL) === 'pendamping');
        echo $is_pend ? 'Panel Guru' : 'Panel Wali Kelas';
      }
    ?></small></div>
  </div>

  <div class="side-label">Menu</div>
  <nav id="nav">
    <?php foreach ($menu as $m):
      // menu beranda dicocokkan persis agar tidak hijau di semua halaman peran yang sama
      $aktif = ($m['match'] === 'guru' || $m['match'] === 'orangtua' || $m['match'] === 'admin')
        ? ($aktif_str === $m['match'] || $aktif_str === $m['match'] . '/')
        : (strpos($aktif_str, $m['match']) === 0);
    ?>
      <a href="<?= site_url($m['url']) ?>" class="<?= $aktif ? 'on' : '' ?><?= isset($m['kelas']) && $m['kelas'] ? ' ' . $m['kelas'] : '' ?>">
        <?= ic($m['icon']) ?><?= html_escape($m['label']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="user-card">
    <?= user_avatar($user['nama'], $user['foto'] ?? NULL, 'av-0') ?>
    <div class="uc-t"><b class="who-nm" title="<?= html_escape($user['nama']) ?>"><?= html_escape($user['nama']) ?></b>
      <small><?= role_label($user['role']) ?></small></div>
    <a class="ibtn sm ibtn-danger" href="<?= site_url('auth/logout') ?>" title="Keluar dari akun" aria-label="Keluar dari akun" data-confirm="Keluar dari akun?" data-confirm-text="Sesi Anda akan diakhiri dan kembali ke halaman masuk." data-confirm-ya="Ya, keluar">
      <?= ic('logout') ?>
    </a>
  </div>
</aside>

<div class="scrim" id="scrim"></div>

<?php
$is_hero = in_array($aktif_str, array(
  'admin/', 'admin/index',
  'guru/', 'guru/index',
  'orangtua/', 'orangtua/index',
), TRUE);
$ortu_anak_shell = ($user['role'] === 'orangtua') ? ortu_anak_list_current() : array();
$ortu_aktif_shell = ($user['role'] === 'orangtua') ? ortu_anak_aktif_current() : NULL;
?>
<main class="main<?= $is_hero ? ' has-hero' : '' ?><?= $user['role'] === 'admin' ? ' role-admin' : '' ?>">
  <header class="top">
    <button class="ibtn menu" id="menu" aria-label="Buka menu"><?= ic('menu') ?></button>
    <?php if ($is_hero): ?>
    <div class="hero-logo" aria-hidden="true"><img src="<?= asset_v('assets/img/logo.png') ?>" alt=""></div>
    <?php endif; ?>
    <div class="tt">
      <h1><?= html_escape($judul ?? '') ?></h1>
      <?php if ( ! empty($subjudul)): ?><p><?= html_escape($subjudul) ?></p><?php endif; ?>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
    <form class="gsearch" method="get" action="<?= site_url('admin/anak') ?>" role="search">
      <?= ic('search') ?>
      <input name="q" placeholder="Cari nama atau NIK anak..." aria-label="Cari nama atau NIK anak">
    </form>
    <?php elseif ($user['role'] === 'guru'): ?>
    <form class="gsearch" method="get" action="<?= site_url('guru/anak') ?>" role="search">
      <?= ic('search') ?>
      <input name="q" placeholder="Cari murid di kelas..." aria-label="Cari murid di kelas">
    </form>
    <?php elseif ($user['role'] === 'orangtua' && count($ortu_anak_shell) > 1 && $ortu_aktif_shell): ?>
    <div class="dd kid-switch">
      <button class="kid-switch-btn" data-dd type="button" aria-label="Pilih anak aktif">
        <span class="av av-<?= ($ortu_aktif_shell->id % 6) ?>" style="width:26px;height:26px;font-size:11px"><?= html_escape(initials($ortu_aktif_shell->nama)) ?></span>
        <span class="kid-switch-meta">
          <b><?= html_escape($ortu_aktif_shell->nama) ?></b>
          <small><?= html_escape($ortu_aktif_shell->kelas_nama) ?></small>
        </span>
        <?= ic('chev_d') ?>
      </button>
      <div class="dd-panel" style="width:260px">
        <div class="dd-head"><div><b>Pilih Anak</b><small style="color:var(--muted);font-weight:600">Tampilkan data anak terpilih</small></div></div>
        <?php foreach ($ortu_anak_shell as $ak): ?>
        <a class="dd-item<?= ((int) $ak->id === (int) $ortu_aktif_shell->id) ? ' on' : '' ?>" href="<?= site_url('orangtua/pilih_anak/' . $ak->id) ?>">
          <span class="av av-<?= ($ak->id % 6) ?>" style="width:28px;height:28px;font-size:11px"><?= html_escape(initials($ak->nama)) ?></span>
          <span style="min-width:0;flex:1">
            <b style="display:block;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= html_escape($ak->nama) ?></b>
            <small style="color:var(--muted);font-weight:600"><?= html_escape($ak->kelas_nama) ?></small>
          </span>
          <?php if ((int) $ak->id === (int) $ortu_aktif_shell->id): ?><span style="color:var(--brand)"><?= ic('check') ?></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="acts<?= $is_hero ? '' : ' acts-sub' ?>">
      <button class="ibtn" id="themeBtn" aria-label="Ganti tema" title="Ubah mode tampilan" type="button"></button>
      <div class="dd">
        <button class="avbtn" data-dd aria-label="Menu akun" type="button">
          <?= user_avatar($user['nama'], $user['foto'] ?? NULL, 'av-0') ?>
          <span class="avbtn-meta">
            <b><?= html_escape(role_label($user['role'])) ?></b>
            <?= ic('chev_d') ?>
          </span>
        </button>
        <div class="dd-panel dd-user" style="width:250px">
          <div class="dd-head"><div><b><?= html_escape($user['nama']) ?></b>
            <small style="color:var(--muted);font-weight:600"><?= html_escape($user['email']) ?></small></div></div>
      <?php if ($user['role'] === 'guru'): ?>
      <a class="dd-item<?= $aktif_str === 'guru/profil' ? ' on' : '' ?>" href="<?= site_url('guru/profil') ?>"><?= ic('user') ?> Profil &amp; Tampilan</a>
      <?php elseif ($user['role'] === 'admin'): ?>
      <a class="dd-item<?= $aktif_str === 'admin/profil' ? ' on' : '' ?>" href="<?= site_url('admin/profil') ?>"><?= ic('user') ?> Profil</a>
      <a class="dd-item<?= $aktif_str === 'admin/pengaturan' ? ' on' : '' ?>" href="<?= site_url('admin/pengaturan') ?>"><?= ic('gear') ?> Pengaturan Sekolah</a>
      <?php else: ?>
      <a class="dd-item<?= $aktif_str === 'orangtua/profil' ? ' on' : '' ?>" href="<?= site_url('orangtua/profil') ?>"><?= ic('user') ?> Profil &amp; Tampilan</a>
      <?php endif; ?>
          <a class="dd-item danger" href="<?= site_url('auth/logout') ?>" data-confirm="Keluar dari akun?" data-confirm-text="Sesi Anda akan diakhiri dan kembali ke halaman masuk." data-confirm-ya="Ya, keluar"><?= ic('logout') ?> Keluar</a>
        </div>
      </div>
    </div>
  </header>

  <div class="pages">
    <?= flash_render(TRUE) ?>
    <?php
    $flashPopup = NULL;
    $flashMap = array(
      'flash_ok'   => array('success', 'Sukses!', 2000),
      'flash_err'  => array('error', 'Gagal!', 2500),
      'flash_info' => array('info', 'Informasi', 2200),
    );
    foreach ($flashMap as $fk => $fcfg)
    {
      if ($fmsg = $this->session->flashdata($fk))
      {
        $flashPopup = array(
          'icon'  => $fcfg[0],
          'title' => $fcfg[1],
          'text'  => preg_replace('/\s+/', ' ', trim((string) $fmsg)),
          'timer' => $fcfg[2],
        );
        break;
      }
    }
    ?>
    <?php if ($flashPopup): ?>
    <script>
    window.addEventListener('DOMContentLoaded', function () {
      var fp = <?= json_encode($flashPopup, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
      Swal.fire({
        icon: fp.icon,
        title: fp.title,
        text: fp.text,
        showConfirmButton: false,
        timer: fp.timer
      });
    });
    </script>
    <?php endif; ?>
    <?php if ( ! empty($flash_extra)) echo $flash_extra; ?>
