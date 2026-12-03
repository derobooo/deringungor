/* Saatler, slayt gösterisi, yıl ve yukarı çık oku */
(function () {
	// Yukarı çık oku: aşağı inince belirir
	var yukari = document.createElement('button');
	yukari.type = 'button';
	yukari.className = 'yukari';
	yukari.setAttribute('aria-label', 'Back to top');
	yukari.innerHTML = '&uarr;';
	document.body.appendChild(yukari);
	function okGuncelle() { yukari.classList.toggle('gorunur', window.scrollY > 400); }
	window.addEventListener('scroll', okGuncelle, { passive: true });
	okGuncelle();
	yukari.addEventListener('click', function () {
		var azHareket = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		window.scrollTo({ top: 0, behavior: azHareket ? 'auto' : 'smooth' });
	});

	// Ana sayfa: üst şeridin yüksekliği (slayt ekranın kalanını doldursun)
	var ust = document.querySelector('.site-header');
	function ustOlc() { if (ust) document.documentElement.style.setProperty('--ust-yukseklik', ust.offsetHeight + 'px'); }
	ustOlc(); window.addEventListener('resize', ustOlc);

	// Saatler (24 saat, HH:MM)
	var saatler = document.querySelectorAll('[data-saat-dilimi]');
	function saatGuncelle() {
		var simdi = new Date();
		saatler.forEach(function (el) {
			el.textContent = new Intl.DateTimeFormat('en-GB', {
				hour: '2-digit', minute: '2-digit', hour12: false,
				timeZone: el.getAttribute('data-saat-dilimi')
			}).format(simdi);
		});
	}
	if (saatler.length) { saatGuncelle(); setInterval(saatGuncelle, 1000); }

	// Yıl
	document.querySelectorAll('.yil').forEach(function (el) {
		el.textContent = new Date().getFullYear();
	});

	// Slayt gösterisi
	var slayt = document.querySelector('.slayt');
	if (!slayt) return;
	var ogeler = slayt.querySelectorAll('.slayt-oge');
	var no = slayt.querySelector('.slayt-no');
	if (ogeler.length < 2) {
		var k = slayt.querySelector('.slayt-kontrol');
		if (k) k.hidden = true;
		return;
	}
	var aktif = 0, zamanlayici;
	function goster(i) {
		ogeler[aktif].classList.remove('aktif');
		aktif = (i + ogeler.length) % ogeler.length;
		ogeler[aktif].classList.add('aktif');
		if (no) no.textContent = aktif + 1;
	}
	function baslat() { durdur(); zamanlayici = setInterval(function () { goster(aktif + 1); }, 5000); }
	function durdur() { clearInterval(zamanlayici); }
	slayt.querySelector('.slayt-ileri').addEventListener('click', function () { goster(aktif + 1); baslat(); });
	slayt.querySelector('.slayt-geri').addEventListener('click', function () { goster(aktif - 1); baslat(); });
	slayt.addEventListener('mouseenter', durdur);
	slayt.addEventListener('mouseleave', baslat);
	if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) baslat();
})();
