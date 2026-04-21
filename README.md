🛒 Prima Market - Platformă E-commerce PHP
Prima Market este o aplicație web de tip magazin online dezvoltată în PHP și MySQL, concepută pentru a oferi utilizatorilor o experiență fluidă de cumpărături pentru produse alimentare și de uz casnic.

🌟 Funcționalități Principale
Sistem de Autentificare Complet: Include pagini dedicate pentru înregistrarea utilizatorilor noi cu criptarea parolelor și autentificarea acestora.

Gestiunea Produselor: Afișarea produselor pe categorii (Fructe, Legume, Lactate, etc.), motor de căutare integrat cu sugestii în timp real și gestionarea reducerilor de preț.

Coș de Cumpărături Persistent: Implementat utilizând localStorage pentru a păstra produsele salvate chiar și după închiderea browserului.

Proces de Finalizare Comandă: Validarea datelor de livrare pe partea de server (nume, telefon, adresă) și salvarea comenzilor în baza de date.

Asistent Virtual (AI Chat): Interfață de chat integrată în pagina principală pentru asistența clienților, cu istoric salvat local.

Generare AWB: Posibilitatea de a vizualiza și printa etichete de expediție (AWB) pentru comenzile plasate.

Personalizare Profil: Utilizatorii logați își pot actualiza numele și parola din secțiunea de setări.

Selectare Magazin: Funcție de schimbare dinamică a locației magazinului (ex: Călinești, Pitești, Topoloveni).

🛠️ Tehnologii Utilizate
Backend: PHP (Sesiuni, interacțiune MySQLi).

Frontend: HTML5, CSS3 (Responsive Design) și JavaScript (Manipulare DOM, Fetch API, LocalStorage).

Bază de date: MySQL.

📂 Structura Proiectului
index.php - Pagina principală cu slider de produse și chatbot.

produse.php - Galeria de produse cu filtre și căutare.

finalizare_comanda.php - Formularul de checkout și procesarea plății (simulare).

login.php / register.php - Modulele de securitate și acces.

vizualizare_awb.php - Interfața pentru generarea etichetei de transport.

setari.php - Gestionarea contului de utilizator.

config.php - Fișierul de configurare pentru conexiunea la baza de date.

🚀 Instalație
Clonează repository-ul în folderul htdocs al serverului tău local (XAMPP/WAMP).

Importă fișierul SQL (care trebuie creat din baza ta de date) în PHPMyAdmin.

Configurează credențialele bazei de date în config.php.

Accesează proiectul prin localhost/nume-proiect/index.php.
