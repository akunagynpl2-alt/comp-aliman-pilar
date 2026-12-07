@extends('layouts.app')

@section('content')
<section class="bg-charcoal py-32 md:py-40">
    <article class="section-inner max-w-4xl">
        <p class="text-xs uppercase tracking-[.3em] text-gold">Dokumen layanan</p>
        <h1 class="mt-4 font-heading text-4xl text-white md:text-6xl">Kebijakan Privasi</h1>
        <div class="mt-10 space-y-8 leading-8 text-white/65">
            <section>
                <h2 class="font-heading text-2xl text-white">Informasi yang dikumpulkan</h2>
                <p class="mt-3">Saat Anda mengirim formulir kontak, kami menerima informasi yang Anda berikan, seperti nama, nomor telepon, alamat email, jenis dan tanggal acara, lokasi, serta kebutuhan perlengkapan. Sistem juga mencatat alamat IP pada pesan yang dikirim.</p>
            </section>
            <section>
                <h2 class="font-heading text-2xl text-white">Penggunaan informasi</h2>
                <p class="mt-3">Informasi digunakan untuk menanggapi pertanyaan, menghubungi Anda terkait kebutuhan acara, dan menindaklanjuti permintaan layanan. Pesan formulir disimpan dalam sistem pengelolaan pesan Aliman Pilar Production dan diakses oleh personel yang menangani permintaan.</p>
            </section>
            <section>
                <h2 class="font-heading text-2xl text-white">Penyimpanan dan perlindungan</h2>
                <p class="mt-3">Informasi disimpan selama diperlukan untuk menangani permintaan dan memenuhi kewajiban yang berlaku. Kami menerapkan pembatasan akses pada sistem pengelolaan pesan. Jangan mengirimkan informasi keuangan atau data sensitif yang tidak diperlukan melalui formulir ini.</p>
            </section>
            <section>
                <h2 class="font-heading text-2xl text-white">WhatsApp dan layanan eksternal</h2>
                <p class="mt-3">Jika Anda memilih tautan WhatsApp, Anda akan berpindah ke layanan WhatsApp yang beroperasi berdasarkan kebijakan privasinya sendiri. Informasi yang Anda kirim langsung melalui WhatsApp tunduk pada ketentuan layanan tersebut.</p>
            </section>
            <section>
                <h2 class="font-heading text-2xl text-white">Permintaan terkait data</h2>
                <p class="mt-3">Untuk pertanyaan atau permintaan terkait informasi pribadi yang Anda kirim melalui situs ini, hubungi kami melalui <a class="text-gold hover:text-white" href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a>.</p>
            </section>
        </div>
    </article>
</section>
@endsection
