# Kız mı, erkek mi?

Bebeğin cinsiyetini tahmin etme ve isim önerme oylaması. Dış servis kullanmaz.

## Herkesin kendi telefonundan oy vermesi için
`index.html`, `oy.php` ve `fonts` klasörünü PHP 7.4+ olan bir hosting'e yükle. Oylar aynı klasörde `oylar.json.php` dosyasına JSON olarak yazılır. Klasör yazılabilir olmalı.

Bir kişi bir oy: cihaz çerezi ve ad soyad kontrol edilir. IP yalnızca seri oy basmayı yavaşlatır. Tarayıcı verisini silip başka bir ad yazan biri yeniden oy verebilir.

Bir oyu silmek için `oylar.json.php` içindeki kaydı, hepsini silmek için dosyayı sil.

## GitHub Pages'te
https://murattkale.github.io/cinsiyet/ PHP çalıştırmaz. Oylar yalnızca açıldığı cihazda saklanır; herkes aynı cihazda sırayla oy verir.
