# Kız mı, erkek mi?

Bebeğin cinsiyetini tahmin etme oylaması. Tek sayfa, telefona uyumlu.

## Siteyi açma
Settings > Pages > "Deploy from a branch" > `main` ve `/ (root)` > Save.
Adres: https://murattkale.github.io/cinsiyet/

## Oylamayı açma
1. [supabase.com](https://supabase.com) üzerinde ücretsiz bir proje oluştur.
2. SQL Editor'da `supabase.sql` dosyasının içeriğini çalıştır.
3. Proje adresini ve publishable (anon) anahtarı `config.js` dosyasına yaz.

`secret` ya da `service_role` anahtarını bu depoya koyma: depo herkese açık.

## Bilmen gerekenler
- Her tarayıcının bir oyu var. Başka bir cihazdan ya da gizli sekmeden yeniden oy verilebilir.
- Yazılan adları siteyi açan herkes görebilir.
- Oyları silmek için Supabase'de Table Editor > `oylar` tablosunu kullan.
