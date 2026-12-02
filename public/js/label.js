// Memasang gaya label mengambang pada kolom .f (label di dalam kolom, naik saat diisi)
(function () {
    var LEWATI = ['checkbox', 'radio', 'hidden', 'file', 'submit', 'button', 'reset', 'image', 'range', 'color'];

    function siapkan() {
        var daftar = document.querySelectorAll('.f:not(.fl)');
        for (var i = 0; i < daftar.length; i++) {
            var f = daftar[i];
            var el = f.querySelector(':scope > input, :scope > textarea');
            if (!el || !f.querySelector(':scope > span')) continue;
            if (el.tagName === 'INPUT' && LEWATI.indexOf(el.type) > -1) continue;
            // Placeholder spasi dipakai CSS untuk mendeteksi kolom kosong
            if (!el.hasAttribute('placeholder')) el.setAttribute('placeholder', ' ');
            f.classList.add('fl');
        }
    }

    siapkan();
    // Baris item yang ditambah lewat JavaScript ikut diproses
    new MutationObserver(siapkan).observe(document.documentElement, { childList: true, subtree: true });
})();