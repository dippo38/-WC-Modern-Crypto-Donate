/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */

(function () {
	function makeQrMatrix(text) {
		const bytes = new TextEncoder().encode(text), ver = bytes.length <= 32 ? 2 : (bytes.length <= 53 ? 3 : 4);
		const size = ver * 4 + 17, totalBytes = ver === 2 ? 44 : (ver === 3 ? 70 : 100);
		const ecLen = ver === 2 ? 10 : (ver === 3 ? 15 : 20), dataCap = totalBytes - ecLen;
		const bits = new Array(0, 1, 0, 0);
		for (let i = 7; i >= 0; i--) bits.push((bytes.length >> i) & 1);
		for (const b of bytes) for (let i = 7; i >= 0; i--) bits.push((b >> i) & 1);
		for (let i = 0; i < 4 && bits.length < dataCap * 8; i++) bits.push(0);
		while (bits.length % 8) bits.push(0);
		const data = new Array();
		for (let i = 0; i < bits.length; i += 8) {
			let v = 0;
			for (let j = 0; j < 8; j++) v = (v << 1) | bits[i + j];
			data.push(v);
		}
		for (let p = 0; data.length < dataCap; p++) data.push(p % 2 === 0 ? 0xec : 0x11);

		const exp = new Uint8Array(512), log = new Uint8Array(256);
		for (let i = 0, x = 1; i < 255; i++) { exp[i] = x; log[x] = i; x = (x << 1) ^ (x & 128 ? 0x11d : 0); }
		for (let i = 255; i < 512; i++) exp[i] = exp[i - 255];
		const mul = (a, b) => (a && b) ? exp[log[a] + log[b]] : 0;
		let gen = new Array(1);
		gen[0] = 1;
		for (let i = 0; i < ecLen; i++) {
			const next = new Array(gen.length + 1).fill(0);
			for (let j = 0; j < gen.length; j++) { next[j] ^= gen[j]; next[j + 1] ^= mul(gen[j], exp[i]); }
			gen = next;
		}
		const rem = new Array(ecLen).fill(0);
		for (const b of data) {
			const f = b ^ rem.shift();
			rem.push(0);
			for (let j = 0; j < ecLen; j++) rem[j] ^= mul(gen[j + 1], f);
		}
		const codewords = data.concat(rem);
		const m = Array.from({ length: size }, () => new Array(size).fill(null));
		const setMod = (r, c, v) => { if (r >= 0 && r < size && c >= 0 && c < size) m[r][c] = v ? 1 : 0; };
		const finder = (r, c) => {
			for (let dr = -1; dr <= 7; dr++) for (let dc = -1; dc <= 7; dc++) {
				const on = dr >= 0 && dr <= 6 && dc >= 0 && dc <= 6 && (dr === 0 || dr === 6 || dc === 0 || dc === 6 || (dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4));
				setMod(r + dr, c + dc, on);
			}
		};
		finder(0, 0); finder(0, size - 7); finder(size - 7, 0);
		const align = ver === 2 ? new Array(18) : (ver === 3 ? new Array(22) : new Array(26));
		align[0] = ver === 2 ? 18 : (ver === 3 ? 22 : 26);
		for (const ar of align) for (const ac of align) for (let dr = -2; dr <= 2; dr++) for (let dc = -2; dc <= 2; dc++)
			setMod(ar + dr, ac + dc, Math.abs(dr) === 2 || Math.abs(dc) === 2 || (dr === 0 && dc === 0));
		for (let i = 8; i < size - 8; i++) { setMod(6, i, i % 2 === 0); setMod(i, 6, i % 2 === 0); }
		setMod(size - 8, 8, 1);
		const fmt = new Array(1, 1, 1, 0, 1, 1, 1, 1, 1, 0, 0, 0, 1, 0, 0);
		for (let i = 0; i < 15; i++) {
			const b = fmt[i];
			setMod(i < 6 ? i : (i < 8 ? i + 1 : size - 15 + i), 8, b);
			setMod(8, i < 8 ? size - 1 - i : (i < 9 ? 15 - i : 14 - i), b);
		}
		let bitIdx = 0, up = true;
		for (let col = size - 1; col > 0; col -= 2) {
			if (col === 6) col--;
			for (let i = 0; i < size; i++) {
				const r = up ? size - 1 - i : i;
				for (let dc = 0; dc < 2; dc++) {
					const c = col - dc;
					if (m[r][c] === null) {
						const bit = bitIdx < codewords.length * 8 ? (codewords[bitIdx >> 3] >> (7 - (bitIdx & 7))) & 1 : 0;
						m[r][c] = bit ^ (((r + c) % 2 === 0) ? 1 : 0);
						bitIdx++;
					}
				}
			}
			up = !up;
		}
		return m;
	}

	window.wcmdRenderQrSvg = function (text) {
		const m = makeQrMatrix(text), n = m.length, pad = 2, total = n + pad * 2, ns = 'http://' + 'www.w3.org/2000/svg';
		let rects = '';
		for (let r = 0; r < n; r++) {
			for (let c = 0; c < n; c++) {
				if (m[r][c]) rects += '<rect x="' + (c + pad) + '" y="' + (r + pad) + '" width="1" height="1"/>';
			}
		}
		return '<svg xmlns="' + ns + '" viewBox="0 0 ' + total + ' ' + total + '" width="180" height="180" shape-rendering="crispEdges" style="border:1px solid #e2e8f0;padding:8px;border-radius:12px;background:#fff;display:inline-block;">'
			+ '<rect width="' + total + '" height="' + total + '" fill="#ffffff"/>'
			+ '<g fill="#0f172a">' + rects + '</g></svg>';
	};
})();

