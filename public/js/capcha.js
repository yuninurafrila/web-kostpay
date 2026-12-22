
let jawabanBenar = 0;

// Membuat soal CAPTCHA secara acak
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

// Membuka modal CAPTCHA
function bukaCaptcha() {
    buatSoalCaptcha();

    document.getElementById('pesanCaptcha').innerText = '';

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('captchaModal')
    ).show();
}

// Memeriksa jawaban dan mengunduh APK

function cekCaptcha() {
    const jawaban = document.getElementById('jawabanCaptcha');
    const pesan = document.getElementById('pesanCaptcha');

    if (jawaban.value.trim() === '') {
        pesan.innerHTML =
            '<span class="text-danger">Masukkan jawaban terlebih dahulu!</span>';
        return;
    }

    if (Number(jawaban.value) !== jawabanBenar) {
        pesan.innerHTML =
            '<span class="text-danger">Jawaban salah, coba lagi!</span>';
        buatSoalCaptcha();
        return;
    }

    pesan.innerHTML =
        '<span class="text-success">Verifikasi berhasil! Mengunduh APK...</span>';

    const link = document.createElement('a');
    link.href = '/apk/KosPay.apk';
    link.download = 'KostPay.apk';

    document.body.appendChild(link);
    link.click();
    link.remove();

    setTimeout(() => {
        bootstrap.Modal.getInstance(
            document.getElementById('captchaModal')
        )?.hide();
    }, 1500);
}