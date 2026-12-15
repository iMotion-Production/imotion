@extends('provider.layout')
@section('title', 'Privacy notice')
@section('nav') <a href="{{ route('provider.register') }}">Sign up</a> <a href="{{ route('provider.login') }}">Log in</a> @endsection

@section('content')
    <h1>Privacy notice for printing providers</h1>
    <div class="card">
        <p>iMotion Production ("we") runs this portal. This notice says what we keep about you and why.</p>
        <p><strong>What we collect.</strong> Business name, contact name, SSM registration number, WhatsApp number, business address and state, email, your password (stored scrambled, we cannot read it), and what you enter about your products, smallest quantity, usual days, price note and availability. The server also records your IP address and browser while you use the site.</p>
        <p><strong>Why.</strong> To create and protect your account, check that the business is real, contact you, and, after approval, offer your printing service to iMotion customers. Without these details we cannot open an account.</p>
        <p><strong>Who sees it.</strong> We do. After approval, customers may see your business name, state, products, smallest quantity, usual days, price note and WhatsApp number. We do not sell your details. Our hosting company stores them, and our emails to you are sent through Google.</p>
        <p><strong>How long.</strong> While your account is open, or as long as the law requires.</p>
        <p><strong>Your choices.</strong> To see, correct or delete your details, or to stop us using them, email <a href="mailto:helloimotion.pro@gmail.com">helloimotion.pro@gmail.com</a>.</p>
    </div>

    <h2 lang="ms">Notis privasi untuk pembekal percetakan</h2>
    <div class="card" lang="ms">
        <p>iMotion Production ("kami") mengendalikan portal ini. Notis ini menerangkan maklumat anda yang kami simpan dan sebabnya.</p>
        <p><strong>Maklumat yang dikumpul.</strong> Nama perniagaan, nama untuk dihubungi, nombor pendaftaran SSM, nombor WhatsApp, alamat dan negeri perniagaan, e-mel, kata laluan (disimpan secara disulitkan, kami tidak dapat membacanya), serta maklumat yang anda isi tentang produk, kuantiti minimum, tempoh siap, nota harga dan ketersediaan. Pelayan juga merekodkan alamat IP dan pelayar anda semasa anda menggunakan laman ini.</p>
        <p><strong>Tujuan.</strong> Untuk membuka dan melindungi akaun anda, mengesahkan perniagaan anda, menghubungi anda dan, selepas diluluskan, menawarkan perkhidmatan cetakan anda kepada pelanggan iMotion. Tanpa maklumat ini, akaun tidak dapat dibuka.</p>
        <p><strong>Siapa yang melihatnya.</strong> Kami. Selepas diluluskan, pelanggan mungkin melihat nama perniagaan, negeri, produk, kuantiti minimum, tempoh siap, nota harga dan nombor WhatsApp anda. Kami tidak menjual maklumat anda. Syarikat pengehosan kami menyimpannya, dan e-mel kami kepada anda dihantar melalui Google.</p>
        <p><strong>Tempoh simpanan.</strong> Selagi akaun anda dibuka, atau selama yang dikehendaki undang-undang.</p>
        <p><strong>Pilihan anda.</strong> Untuk melihat, membetulkan atau memadam maklumat anda, atau menghentikan penggunaannya, e-mel <a href="mailto:helloimotion.pro@gmail.com">helloimotion.pro@gmail.com</a>.</p>
    </div>
@endsection
