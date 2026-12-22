let jawabanBenar = 0;

function buatSoalCaptcha() {
    const operasi = ['+', '-', '×', '÷'];
    const pilihan = operasi[Math.floor(Math.random() * operasi.length)];

    let angka1, angka2, hasil;

    switch (pilihan) {
        case '+':
            angka1 = Math.floor(Math.random() * 40) + 1;
            angka2 = Math.floor(Math.random() * 30) + 1;
            hasil = angka1 + angka2;
            break;

        case '-':
            angka1 = Math.floor(Math.random() * 40) + 10;
            angka2 = Math.floor(Math.random() * angka1) + 1;
            hasil = angka1 - angka2;
            break;

        case '×':
            angka1 = Math.floor(Math.random() * 10) + 2;
            angka2 = Math.floor(Math.random() * 10) + 2;
            hasil = angka1 * angka2;
            break;

        case '÷':
            angka2 = Math.floor(Math.random() * 9) + 2;
            hasil = Math.floor(Math.random() * 10) + 1;
            angka1 = angka2 * hasil;
            break;
    }

    jawabanBenar = hasil;

    document.getElementById('soalCaptcha').innerText =
        `${angka1} ${pilihan} ${angka2} = ?`;

    document.getElementById('jawabanCaptcha').value = '';
}

function bukaCaptcha() {
    buatSoalCaptcha();

    document.getElementById('pesanCaptcha').innerText = '';

    const modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('captchaModal')
    );

    modal.show();
}


function cekCaptcha() {
    const jawaban = document.getElementById('jawabanCaptcha');
    const pesan = document.getElementById('pesanCaptcha');

    const nilaiJawaban = parseInt(jawaban.value);

    if (jawaban.value === '') {
        pesan.innerHTML = '<span class="text-danger">Masukkan jawaban terlebih dahulu!</span>';
        return;
    }

    if (nilaiJawaban === jawabanBenar) {
        pesan.innerHTML = '<span class="text-success">Verifikasi berhasil! Mengunduh APK...</span>';

        // Download APK KostPay
        const link = document.createElement('a');
        link.href = '/apk/Kost-Pay.apk';
        link.download = 'KostPay.apk';

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Tutup modal CAPTCHA
        setTimeout(() => {
            const modal = bootstrap.Modal.getInstance(
                document.getElementById('captchaModal')
            );

            if (modal) {
                modal.hide();
            }
        }, 1000);

    } else {
        pesan.innerHTML = '<span class="text-danger">Jawaban salah, coba lagi!</span>';
        buatCaptcha();
    }
}