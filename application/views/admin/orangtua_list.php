<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Manajemen akun Orang Tua / Wali. Data: $ortu_list (tiap item punya ->anak_list), $belum_taut, $q */
?>
<div class="set-grid">
  <div class="panel m-clean m-split">
    <div class="panel-h wrap d-only">
      <div>
        <h3>Daftar Akun</h3>
        <small class="hint"><?= count($ortu_list) ?> akun terdaftar</small>
      </div>
    </div>
    <div class="m-hdr-bar m-only">
      <span class="m-hdr-meta"><?= count($ortu_list) ?> akun terdaftar</span>
    </div>
    <div class="panel-b">
      <form method="get" action="<?= site_url('admin/orangtua') ?>" class="fbar d-only">
        <div class="input sm fbar-grow">
          <?= ic('search') ?>
          <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama, email, atau HP...">
        </div>
        <div class="fbar-act">
          <button class="btn btn-sm btn-soft" type="submit">Cari</button>
          <?php if ($q): ?><a class="btn btn-sm btn-ghost" href="<?= site_url('admin/orangtua') ?>">Reset</a><?php endif; ?>
        </div>
      </form>
      <form method="get" action="<?= site_url('admin/orangtua') ?>" class="m-filter-row m-only">
        <div class="m-search-row">
          <div class="input sm">
            <?= ic('search') ?>
            <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama, email, atau HP...">
          </div>
          <button class="btn btn-sm" type="submit">Cari</button>
          <?php if ($q): ?><a class="btn btn-sm btn-secondary" href="<?= site_url('admin/orangtua') ?>">Reset</a><?php endif; ?>
        </div>
      </form>

      <?php if ( ! empty($ortu_list)): ?>
      <div class="tabel-wrap d-only">
        <table class="tabel t-ortu">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Kontak</th>
              <th>Anak Tertaut</th>
              <th>Status</th>
              <th class="t-r">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($ortu_list as $o): ?>
          <tr>
            <td class="t-id"><b><?= html_escape($o->nama) ?></b></td>
            <td class="t-ink">
              <div class="ellip"><?= html_escape($o->email) ?></div>
              <?php if ($o->no_hp): ?><small class="mono ellip" style="color:var(--muted)"><?= html_escape($o->no_hp) ?></small><?php endif; ?>
            </td>
            <td>
              <?php if ( ! empty($o->anak_list)): ?>
                <div class="tautan-list">
                  <?php foreach ($o->anak_list as $an): ?>
                  <div class="tautan-row">
                    <span class="badge b chip-lepas" title="<?= html_escape($an->nama) ?> (<?= html_escape($an->kelas_nama) ?>)">
                      <span class="chip-text"><?= html_escape($an->nama) ?> (<?= html_escape($an->kelas_nama) ?>)</span>
                      <a class="lepas" href="<?= site_url('admin/orangtua_lepas_anak/' . $an->id) ?>"
                         data-confirm="Lepas tautan anak ini?"
                         data-confirm-text="<?= html_escape($an->nama) ?> akan dilepas dari akun <?= html_escape($o->nama) ?>."
                         data-confirm-ya="Ya, lepas"
                         title="Lepas tautan anak" aria-label="Lepas tautan <?= html_escape($an->nama) ?>"><?= ic('x') ?></a>
                    </span>
                  </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <span class="badge y">Belum ada anak tertaut</span>
              <?php endif; ?>
            </td>
            <td class="nowrap">
              <span class="badge <?= $o->aktif ? 'g' : 'r' ?>"><?= $o->aktif ? 'Aktif' : 'Nonaktif' ?></span>
            </td>
            <td class="aksi t-r">
              <a class="ibtn sm <?= $o->aktif ? 'ibtn-danger' : 'ibtn-ok' ?>" href="<?= site_url('admin/orangtua_toggle/' . $o->id) ?>"
                 data-confirm="<?= $o->aktif ? 'Nonaktifkan akun orang tua ini?' : 'Aktifkan kembali akun orang tua ini?' ?>"
                 data-confirm-text="<?= $o->aktif ? html_escape($o->nama) . ' tidak dapat masuk ke Portal Orang Tua sampai diaktifkan kembali.' : html_escape($o->nama) . ' dapat kembali mengakses Portal Orang Tua.' ?>"
                 data-confirm-ya="<?= $o->aktif ? 'Ya, nonaktifkan' : 'Ya, aktifkan' ?>"
                 title="<?= $o->aktif ? 'Nonaktifkan akun' : 'Aktifkan akun' ?>"><?= ic($o->aktif ? 'ban' : 'check') ?></a>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <ul class="m-list m-card m-only">
        <?php foreach ($ortu_list as $o): ?>
        <li class="m-item">
          <span class="av av-sm av-<?= (int) $o->id % 4 ?>"><?= html_escape(initials($o->nama)) ?></span>
          <div class="m-body">
            <div class="m-top">
              <b style="flex:1;min-width:0"><?= html_escape($o->nama) ?></b>
              <span class="badge <?= $o->aktif ? 'g' : 'r' ?> m-badge-xs"><?= $o->aktif ? 'Aktif' : 'Nonaktif' ?></span>
            </div>
            <div class="m-sub m-wrap"><?= html_escape($o->email) ?><?= $o->no_hp ? ' &middot; ' . html_escape($o->no_hp) : '' ?></div>
            <div class="m-meta-row" style="margin-top:6px">
              <?php if ( ! empty($o->anak_list)): ?>
                <?php foreach ($o->anak_list as $an): ?>
                  <span class="badge b m-badge-xs"><?= html_escape($an->nama) ?> (<?= html_escape($an->kelas_nama) ?>)</span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="badge y m-badge-xs">Belum tertaut anak</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="m-aksi">
            <a class="ibtn sm <?= $o->aktif ? 'ibtn-danger' : 'ibtn-ok' ?>" href="<?= site_url('admin/orangtua_toggle/' . $o->id) ?>"
               data-confirm="<?= $o->aktif ? 'Nonaktifkan akun ini?' : 'Aktifkan kembali akun ini?' ?>"
               data-confirm-text="Perubahan status login untuk <?= html_escape($o->nama) ?>."
               data-confirm-ya="Ya, lanjutkan"
               title="Ubah status akun"><?= ic($o->aktif ? 'ban' : 'check') ?></a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <div class="empty"><?= ic('heart') ?><b>Belum Ada Akun Orang Tua</b>
        <small>Orang tua dapat mendaftar mandiri di halaman Daftar Akun menggunakan NIK 16 digit anak.</small></div>
      <?php endif; ?>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:16px">
    <!-- Penautan Anak / Kakak-Adik ke Akun Orang Tua -->
    <div class="panel m-clean">
      <div class="panel-h">
        <div>
          <h3>Tautkan Anak</h3>
        </div>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($belum_taut) && ! empty($ortu_list)): ?>
        <?= form_open('admin/orangtua_taut_anak', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <div class="field"><label for="tortu">Akun Orang Tua</label>
            <div class="input">
              <select id="tortu" name="ortu_user_id" required>
                <?php foreach ($ortu_list as $o): ?>
                <option value="<?= $o->id ?>" data-sub="<?= html_escape($o->email) ?>"><?= html_escape($o->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="field"><label for="tanak">Peserta Didik (Belum Tertaut)</label>
            <div class="input">
              <select id="tanak" name="anak_id" required>
                <?php foreach ($belum_taut as $bt): ?>
                <option value="<?= $bt->id ?>" data-sub="<?= $bt->kelas_nama ? 'Kelas ' . html_escape($bt->kelas_nama) . ' · ' : '' ?>NIK: <?= html_escape($bt->nik) ?>"><?= html_escape($bt->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <button class="btn prof-submit" type="submit"><?= ic('check') ?> Tautkan Anak</button>
        <?= form_close() ?>
        <?php elseif (empty($belum_taut)): ?>
        <div class="note-strip">
          <?= ic('check') ?>
          <span>Seluruh siswa aktif sudah tertaut ke akun orang tua.</span>
        </div>
        <?php else: ?>
        <div class="note-strip">
          <?= ic('alert') ?>
          <span>Belum ada akun orang tua. Bagikan NIK siswa untuk registrasi.</span>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Pemulihan Kata Sandi Orang Tua -->
    <?php if ( ! empty($ortu_list)): ?>
    <div class="panel m-clean">
      <div class="panel-h">
        <div>
          <h3>Atur Ulang Sandi</h3>
        </div>
      </div>
      <div class="panel-b">
        <?= form_open('admin/orangtua_reset_sandi', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <div class="field"><label for="rortu">Akun Orang Tua</label>
            <div class="input">
              <select id="rortu" name="user_id" required>
                <?php foreach ($ortu_list as $o): ?>
                <option value="<?= $o->id ?>" data-sub="<?= html_escape($o->email) ?>"><?= html_escape($o->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="field"><label for="rsandi">Kata Sandi Baru</label>
            <div class="input">
              <input id="rsandi" name="sandi_baru" type="password" minlength="6" required placeholder="Minimal 6 karakter" autocomplete="new-password">
              <button type="button" class="eye" aria-label="Tampilkan kata sandi">
                <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
                <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
              </button>
            </div>
          </div>
          <button class="btn btn-soft prof-submit" type="submit"><?= ic('lock') ?> Simpan Sandi Baru</button>
        <?= form_close() ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
