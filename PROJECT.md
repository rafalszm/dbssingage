# DBS Signage – System wyświetlania ogłoszeń sołeckich  
**Projekt wtyczki WordPress**  
Repo: https://github.com/rafalszm/dbssingage  
Wersja dokumentu: 1.0

---

## 📌 Cel projektu

DBS Signage to wtyczka WordPress umożliwiająca tworzenie, zarządzanie i wyświetlanie slajdów na cyfrowych gablotach sołeckich (ekrany 32” w pionie).  
Wtyczka zapewnia:

- osobne zestawy slajdów dla każdego sołectwa,
- osobne role użytkowników (sołtys/administrator sołectwa),
- możliwość dodawania materiałów: obrazy, wideo, PDF (konwertowany automatycznie do WEBP),
- responsywny slider fullscreen działający 24/7,
- prosty shortcode do wyświetlania slajdów w gablotach,
- mechanizmy automatycznego dopasowania do orientacji ekranu,
- przyszłościową architekturę do rozbudowy (animacje, efekty, cache offline, daty ważności itp.).

Wtyczka ma być stabilna, lekka, działać w trybie kiosk na mini-PC z Linuxem oraz umożliwiać wieloletnie utrzymanie.

---

## 🧩 Zakres funkcjonalny

### ✔ **1. Slajdy (CPT `dbs_slide`)
Każdy slajd ma:**
- tytuł,
- opis (content),
- miniaturę (thumbnail),
- przypisane sołectwo (taxonomia),
- ustawienia:
  - czas wyświetlania (ms),
  - plik mediów (obraz, wideo MP4, PDF),
  - metadane do przyszłej rozbudowy (np. data ważności).

Slajdy nie są publiczne – są wyświetlane tylko poprzez shortcode.

---

### ✔ **2. Sołectwa (taksonomia `solectwo`)
Hierarchiczna taksonomia pozwalająca przypisać slajdy do danego sołectwa.**  
Przykładowe termy:
- marianow
- grady
- roztoka
- powazki

Użytkownik sołectwa widzi wyłącznie slajdy przypisane do swojego termu.

---

### ✔ **3. Role użytkowników**
System definiuje dwie role:

### **solectwo_admin**
- pełny dostęp do slajdów własnego sołectwa,
- może dodawać, edytować, usuwać,
- może wgrywać pliki.

### **solectwo_author**
- może dodawać slajdy tylko dla swojego sołectwa,
- może edytować tylko własne wpisy,
- brak dostępu do innych sołectw.

### **Administrator WordPress**
- widzi wszystko,
- zarządza przypisaniem użytkownicy ↔ sołectwo.

Każdy użytkownik ma meta pole:

```
assigned_solectwo = "slug_solectwa"
```

---

## 🔐 Filtrowanie widoczności w panelu
Wszystkie widoki listy slajdów oraz edycji są filtrowane następująco:

- użytkownik o roli `solectwo_admin` lub `solectwo_author` widzi **jedynie slajdy dla sołectwa przypisanego w user_meta**,
- WordPress nie pozwala podejrzeć, edytować ani usuwać slajdów innych sołectw.

Mechanizm działa poprzez modyfikację zapytań WP (`pre_get_posts`).

---

## 📄 PDF → WEBP (automatyczna konwersja)

Wtyczka obsługuje upload PDF poprzez:

1. Wykrycie liczby stron,
2. Konwersję każdej strony PDF → WEBP (optymalnie 1080px szerokości),
3. Zapisanie listy wygenerowanych stron w meta polu:
   ```
   _dbs_pdf_pages = [URL1, URL2, URL3]
   ```

Slajdy PDF są wyświetlane jako osobne slajdy-obrazy.  
Jest to najbardziej niezawodne rozwiązanie dla digital signage.

---

## 🎥 Obsługa wideo

Pliki MP4 są obsługiwane jako slajdy:
- autoplay,
- muted,
- playsinline,
- dynamiczne ustalanie czasu trwania slajdu (jeśli wideo ma znaną długość).

