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
<img width="1917" height="1034" alt="image" src="https://github.com/user-attachments/assets/b5e247ed-dce0-4754-9057-02230ba21530" />


produse.php - Galeria de produse cu filtre și căutare.

<img width="1912" height="1026" alt="image" src="https://github.com/user-attachments/assets/1a3f7418-b3ec-44c3-b006-7a7485968c9b" />
<img width="1919" height="1033" alt="image" src="https://github.com/user-attachments/assets/73e8210a-c760-44a1-8622-2ced306a3de2" />


finalizare_comanda.php - Formularul de checkout și procesarea plății (simulare).
<img width="1918" height="1028" alt="image" src="https://github.com/user-attachments/assets/01721097-333a-4230-865e-e6bc2d0ba6ff" />

login.php / register.php - Modulele de securitate și acces.
<img width="1919" height="1031" alt="image" src="https://github.com/user-attachments/assets/2d20ad2e-754d-4df3-b8b2-47f48389ceaf" />
<img width="1918" height="1031" alt="image" src="https://github.com/user-attachments/assets/b47a8427-8385-4a79-9044-2b937da3d417" />

vizualizare_awb.php - Interfața pentru generarea etichetei de transport.
<img width="1918" height="1031" alt="image" src="https://github.com/user-attachments/assets/f7d118b7-3440-4b0f-8af6-f9c087339bb5" />

setari.php - Gestionarea contului de utilizator.
<img width="1919" height="1027" alt="image" src="https://github.com/user-attachments/assets/8b525357-2bec-4c34-b208-db66d2707d28" />

config.php - Fișierul de configurare pentru conexiunea la baza de date.

🚀 Instalație
Clonează repository-ul în folderul htdocs al serverului tău local (XAMPP/WAMP).

Importă fișierul SQL (care trebuie creat din baza ta de date) în PHPMyAdmin.

Configurează credențialele bazei de date în config.php.

Accesează proiectul prin localhost/nume-proiect/index.php.
