// Phone photos are bigger than the upload limit: shrink them in the browser before sending.
// batas is the size a file may keep; forms with many pictures pass a smaller one so the whole request fits.
window.kecilkanFoto = async function (input, sisi, batas) {
    batas = batas || 1.5 * 1048576;
    var files = Array.from(input.files);
    if (!files.some(function (f) { return f.size > batas; })) return;
    var kotak = new DataTransfer();
    for (var file of files) {
        if (file.size > batas) {
            try {
                var bmp = await createImageBitmap(file);
                var skala = Math.min(1, sisi / Math.max(bmp.width, bmp.height));
                var c = document.createElement('canvas');
                c.width = Math.round(bmp.width * skala);
                c.height = Math.round(bmp.height * skala);
                var g = c.getContext('2d');
                g.fillStyle = '#fff';
                g.fillRect(0, 0, c.width, c.height);
                g.drawImage(bmp, 0, 0, c.width, c.height);
                var blob = await new Promise(function (ok) { c.toBlob(ok, 'image/jpeg', 0.85); });
                file = new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' });
            } catch (e) { /* not a readable picture: the server will say so */ }
        }
        kotak.items.add(file);
    }
    input.files = kotak.files;
};
