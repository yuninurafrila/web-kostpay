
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
    const jawaban = document.getElementById('jawabanCaptcha').value;
    const pesan = document.getElementById('pesanCaptcha');

    if (jawaban === '') {
        pesan.style.color = 'red';
        pesan.innerText = 'Silakan masukkan jawaban!';
        return;
    }

    if (Number(jawaban) === jawabanBenar) {
        pesan.style.color = 'green';
        pesan.innerText = 'Verifikasi berhasil! Mengunduh APK...';

        setTimeout(() => {
            window.location.href = '/download-apk';
        }, 700);

    } else {
        pesan.style.color = 'red';
        pesan.innerText = 'Jawaban salah! Silakan coba soal baru.';

        buatSoalCaptcha();
    }
}
