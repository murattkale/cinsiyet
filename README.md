# Kız mı, erkek mi?

Bebeğin cinsiyetini tahmin etme oylaması. Tek sayfa, telefona uyumlu.

## Siteyi açma
Settings > Pages > "Deploy from a branch" > `main` ve `/ (root)` > Save.
Adres: https://murattkale.github.io/cinsiyet/

## Oylamayı açma
1. [script.google.com](https://script.google.com) adresinde yeni proje aç, `kod.gs` içeriğini yapıştır ve kaydet.
2. Dağıt > Yeni dağıtım > Web uygulaması. "Şu kullanıcı olarak yürüt: Ben", "Erişimi olanlar: Herkes".
3. Verilen `/exec` adresini `config.js` dosyasına yaz.

## Bilmen gerekenler
- Her tarayıcının bir oyu var. Başka bir cihazdan ya da gizli sekmeden yeniden oy verilebilir.
- Yazılan adları siteyi açan herkes görebilir.
- Bütün oyları silmek için Apps Script'te `oylariSil` işlevini çalıştır.
