<?php defined('BASEPATH') OR exit('No direct script access allowed');
$u = isset($user) ? $user : current_user();
$aktif_str = ($this->uri->segment(1, '') . '/' . $this->uri->segment(2, ''));
$bnav = array();
if ( ! empty($menu))
{
	// navigasi bawah hanya merender tab utama (bnav => TRUE atau tanpa only-mobile/bnav=FALSE)
	$bnav = array_values(array_filter($menu, function ($m) {
		if (isset($m['bnav'])) return (bool) $m['bnav'];
		return empty($m['kelas']) || strpos($m['kelas'], 'only-mobile') === FALSE;
	}));
}
?>
  </div><!-- /.pages -->
</main>

<?php if ($bnav): ?>
<nav class="bnav" id="bnav" aria-label="Navigasi bawah">
  <?php foreach ($bnav as $m):
    // menu beranda dicocokkan persis; menu lain diawali alamat halamannya
    $aktif = ($m['match'] === 'guru' || $m['match'] === 'orangtua' || $m['match'] === 'admin')
      ? ($aktif_str === $m['match'] || $aktif_str === $m['match'] . '/')
      : (strpos($aktif_str, $m['match']) === 0);
  ?>
  <a href="<?= site_url($m['url']) ?>" class="<?= $aktif ? 'on' : '' ?>"><?= ic($m['icon']) ?><span><?= html_escape(isset($m['singkat']) ? $m['singkat'] : $m['label']) ?></span></a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>
</div><!-- /#app -->

<script src="<?= asset_v('assets/js/sweetalert2.all.min.js') ?>"></script>
<script src="<?= asset_v('assets/js/app.js') ?>"></script>
</body>
</html>
