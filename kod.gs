// script.google.com > Yeni proje içine yapıştır, web uygulaması olarak dağıt.
// Her oy, projenin kendi deposunda bir JSON kaydı olarak durur.
function doPost(e) {
  var depo = PropertiesService.getScriptProperties();
  var g;
  try { g = JSON.parse(e.postData.contents); } catch (h) { return cevap({ hata: 'json' }); }
  if (!g || !/^[0-9a-f-]{36}$/.test(g.token)) return cevap({ hata: 'token' });

  if (g.pick !== undefined) {
    if (g.pick !== 'kiz' && g.pick !== 'erkek') return cevap({ hata: 'pick' });
    var kilit = LockService.getScriptLock();
    kilit.waitLock(8000);
    try {
      var eski = JSON.parse(depo.getProperty('oy_' + g.token) || 'null');
      if (!eski && depo.getKeys().length >= 1000) return cevap({ hata: 'dolu' });
      depo.setProperty('oy_' + g.token, JSON.stringify({
        pick: g.pick,
        name: String(g.name || '').trim().slice(0, 40),
        t: eski ? eski.t : Date.now()
      }));
    } finally { kilit.releaseLock(); }
  }

  var hepsi = depo.getProperties();
  var oylar = Object.keys(hepsi).filter(function (k) { return k.indexOf('oy_') === 0; }).map(function (k) {
    var o = JSON.parse(hepsi[k]);
    return { pick: o.pick, name: o.name, t: o.t, benim: k === 'oy_' + g.token };
  }).sort(function (a, b) { return a.t - b.t; });
  return cevap({ oylar: oylar });
}

function cevap(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}

// Bütün oyları silmek için düzenleyicide bunu seçip Çalıştır'a bas.
function oylariSil() {
  PropertiesService.getScriptProperties().deleteAllProperties();
}
