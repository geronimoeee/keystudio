// Phone photos are bigger than the upload limit: shrink them in the browser before sending.
// Every JPEG is drawn again, also a small one, because the original can carry the place it was taken.
// batas is the size a file may keep; forms with many pictures pass a smaller one so the whole request fits.
window.kecilkanFoto = async function (input, sisi, batas) {
    batas = batas || 1.5 * 1048576;
    var files = Array.from(input.files);
    var perlu = function (f) { return f.size > batas || f.type === 'image/jpeg'; };
    if (!files.some(perlu)) return;
    var kotak = new DataTransfer();
    for (var file of files) {
        if (perlu(file)) {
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