jQuery(function ($) {
	$(document).on('click', '#wcmd-open-modal', function () { $('#wcmd-modal').fadeIn(150); });
	$(document).on('click', '.wcmd-close', function () { $('#wcmd-modal').fadeOut(150); });
	$(document).on('click', '#wcmd-modal', function (e) { if (e.target === this) $(this).fadeOut(150); });
	$(document).on('click', '.wcmd-tabs button', function () {
		$('.wcmd-tabs button').removeClass('active'); $(this).addClass('active');
		$('.wcmd-pane').hide(); $('#tab-' + $(this).data('tab')).show();
	});
	$(document).on('click', '.wcmd-preset-btn', function () {
		$('.wcmd-preset-btn').removeClass('active').attr('aria-pressed', 'false');
		$(this).addClass('active').attr('aria-pressed', 'true');
		$('#wcmd-amount').val($(this).data('val'));
	});
	$(document).on('click', '#wcmd-pay-card', function () {
		const email = $('#wcmd-email');
		if (!email[0].checkValidity()) { email[0].reportValidity(); return; }
		let btn = $(this).prop('disabled', true);
		$.post(wcmdFront.url, { action: 'wcmd_create_donation', nonce: wcmdFront.nonce, amount: $('#wcmd-amount').val(), email: email.val() }, function (res) {
			if (res.success) { window.location.href = res.data.redirect; }
			else { $('#wcmd-alert').html('<p class="wcmd-err">' + $('<div>').text(res.data).html() + '</p>'); btn.prop('disabled', false); }
		}).fail(function () { $('#wcmd-alert').html('<p class="wcmd-err">' + $('<div>').text(wcmdFront.requestFailed).html() + '</p>'); btn.prop('disabled', false); });
	});
	$(document).on('click', '.wcmd-copy', function () {
		navigator.clipboard.writeText($(this).data('addr'));
		$('#wcmd-alert').html('<p class="wcmd-ok">' + $('<div>').text(wcmdFront.copied).html() + '</p>');
	});
	$(document).on('click', '.wcmd-qr-btn', function () {
		const addr = String($(this).data('addr') || ''), coin = String($(this).data('coin') || '');
		const svg = window.wcmdRenderQrSvg ? window.wcmdRenderQrSvg(addr) : '';
		$('#wcmd-qr-display').html(svg + '<div style="font-size:12px;color:#475569;margin-top:6px;word-break:break-all;"><strong>' + coin + '</strong> : ' + $('<div>').text(addr).html() + '</div>').slideDown(150);
	});
});
