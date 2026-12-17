#!/bin/sh
# ==========================================================================
# onizle.sh — siteyi kendi bilgisayarinizda/telefonunuzda calistirir
# --------------------------------------------------------------------------
# KULLANIM:
#     cd /public/cromera
#     sh onizle.sh              (varsayilan port 8000)
#     sh onizle.sh 8080         (baska port)
#
# Terminali ACIK BIRAKIN. Kapatirsaniz sunucu durur; tekrar bu komutu calistirin.
# Durdurmak icin: Ctrl + C
#
# NEDEN PHP SUNUCUSU GEREKLI:
#   Site PHP ile calisiyor (sablon parcalari, form isleyici). Dosyalari
#   tarayicida dogrudan acmak (file://) ise yaramaz: PHP islenmez ve
#   JavaScript modulleri CORS nedeniyle engellenir.
# ==========================================================================

set -e

# Betigin bulundugu klasore gec
cd "$(dirname "$0")" || exit 1

PORT="${1:-8000}"

# PHP kurulu mu?
if ! command -v php >/dev/null 2>&1; then
    echo "HATA: PHP bulunamadi." >&2
    echo "Alpine tabanli terminalde kurmak icin:  apk add php83 php83-cli" >&2
    exit 1
fi

# Port dolu mu?
if command -v curl >/dev/null 2>&1 && curl -s -o /dev/null -m 1 "http://127.0.0.1:${PORT}/" 2>/dev/null; then
    echo "Port ${PORT} zaten kullanimda."
    echo "Sunucu muhtemelen zaten calisiyor: http://localhost:${PORT}/"
    exit 0
fi

cat <<BILGI

  CROMERA — yerel onizleme
  ============================================
  Turkce      : http://localhost:${PORT}/
  Ingilizce   : http://localhost:${PORT}/en/
  Yonetim     : http://localhost:${PORT}/?admin=1
  KVKK        : http://localhost:${PORT}/gizlilik.php

  Durdurmak icin: Ctrl + C
  ============================================

BILGI

# exec: Ctrl+C dogrudan PHP'ye gitsin, kabuk arada kalmasin
exec php -S "0.0.0.0:${PORT}" -t .
