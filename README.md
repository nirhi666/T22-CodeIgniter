# T22 – CodeIgniter (News App)

Tämä on JEDU:n T22 -kurssin CodeIgniter-harjoitustehtävä.

Sovellus on toteutettu CodeIgniter 4 -frameworkilla virallisen tutoriaalin pohjalta.  
Toimintoina uutisten listaus, yksittäisen uutisen näyttö sekä uuden uutisen lisääminen lomakkeen kautta.

---

## ✅ Toiminnot
- Näyttää kaikki uutiset
- Näyttää yksittäisen uutisen
- Lisää uuden uutisen tietokantaan lomakkeella

---

## ⚙️ Ympäristöhuomio
Kotona käytetty XAMPP:n MySQL-portti on **3307**,  
mutta koulun verkossa käytössä on yleensä oletusportti **3306**.  

Jos sovellus ei muodosta yhteyttä tietokantaan,  
avaa tiedosto:

app/Config/Database.php


ja muuta tarvittaessa rivi:

```php
'port' => 3307;

→ muotoon

'port' => 3306;

🧠 Lisätietoa

Framework: CodeIgniter 4

Tietokanta: MySQL (phpMyAdmin)
Kehitysympäristö: XAMPP / VS Code