---

## 🖼️ Slider frontend (shortcode)

Shortcode:

```
[dbs_gablota solectwo="marianow"]
```

Generuje slider fullscreen z użyciem **Swiper.js**.  
Domyślne ustawienia:

- tryb: vertical (pion),
- efekt: fade,
- fullscreen: 100vw × 100vh,
- autoplay: ON,
- dynamiczny czas trwania per slajd (z metaboxu lub z długości wideo),
- obsługa obrazów, wideo oraz konwertowanych PDF.

---

## 📱 Responsywność / RWD

Media wyświetlane są z użyciem:

```
object-fit: contain;
```

Dzięki czemu wyświetlacze pionowe i poziome obsługiwane są automatycznie bez konfiguracji.

W przyszłości możliwe tryby:
- contain
- cover
- crop
- per-slajd override

---

## 🧩 Struktura plików plugina

```
dbssignage/
    dbssignage.php            // główny loader
    PROJECT.md                // ten dokument
    includes/
        cpt.php               // rejestracja CPT
        taxonomy.php          // rejestracja taksonomii sołectw
        roles.php             // role i capabilities
        meta-boxes.php        // ustawienia slajdów
        shortcodes.php        // shortcode slidera
        filters.php           // filtrowanie widoku wg sołectwa
        enqueue.php           // ładowanie CSS/JS
        pdf-converter.php     // konwersja PDF → WEBP
        helpers.php           // funkcje pomocnicze
    assets/
        css/dbssignage.css
        js/dbssignage.js
```

---

## 🚀 Roadmap — planowane funkcje

### **Wersja 1.1**
- pełna obsługa PDF → WEBP,
- wideo (ustawienia),
- automatyczne wykrywanie orientacji PDF,
- ustawienia wtyczki (panel administracyjny),
- filtrowanie panelu po `assigned_solectwo`.

### **Wersja 1.2**
- wybór efektów przejścia (fade, slide, flip, cube, coverflow),
- tryb random transitions,
- daty ważności slajdów,
- tryb „ważnych komunikatów”.

### **Wersja 1.3**
- Service Worker (offline cache),
- fallback w przypadku braku internetu.

### **Wersja 1.4**
- animacje tekstowe (np. marquee),
- możliwość użycia slidera na wielu monitorach równolegle.

### **Wersja 2.0**
- synchronizacja wielu gablot (multi-display),
- statystyki wyświetleń,
- API dla urządzeń zewnętrznych.

---

## 📌 Założenia projektowe i cele jakościowe

System musi być:

### **✔ stabilny 24/7**  
Działać w kiosku, bez zawieszania.

### **✔ lekki i szybki**  
Brak zewnętrznych ciężkich pluginów typu Slider Revolution.

### **✔ zgodny z WordPress Core**  
Używanie CPT, taksonomii, meta, capabilities.

### **✔ modularny**  
Każda funkcja osobno w pliku — łatwa rozbudowa.

### **✔ bezpieczny**  
Użytkownik widzi tylko swoje slajdy.

### **✔ przyjazny**  
Intuicyjne dodawanie slajdów przez sołtysów.

---

## ✨ Podsumowanie

DBS Signage to kompletny system digital signage dla gablot sołeckich oparty na WordPressie.  
Wtyczka:

- tworzy oddzielne przestrzenie pracy dla każdego sołectwa,  
- automatycznie konwertuje PDF do slajdów,  
- wyświetla slajdy w nowoczesnym sliderze Swiper,  
- działa w trybie kiosk na mini-PC,  
- jest gotowa do dalszej rozbudowy o animacje, statystyki i tryby specjalne.

To dokument stanowi **bazę projektu** i opisuje jednoznacznie, co wtyczka ma robić obecnie oraz jakie funkcje będzie realizować w przyszłości.

---

**Autor: Digital Best Solutions**  
**Projekt: DBS Signage – Gablota Sołecka**
